<?php
defined('ABSPATH') || exit;

final class Yapinet_Sync {
    public const SETTINGS = 'yapinet_settings';
    public const STATE = 'yapinet_sync_state';
    public const STATUS = 'yapinet_sync_status';
    public const LOCK = 'yapinet_sync_lock';
    public const HOURLY = 'yapinet_sync_hourly';
    public const CONTINUE = 'yapinet_sync_continue';

    public static function settings(): array {
        return wp_parse_args(get_option(self::SETTINGS, []), [
            'office_slug'=>'', 'language'=>Yapinet_L10n::locale(), 'enabled'=>false,
            'publish'=>true, 'featured'=>true, 'canonical'=>false, 'author_id'=>0,
        ]);
    }
    public static function schedule(): void {
        if (!wp_next_scheduled(self::HOURLY)) wp_schedule_event(time() + 60, 'hourly', self::HOURLY);
    }
    public static function next_batch(): void {
        if (!wp_next_scheduled(self::CONTINUE)) wp_schedule_single_event(time() + 15, self::CONTINUE);
    }
    public static function tick(bool $manual = false): void {
        $settings = self::settings();
        $slug = Yapinet_Api::slug((string)$settings['office_slug']);
        if (!$slug || (!$manual && !$settings['enabled'])) return;
        $lock = ['token'=>wp_generate_uuid4(), 'at'=>time()];
        if (!add_option(self::LOCK, $lock, '', false)) {
            $previous = get_option(self::LOCK);
            if (!is_array($previous) || (int)($previous['at'] ?? 0) > time() - 900) return;
            delete_option(self::LOCK);
            if (!add_option(self::LOCK, $lock, '', false)) return;
        }
        $state = get_option(self::STATE);
        try {
            $scope = hash('sha256', wp_json_encode([$slug, $settings['language'], (bool)$settings['publish'], (bool)$settings['featured'], (int)$settings['author_id']]));
            if (!is_array($state) || ($state['scope'] ?? '') !== $scope || ($state['started'] ?? 0) < time() - 86400) {
                $state = ['scope'=>$scope,'slug'=>$slug,'run'=>wp_generate_uuid4(),'phase'=>'import','page'=>1,'started'=>time(),'seen'=>0,'archived'=>0,'manual'=>$manual];
            }
            $api = new Yapinet_Api((string)$settings['language']);
            $started = microtime(true);
            if ($state['phase'] === 'import') {
                $page = $api->page($slug, (int)$state['page']);
                if (is_wp_error($page)) throw new RuntimeException($page->get_error_message());
                $catalog = $api->catalog();
                if (is_wp_error($catalog)) throw new RuntimeException($catalog->get_error_message());
                $renderer = new Yapinet_Renderer((string)$settings['language'], $catalog);
                foreach ($page['items'] as $row) {
                    $number = $row['listingNumber'];
                    $id = self::find($number);
                    if ($id && get_post_meta($id, '_yapinet_last_seen', true) === $state['run']) continue;
                    $detail = $api->detail($number);
                    if (is_wp_error($detail)) {
                        if ((int)(((array)$detail->get_error_data())['status'] ?? 0) === 404) continue;
                        throw new RuntimeException($detail->get_error_message());
                    }
                    // The listing might transfer to another office between the page and detail requests.
                    if (($detail['listing']['office']['slug'] ?? null) !== $slug) continue;
                    if (!Yapinet_Api::valid_listing($detail['listing'], $slug)) throw new RuntimeException('Invalid listing detail.');
                    self::upsert($detail, $renderer, $settings, $slug, $state['run'], $id);
                    $state['seen']++;
                    update_option(self::STATE, $state, false);
                    // Large portfolios resume across short cron ticks instead of exhausting PHP's time limit.
                    if (microtime(true) - $started >= 15) {
                        self::report($state, 'running');
                        self::next_batch();
                        return;
                    }
                }
                if ($page['hasNextPage']) {
                    $state['page']++;
                } else {
                    $state['phase'] = 'reconcile';
                }
                update_option(self::STATE, $state, false);
                self::report($state, 'running');
                self::next_batch();
                return;
            }

            // Never infer that an unseen listing is deleted from pagination alone.
            // Only a successful direct 404 or a confirmed change of owner withdraws it.
            $missing = get_posts([
                'post_type'=>'post','post_status'=>['publish','draft','pending','private','future'],
                'fields'=>'ids','posts_per_page'=>10,'orderby'=>'ID','order'=>'ASC','no_found_rows'=>true,
                'meta_query'=>[
                    ['key'=>'_yapinet_managed','value'=>'1'],
                    ['key'=>'_yapinet_office_slug','value'=>$slug],
                    ['relation'=>'OR',['key'=>'_yapinet_last_seen','value'=>$state['run'],'compare'=>'!='],['key'=>'_yapinet_last_seen','compare'=>'NOT EXISTS']],
                ],
            ]);
            foreach ($missing as $id) {
                $number = (string)get_post_meta($id, '_yapinet_listing_number', true);
                $detail = $api->detail($number);
                if (is_wp_error($detail)) {
                    if ((int)(((array)$detail->get_error_data())['status'] ?? 0) !== 404)
                        throw new RuntimeException($detail->get_error_message());
                    self::archive($id, $state);
                } elseif (($detail['listing']['office']['slug'] ?? null) !== $slug) {
                    self::archive($id, $state);
                } elseif (!Yapinet_Api::valid_listing($detail['listing'], $slug)) {
                    throw new RuntimeException('Invalid reconciliation detail.');
                } else {
                    // It moved across a pagination boundary; keep it rather than withdrawing a valid listing.
                    update_post_meta($id, '_yapinet_last_seen', $state['run']);
                }
                update_option(self::STATE, $state, false);
                if (microtime(true) - $started >= 15) {
                    self::report($state, 'running');
                    self::next_batch();
                    return;
                }
            }
            if (count($missing) === 10) {
                self::report($state, 'running');
                self::next_batch();
                return;
            }
            self::report($state, 'success');
            delete_option(self::STATE);
            wp_clear_scheduled_hook(self::CONTINUE);
        } catch (Throwable $error) {
            if (is_array($state)) {
                update_option(self::STATE, $state, false);
                self::report($state, 'error', $error->getMessage());
            }
            // Keep existing posts and retry later. A temporary API failure cannot
            // be interpreted as an empty portfolio.
            wp_clear_scheduled_hook(self::CONTINUE);
                    } finally {
            if ((get_option(self::LOCK)['token'] ?? '') === $lock['token']) delete_option(self::LOCK);
        }
    }

