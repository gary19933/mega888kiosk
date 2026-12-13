<?php
/**
 * Plugin Name: KioskSupply Site Kit
 * Description: Tools → KioskSupply Setup upgrades existing KioskSupply drafts in place or imports a new dedicated site. Includes search metadata and redirects from the previous section.
 * Version: 3.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: KioskSupply
 * Update URI: false
 */
defined('ABSPATH') || exit;
define('KS3_VERSION','3.0.0');
function ks3_setup_url() {
    return admin_url('tools.php?page=kiosksupply-setup');
}
function ks3_legacy() {
    return defined('KIOSKSUPPLY_SECTION') || class_exists('KioskSupply_Draft_Import',false);
}
function ks3_catalogue() {
    static $catalogue;
    if (!isset($catalogue)) $catalogue = require __DIR__.'/catalogue.php';
    return $catalogue;
}
function ks3_path($key) {
    return $key==='home' ? '/' : '/'.ks3_catalogue()[$key]['slug'].'/';
}
add_action('plugins_loaded',static function(){
    if (!ks3_legacy()) require_once __DIR__.'/seo.php';
    if (is_admin() || (defined('WP_CLI') && WP_CLI)) {
        require_once __DIR__.'/fresh.php';
        require_once __DIR__.'/migrate.php';
        require_once __DIR__.'/setup.php';
    }
},25);
add_filter('plugin_action_links_'.plugin_basename(__FILE__),static function($links) {
    if (current_user_can('manage_options')) array_unshift($links,'<a href="'.esc_url(ks3_setup_url()).'">Setup</a>');
    return $links;
});
// Exact old paths only. Never redirect previews, requests owned by a different
// page, or addresses with an unpublished destination.
add_action('template_redirect',static function(){
    if (get_option('ks3_stage')!=='live' || ks3_legacy() || is_preview() || is_feed() || is_trackback() ||
        !in_array($_SERVER['REQUEST_METHOD']??'',['GET','HEAD'],true) || isset($_GET['preview']) || isset($_GET['rest_route'])) return;
    $request=wp_unslash($_SERVER['REQUEST_URI']??'');
    $from=untrailingslashit((string)wp_parse_url($request,PHP_URL_PATH));
    $base=untrailingslashit((string)wp_parse_url(home_url('/kiosksupply/'),PHP_URL_PATH));
    if ($from!==$base && strpos($from,$base.'/')!==0) return;
    $ids=get_option('ks3_page_ids',[]);
    foreach (ks3_catalogue() as $key=>$row) {
        if ($from!==($key==='home' ? $base : $base.'/'.$row['slug'])) continue;
        $id=(int)($ids[$key]??0);
        if (!$id || get_post_status($id)!=='publish' || get_post_meta($id,'_ks_section_key',true)!==$key) return;
        if (!is_404() && (int)get_queried_object_id()!==$id) return;
        $target=get_permalink($id);
        if (!$target || $from===untrailingslashit((string)wp_parse_url($target,PHP_URL_PATH))) return;
        $query=wp_parse_url($request,PHP_URL_QUERY);
        if (is_string($query) && $query!=='') $target.=(strpos($target,'?')===false?'?':'&').$query;
        if (wp_safe_redirect($target,301,'KioskSupply Site Kit')) exit;
        return;
    }
},1);
