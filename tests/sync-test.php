<?php
// Standalone, deterministic WordPress API fixture. Does not contact or modify a real WP site.
define('ABSPATH', __DIR__ . '/');
define('YAPINET_PATH', dirname(__DIR__) . '/');
define('YAPINET_VERSION', '1.0.0');
define('HOUR_IN_SECONDS', 3600);
class WP_Error {
    public function __construct(private string $code, private string $message, private mixed $data=null) {}
    public function get_error_message(){return $this->message;}
    public function get_error_data(){return $this->data;}
}
function check($value,string $message): void { if(!$value) throw new RuntimeException($message); }
function is_wp_error($value){return $value instanceof WP_Error;}
function wp_parse_url($url,$component=-1){return parse_url($url,$component);}
function esc_html($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function esc_attr($v){return esc_html($v);}
function esc_url($v){return esc_html(esc_url_raw($v));}
function esc_url_raw($v,$protocols=['https','http']){return in_array(parse_url($v,PHP_URL_SCHEME),$protocols,true)?$v:'';}
function sanitize_text_field($v){return trim(strip_tags((string)$v));}
function wpautop($v){return '<p>'.str_replace("\n\n",'</p><p>',$v).'</p>';}
function wp_trim_words($v,$n){return implode(' ',array_slice(explode(' ',strip_tags($v)),0,$n));}
function number_format_i18n($n,$d=0){return number_format($n,$d);}
function get_locale(){return 'tr_TR';}
function wp_json_encode($v,$flags=0){return json_encode($v,$flags);}
function wp_slash($v){return $v;}
function wp_parse_args($v,$d){return array_merge($d,(array)$v);}
function wp_generate_uuid4(){static $i=0;return 'run-'.++$i;}
function get_option($key,$default=false){return $GLOBALS['options'][$key]??$default;}
function update_option($key,$v,$autoload=null){$GLOBALS['options'][$key]=$v;return true;}
function add_option($key,$v,$deprecated='',$autoload=null){if(array_key_exists($key,$GLOBALS['options']))return false;return update_option($key,$v);}
function delete_option($key){unset($GLOBALS['options'][$key]);return true;}
function get_transient($key){return $GLOBALS['transients'][$key]??false;}
function set_transient($key,$v,$duration){$GLOBALS['transients'][$key]=$v;return true;}
function wp_next_scheduled($hook){return $GLOBALS['cron'][$hook]??false;}
function wp_schedule_event($when,$recurrence,$hook){$GLOBALS['cron'][$hook]=$when;return true;}
function wp_schedule_single_event($when,$hook){$GLOBALS['cron'][$hook]=$when;return true;}
function wp_clear_scheduled_hook($hook){unset($GLOBALS['cron'][$hook]);}
function get_user_by($by,$id){return $id===7?(object)['ID'=>7]:false;}
function user_can($id,$cap){return $id===7;}
function get_post_meta($id,$key,$single=true){return $GLOBALS['posts'][$id]['meta'][$key]??'';}
function update_post_meta($id,$key,$v){$GLOBALS['posts'][$id]['meta'][$key]=$v;return true;}
function delete_post_meta($id,$key){unset($GLOBALS['posts'][$id]['meta'][$key]);}
function get_post_status($id){return $GLOBALS['posts'][$id]['post_status']??false;}
function wp_insert_post($p,$error=false){
    $id=count($GLOBALS['posts'])+1;
    $GLOBALS['posts'][$id]=['ID'=>$id,'meta'=>[]]+$p;
    foreach($p['meta_input']??[] as $k=>$v)update_post_meta($id,$k,$v);
    return $id;
}
function wp_update_post($p,$error=false){
    $id=$p['ID'];$existing=$GLOBALS['posts'][$id];
    $GLOBALS['posts'][$id]=array_replace($existing,$p);
    foreach($p['meta_input']??[] as $k=>$v)update_post_meta($id,$k,$v);
    return $id;
}
function match_meta($id,$query){
    if(isset($query['key'])){
        $v=get_post_meta($id,$query['key'],true);
        return match($query['compare']??'='){'!='=>$v!==$query['value'],'NOT EXISTS'=>!array_key_exists($query['key'],$GLOBALS['posts'][$id]['meta']),default=>$v===($query['value']??'')};
    }
    $rel=$query['relation']??'AND';$results=[];
    foreach($query as $k=>$q)if(is_int($k))$results[]=match_meta($id,$q);
    return $rel==='OR'?in_array(true,$results,true):!in_array(false,$results,true);
}
function get_posts($args){
    $ids=[];
    foreach($GLOBALS['posts'] as $id=>$p)
        if(in_array($p['post_status'],(array)$args['post_status'],true)&&match_meta($id,$args['meta_query']??[]))$ids[]=$id;
    return array_slice($ids,0,$args['posts_per_page']??$args['numberposts']??10);
}
function term_exists($slug,$tax){return $GLOBALS['terms'][$slug]??false;}
function wp_insert_term($name,$tax,$args){$v=['term_id'=>count($GLOBALS['terms'])+1];$GLOBALS['terms'][$args['slug']]=$v;return $v;}
function wp_set_post_categories($id,$cats,$append=true){return $cats;}
function wp_remove_object_terms($id,$terms,$tax){return true;}
function wp_remote_retrieve_response_code($r){return $r['status'];}
function wp_remote_retrieve_body($r){return json_encode($r['body'],JSON_UNESCAPED_UNICODE);}
function wp_safe_remote_get($url,$opts){
    check(parse_url($url,PHP_URL_HOST)==='yapi.net','API escaped official origin');
    check(($opts['redirection']??-1)===0,'Unsafe API redirect setting');
    $path=parse_url($url,PHP_URL_PATH);parse_str(parse_url($url,PHP_URL_QUERY)??'',$q);
    if($path==='/api/categories')return ['status'=>200,'body'=>[['code'=>'Housing','name'=>['tr'=>'Konut','en'=>'Housing'],'clusters'=>[['code'=>'Apartment','name'=>['tr'=>'Daire','en'=>'Apartment']]]]]];
    if($path==='/api/property-fields')return ['status'=>200,'body'=>[['id'=>'rooms','active'=>true,'name'=>['tr'=>'Oda sayısı','en'=>'Rooms'],'options'=>[['id'=>'3p1','name'=>['tr'=>'3+1']]]]]];
    if($path==='/api/public/listings'){
        check(($q['officeSlug']??null)==='office-one','Missing mandatory office scope');
        if($GLOBALS['fail_page'])return ['status'=>503,'body'=>[]];
        $rows=array_values($GLOBALS['listings']);
        if($GLOBALS['bad_scope'])$rows[0]['office']['slug']='office-two';
        $page=(int)$q['page'];$size=(int)$q['pageSize'];$total=count($rows);$pages=(int)ceil($total/$size);
        return ['status'=>200,'body'=>['pageNumber'=>$page,'pageSize'=>$size,'total'=>$total,'totalPages'=>$pages,'hasNextPage'=>$page<$pages,'items'=>array_slice($rows,($page-1)*$size,$size)]];
    }
    $id=basename($path);
    if(in_array($id,$GLOBALS['fail_detail'],true))return ['status'=>503,'body'=>[]];
    if(!isset($GLOBALS['listings'][$id]))return ['status'=>404,'body'=>[]];
    $row=$GLOBALS['listings'][$id];
    return ['status'=>200,'body'=>['listing'=>$row,'description'=>$row['description'],'media'=>$row['media'],'attributes'=>[['fieldId'=>'rooms','optionId'=>'3p1','value'=>'']]]];
}
require YAPINET_PATH.'includes/localization.php';
require YAPINET_PATH.'includes/api.php';
require YAPINET_PATH.'includes/renderer.php';
require YAPINET_PATH.'includes/sync.php';
$GLOBALS['options']=[Yapinet_Sync::SETTINGS=>['office_slug'=>'office-one','language'=>'tr','enabled'=>true,'publish'=>true,'featured'=>false,'canonical'=>false,'author_id'=>7]];
$GLOBALS['posts']=[];$GLOBALS['cron']=[];$GLOBALS['transients']=[];$GLOBALS['terms']=[];$GLOBALS['listings']=[];
$GLOBALS['fail_page']=false;$GLOBALS['bad_scope']=false;$GLOBALS['fail_detail']=[];
function row(string $id): array {
    return ['id'=>'abc','listingNumber'=>$id,'title'=>'Harika daire','url'=>Yapinet_Api::source_url($id),'office'=>['slug'=>'office-one','name'=>'Ofis Bir'],
        'publicationStatus'=>'published','listingKind'=>'offer','transactionType'=>'sale','category'=>'Housing','propertyType'=>'Apartment',
        'askingPrice'=>2500000,'currency'=>'TRY','netArea'=>120,'grossArea'=>140,'location'=>['province'=>'İstanbul','district'=>'Silivri','settlement'=>'Selimpaşa'],
        'description'=>"Açıklama\n\n<script>alert(1)</script>",'media'=>[['contentType'=>'image/jpeg','url'=>'https://yapi.net/api/listing-media/photo.jpg']]];
}
function complete(): void {
    for($i=0;$i<30;$i++){
        Yapinet_Sync::tick(true);
        if(!get_option(Yapinet_Sync::STATE))return;
        check((get_option(Yapinet_Sync::STATUS)['status']??'')!=='error','Sync failed: '.(get_option(Yapinet_Sync::STATUS)['error']??''));
    }
    throw new RuntimeException('Sync did not finish');
}
$numbers=[];
for($i=0;$i<11;$i++){
    $id='2517129805661470'.str_pad((string)$i,2,'0',STR_PAD_LEFT);
    $numbers[]=$id;$GLOBALS['listings'][$id]=row($id);
}
check(Yapinet_Api::slug('https://yapi.net/tr/emlak-ofisleri/office-one')==='office-one','Profile URL parsing');
check(Yapinet_Api::slug('https://office-one.yapi.net')==='office-one','Office subdomain parsing');
check(Yapinet_Api::slug('https://yapi.net.evil.example/tr/emlak-ofisleri/office-one')==='','Invalid source accepted');
/* An unrelated post must not be edited or archived. */
wp_insert_post(['post_type'=>'post','post_status'=>'publish','post_title'=>'Unrelated','post_content'=>'original']);
complete();
check(count($GLOBALS['posts'])===12,'Pagination missed records or duplicates created');
$post=$GLOBALS['posts'][2];
check($post['meta']['_yapinet_listing_number']===$numbers[0],'Snowflake lost exact string');
check(str_contains($post['post_content'],'href="https://yapi.net/tr/ilan/'.$numbers[0].'"'),'Visible canonical backlink missing');
check(!str_contains($post['post_content'],'nofollow'),'Backlink unexpectedly nofollow');
check(str_contains($post['post_content'],'3+1')&&str_contains($post['post_content'],'Daire')&&str_contains($post['post_content'],'120 m²'),'Catalog attributes or area missing');
check(!str_contains($post['post_content'],'<script>')&&str_contains($post['post_content'],'&lt;script&gt;'),'Remote HTML was not escaped');
check(get_option(Yapinet_Sync::STATUS)['status']==='success','Completion state incorrect');
$GLOBALS['listings'][$numbers[0]]['askingPrice']=3000000;
complete();
check(count($GLOBALS['posts'])===12,'Repeated sync duplicated posts');
check(str_contains($GLOBALS['posts'][2]['post_content'],'3,000,000 TRY'),'Existing listing price did not update');
unset($GLOBALS['listings'][$numbers[0]]);
$GLOBALS['fail_detail']=[$numbers[0]];
Yapinet_Sync::tick(true);
Yapinet_Sync::tick(true); // reconciliation with temporary failure
check(get_post_status(2)==='publish','Temporary detail failure withdrew listing');
check(get_option(Yapinet_Sync::STATUS)['status']==='error','Temporary failure not recorded');
$GLOBALS['fail_detail']=[];
complete();
check(get_post_status(2)==='draft'&&count($GLOBALS['posts'])===12,'Confirmed source removal did not draft non-destructively');
$GLOBALS['listings'][$numbers[0]]=row($numbers[0]);
complete();
check(get_post_status(2)==='publish'&&count($GLOBALS['posts'])===12,'Republished source failed to restore the same post');
$GLOBALS['bad_scope']=true;Yapinet_Sync::tick(true);
check(get_option(Yapinet_Sync::STATUS)['status']==='error','Mixed office page was accepted');
check(get_post_status(1)==='publish'&&$GLOBALS['posts'][1]['post_content']==='original','Unrelated WordPress post modified');
$english=json_decode(file_get_contents(YAPINET_PATH.'languages/en.json'),true);
foreach(Yapinet_L10n::LANGUAGES as $code=>$name){
    $bundle=json_decode(file_get_contents(YAPINET_PATH.'languages/'.$code.'.json'),true);
    check(array_keys($english)===array_keys($bundle),'Missing translation keys: '.$code);
    foreach($bundle as $value)check(is_string($value)&&$value!=='','Empty translation: '.$code);
}
echo "PASS: office scope, pagination, exact Snowflake IDs, visible source backlinks, localized content and catalog fields, idempotent updates, confirmed archive/restore, temporary failure safety, unrelated posts and 15 languages.\n";