    private static function report(array $state, string $status, string $error = ''): void {
        update_option(self::STATUS, ['status'=>$status,'office'=>$state['slug'],'page'=>$state['page'],'seen'=>$state['seen'],
            'archived'=>$state['archived'],'time'=>time(),'error'=>sanitize_text_field($error)], false);
    }
    private static function find(string $number): int {
        $ids = get_posts([
            'post_type'=>'post','post_status'=>['publish','draft','pending','private','future','trash'],
            'fields'=>'ids','posts_per_page'=>1,'orderby'=>'ID','order'=>'ASC','no_found_rows'=>true,
            'meta_query'=>[['key'=>'_yapinet_managed','value'=>'1'],['key'=>'_yapinet_listing_number','value'=>$number]],
        ]);
        return (int)($ids[0] ?? 0);
    }
    private static function archive(int $id, array &$state): void {
        if (get_post_meta($id,'_yapinet_source_archived',true) !== '1') {
            $prior = get_post_status($id);
            // Preserve the post and its metadata; do not delete content or media.
            if (in_array($prior, ['publish','future'], true)) {
                update_post_meta($id, '_yapinet_previous_status', 'publish');
                $result = wp_update_post(['ID'=>$id,'post_status'=>'draft'], true);
                if (is_wp_error($result) || !$result) throw new RuntimeException('Could not withdraw the imported post.');
            }
            update_post_meta($id, '_yapinet_source_archived', '1');
            $state['archived']++;
        }
        update_post_meta($id, '_yapinet_last_seen', $state['run']);
    }
    private static function upsert(array $detail, Yapinet_Renderer $renderer, array $settings, string $slug, string $run, int $id): void {
        $row = $detail['listing'];
        if ($id && get_post_status($id) === 'trash') {
            update_post_meta($id, '_yapinet_last_seen', $run);
            return; // Respect a post deliberately trashed by the site owner.
        }
        $content = $renderer->render($detail);
        $title = sanitize_text_field($row['title']);
        if ($title === '') throw new RuntimeException('Empty listing title.');
        $status = $id ? get_post_status($id) : ($settings['publish'] ? 'publish' : 'draft');
        if ($id && get_post_meta($id,'_yapinet_source_archived',true)==='1' &&
            get_post_meta($id,'_yapinet_previous_status',true)==='publish' && $settings['publish']) $status='publish';
        $hash = hash('sha256', wp_json_encode([$title,$content['html'],$content['schema']]));
        $changed = !$id || get_post_meta($id,'_yapinet_hash',true)!==$hash || get_post_status($id)!==$status;
        if ($changed) {
            $author = (int)$settings['author_id'];
            if (!$id && (!$author || !get_user_by('id',$author) || !user_can($author,'edit_posts') || ($settings['publish'] && !user_can($author,'publish_posts')))) throw new RuntimeException('Save settings with a valid WordPress author first.');
            $post = ['post_type'=>'post','post_title'=>$title,'post_content'=>$content['html'],'post_excerpt'=>$content['excerpt'],
                'post_status'=>$status,'comment_status'=>'closed','ping_status'=>'closed',
                'meta_input'=>[
                    '_yapinet_managed'=>'1','_yapinet_listing_number'=>$row['listingNumber'],'_yapinet_uuid'=>(string)($row['id']??''),
                    '_yapinet_office_slug'=>$slug,'_yapinet_source_url'=>$content['source'],'_yapinet_hash'=>$hash,
                    '_yapinet_schema'=>$content['schema'],'_yapinet_listing_kind'=>$row['listingKind'],'_yapinet_transaction_type'=>$row['transactionType'],
                    '_yapinet_property_type'=>(string)($row['propertyType']??''),'_yapinet_currency'=>(string)($row['currency']??''),
                    '_yapinet_amount'=>$row['listingKind']==='wanted'?($row['maxBudget']??''):($row['askingPrice']??''),
                ]];
            if ($id) $post['ID']=$id;
            else {
                $post['post_author']=$author;
                $post['post_name']='yapinet-' . $row['listingNumber']; // exact Snowflake, never converted to a number
            }
            $saved=$id?wp_update_post(wp_slash($post),true):wp_insert_post(wp_slash($post),true);
            if (is_wp_error($saved) || !$saved) throw new RuntimeException(is_wp_error($saved)?$saved->get_error_message():'Post could not be saved.');
            $id=(int)$saved;
        }
        self::categories($id, $row, (string)$settings['language']);
        if ($settings['featured']) self::featured($id, $content['images'][0] ?? '');
        update_post_meta($id,'_yapinet_office_slug',$slug);
        update_post_meta($id,'_yapinet_last_seen',$run);
        delete_post_meta($id,'_yapinet_source_archived');
        delete_post_meta($id,'_yapinet_previous_status');
    }
    private static function categories(int $id,array $row,string $locale): void {
        $parent = term_exists('yapinet-listings', 'category');
        if (!$parent) $parent = wp_insert_term('Yapi.net · ' . Yapinet_L10n::text('listings',$locale),'category',['slug'=>'yapinet-listings']);
        if (is_wp_error($parent)) return;
        $parent_id=(int)(is_array($parent)?$parent['term_id']:$parent);
        $kind=$row['listingKind']==='wanted'?'wanted':$row['transactionType'];
        $term_slug='yapinet-'.$kind;
        $term=term_exists($term_slug,'category');
        if (!$term) $term=wp_insert_term(Yapinet_L10n::text($kind,$locale),'category',['slug'=>$term_slug,'parent'=>$parent_id]);
        if (is_wp_error($term)) return;
        $term_id=(int)(is_array($term)?$term['term_id']:$term);
        $old=(int)get_post_meta($id,'_yapinet_category',true);
        if ($old && $old!==$term_id) wp_remove_object_terms($id,[$old],'category');
        wp_set_post_categories($id,[$parent_id,$term_id],true);
        update_post_meta($id,'_yapinet_category',$term_id);
    }

