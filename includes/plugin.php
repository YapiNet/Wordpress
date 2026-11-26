<?php
defined('ABSPATH') || exit;

final class Yapinet_Plugin {
    public static function boot(): void {
        add_action('init',[Yapinet_Sync::class,'schedule']);
        add_action(Yapinet_Sync::HOURLY,[Yapinet_Sync::class,'tick']);
        add_action(Yapinet_Sync::CONTINUE,static function(): void {
            if (Yapinet_Sync::settings()['enabled']) Yapinet_Sync::tick();
            elseif ((get_option(Yapinet_Sync::STATE)['manual'] ?? false)) Yapinet_Sync::tick(true);
        });
        add_action('admin_menu',[self::class,'menu']);
        add_action('admin_init',[self::class,'register']);
        add_action('admin_post_yapinet_sync',[self::class,'manual']);
        add_action('wp_enqueue_scripts',[self::class,'styles']);
        add_action('wp_head',[self::class,'schema'],20);
        add_filter('get_canonical_url',[self::class,'canonical'],10,2);
        add_filter('wpseo_canonical',[self::class,'seo_canonical']);
        add_filter('rank_math/frontend/canonical',[self::class,'seo_canonical']);
        add_shortcode('yapinet_listings',[self::class,'shortcode']);
    }
    public static function activate(): void { Yapinet_Sync::schedule(); }
    public static function deactivate(): void {
        wp_clear_scheduled_hook(Yapinet_Sync::HOURLY);
        wp_clear_scheduled_hook(Yapinet_Sync::CONTINUE);
        delete_option(Yapinet_Sync::LOCK);
        delete_option(Yapinet_Sync::STATE);
    }
    public static function menu(): void {
        add_options_page('Yapi.net','Yapi.net','manage_options','yapinet',[self::class,'settings_page']);
    }
    public static function register(): void {
        register_setting('yapinet',Yapinet_Sync::SETTINGS,['type'=>'array','sanitize_callback'=>[self::class,'sanitize']]);
    }
    public static function sanitize(mixed $raw): array {
        $old=Yapinet_Sync::settings();
        $raw=is_array($raw)?$raw:[];
        $input=trim((string)($raw['office_slug']??''));
        $slug=Yapinet_Api::slug($input);
        if ($input!=='' && $slug==='') {
            add_settings_error(Yapinet_Sync::SETTINGS,'invalid_slug',Yapinet_L10n::text('invalidOffice'));
            return $old;
        }
        $new=['office_slug'=>$slug,'language'=>Yapinet_L10n::locale((string)($raw['language']??get_locale())),
            'enabled'=>!empty($raw['enabled']) && $slug!=='','publish'=>!empty($raw['publish']),'featured'=>!empty($raw['featured']),
            'canonical'=>!empty($raw['canonical']),'author_id'=>current_user_can('manage_options')?get_current_user_id():(int)$old['author_id']];
        if ($new!==$old) {
            delete_option(Yapinet_Sync::STATE);
            wp_clear_scheduled_hook(Yapinet_Sync::CONTINUE);
            if ($new['enabled']) Yapinet_Sync::next_batch();
        }
        return $new;
    }
    private static function t(string $key): string { return esc_html(Yapinet_L10n::text($key)); }
    public static function settings_page(): void {
        if (!current_user_can('manage_options')) return;
        $settings=Yapinet_Sync::settings(); $status=get_option(Yapinet_Sync::STATUS,[]);
        ?>
        <div class="wrap">
          <h1>Yapi.net · <?php echo self::t('portfolio'); ?></h1>
          <p><?php echo self::t('adminIntro'); ?></p>
          <?php settings_errors(); ?>
          <form method="post" action="options.php">
            <?php settings_fields('yapinet'); ?>
            <table class="form-table" role="presentation">
              <tr><th><label for="yapinet-office"><?php echo self::t('office'); ?></label></th><td>
                <input class="regular-text" id="yapinet-office" name="yapinet_settings[office_slug]" value="<?php echo esc_attr($settings['office_slug']); ?>" placeholder="https://yapi.net/tr/emlak-ofisleri/ofis-adiniz">
                <p class="description"><?php echo self::t('officeHelp'); ?></p>
              </td></tr>
              <tr><th><label for="yapinet-language"><?php echo self::t('language'); ?></label></th><td>
                <select id="yapinet-language" name="yapinet_settings[language]">
                  <?php foreach(Yapinet_L10n::LANGUAGES as $key=>$name): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($settings['language'],$key); ?>><?php echo esc_html($name); ?></option><?php endforeach; ?>
                </select>
              </td></tr>
              <?php foreach(['enabled'=>'autoSync','publish'=>'publishNew','featured'=>'featured','canonical'=>'canonical'] as $key=>$label): ?>
              <tr><th><?php echo self::t($label); ?></th><td><label><input type="checkbox" name="yapinet_settings[<?php echo esc_attr($key); ?>]" value="1" <?php checked($settings[$key]); ?>> <?php echo self::t('enabled'); ?></label></td></tr>
              <?php endforeach; ?>
            </table>
            <?php submit_button(Yapinet_L10n::text('save')); ?>
          </form>
          <hr>
          <h2><?php echo self::t('syncStatus'); ?></h2>
          <p><?php echo esc_html((string)($status['office']??'')); ?> <?php echo esc_html(Yapinet_L10n::text((string)($status['status']??'notSynced'))); ?></p>
          <?php if (!empty($status['time'])): ?><p><?php echo esc_html(wp_date(get_option('date_format').' '.get_option('time_format'),(int)$status['time'])); ?> · <?php echo self::t('listings'); ?>: <?php echo esc_html((string)($status['seen']??0)); ?> · <?php echo self::t('archived'); ?>: <?php echo esc_html((string)($status['archived']??0)); ?></p><?php endif; ?>
          <?php if (!empty($status['error'])): ?><p class="notice notice-error"><?php echo esc_html($status['error']); ?></p><?php endif; ?>
          <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
            <?php wp_nonce_field('yapinet_sync'); ?>
            <input type="hidden" name="action" value="yapinet_sync">
            <?php submit_button(Yapinet_L10n::text('syncNow'),'secondary','submit',false,['disabled'=>$settings['office_slug']===''?'disabled':false]); ?>
          </form>
          <p><?php echo self::t('shortcodeHelp'); ?> <code>[yapinet_listings]</code></p>
          <p><a href="<?php echo esc_url(Yapinet_Api::BASE); ?>">Yapi.net</a></p>
        </div>
        <?php
    }
    public static function manual(): void {
        if (!current_user_can('manage_options')) wp_die('Forbidden',403);
        check_admin_referer('yapinet_sync');
        Yapinet_Sync::tick(true);
        wp_safe_redirect(admin_url('options-general.php?page=yapinet'));
        exit;
    }
    public static function styles(): void {
        wp_enqueue_style('yapinet-listings',YAPINET_URL.'assets/listings.css',[],YAPINET_VERSION);
    }
    private static function managed(int $id): bool { return $id>0 && get_post_meta($id,'_yapinet_managed',true)==='1'; }
    private static function source(int $id): string {
        if (!self::managed($id)) return '';
        $number=(string)get_post_meta($id,'_yapinet_listing_number',true);
        return Yapinet_Api::valid_number($number)?Yapinet_Api::source_url($number):'';
    }
    public static function canonical(string|false $url, mixed $post): string|false {
        $id=is_object($post)?(int)$post->ID:(int)$post;
        if (!Yapinet_Sync::settings()['canonical']) return $url;
        return self::source($id) ?: $url;
    }
    public static function seo_canonical(mixed $url): mixed {
        if (!is_singular('post') || !Yapinet_Sync::settings()['canonical']) return $url;
        return self::source((int)get_queried_object_id()) ?: $url;
    }
    public static function schema(): void {
        if (!is_singular('post')) return;
        $id=(int)get_queried_object_id();
        if (!self::managed($id) || get_post_status($id)!=='publish') return;
        $schema=get_post_meta($id,'_yapinet_schema',true);
        if (!is_array($schema)) return;
        $schema['url']=get_permalink($id);
        $schema['mainEntityOfPage']=get_permalink($id);
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE).'</script>'."\n";
    }
    public static function shortcode(mixed $atts=[]): string {
        $atts=shortcode_atts(['limit'=>12],is_array($atts)?$atts:[],'yapinet_listings');
        $slug=Yapinet_Sync::settings()['office_slug'];
        if (!$slug) return '';
        $posts=get_posts(['post_type'=>'post','post_status'=>'publish','numberposts'=>max(1,min(60,(int)$atts['limit'])),
            'meta_query'=>[['key'=>'_yapinet_managed','value'=>'1'],['key'=>'_yapinet_office_slug','value'=>$slug]]]);
        $html='<div class="yapinet-post-grid">';
        foreach($posts as $post) {
            $html.='<article><a href="'.esc_url(get_permalink($post)).'">'.get_the_post_thumbnail($post,'medium_large',['loading'=>'lazy']).'<h3>'.esc_html(get_the_title($post)).'</h3></a></article>';
        }
        return $html.'</div>';
    }
}