    private static function featured(int $id,string $url): void {
        $current=(int)get_post_thumbnail_id($id);
        $previous=(int)get_post_meta($id,'_yapinet_featured_attachment',true);
        if ($current && $current!==$previous) return; // A manually assigned thumbnail is not ours to overwrite.
        if (!$url) {
            if ($current && $current===$previous) delete_post_thumbnail($id);
            delete_post_meta($id,'_yapinet_featured_source');
            delete_post_meta($id,'_yapinet_featured_attachment');
            return;
        }
        if ($current && get_post_meta($id,'_yapinet_featured_source',true)===$url) return;
        // Only download official Yapi media; other HTTPS gallery URLs remain
        // visible in the content without fetching them on the WordPress server.
        if (wp_parse_url($url,PHP_URL_HOST)!=='yapi.net') return;
        if (!function_exists('media_handle_sideload')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';
            require_once ABSPATH . 'wp-admin/includes/image.php';
        }
        $file=wp_tempnam('yapinet-image');
        if (!$file) return;
        try {
            $response=wp_safe_remote_get($url,['timeout'=>10,'redirection'=>0,'stream'=>true,'filename'=>$file,'limit_response_size'=>8*1024*1024+1]);
            if (is_wp_error($response) || (int)wp_remote_retrieve_response_code($response)!==200 || filesize($file)>8*1024*1024 || filesize($file)===0) return;
            $mime=wp_get_image_mime($file);
            $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif','image/avif'=>'avif'][$mime]??'';
            if (!$ext) return;
            $attachment=media_handle_sideload(['name'=>'yapinet-'.get_post_meta($id,'_yapinet_listing_number',true).'.'.$ext,'tmp_name'=>$file],$id);
            if (is_wp_error($attachment) || !$attachment) return;
            set_post_thumbnail($id,$attachment);
            update_post_meta($id,'_yapinet_featured_source',$url);
            update_post_meta($id,'_yapinet_featured_attachment',$attachment);
        } finally {
            if (is_file($file)) unlink($file);
        }
    }
}
