<?php
namespace KioskSupply\Standalone;
defined('ABSPATH') || exit;

function is_guide($id) {
    return $id && isset(ks3_catalogue()[get_post_meta($id,'_ks_section_key',true)]) && get_post_meta($id,'_ks_import_slot',true);
}
function applies() {
    return is_page() && is_guide(get_queried_object_id());
}
function use_local_fields() {
    return !defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION') && !defined('AIOSEO_VERSION') && !defined('SEOPRESS_VERSION') && !defined('THE_SEO_FRAMEWORK_VERSION') && apply_filters('ks_section_use_seo_fields',true);
}
add_filter('pre_get_document_title',function ($current) {
    if ($current || !applies() || !use_local_fields()) return $current;
    return esc_html(get_post_meta(get_queried_object_id(),'_ks_seo_title',true));
},50);
add_action('wp_head',function () {
    if (!applies() || !use_local_fields()) return;
    $description=get_post_meta(get_queried_object_id(),'_ks_meta_description',true);
    if ($description) echo '<meta name="description" content="'.esc_attr($description).'">'.PHP_EOL;
},5);
add_action('add_meta_boxes_page',function ($page) {
    if (!use_local_fields() || !is_guide($page->ID)) return;
    add_meta_box('ks-meta','KioskSupply search preview',function($page) {
        wp_nonce_field('ks_update_snippet_'.$page->ID,'ks_snippet');
        foreach (['_ks_seo_title'=>'SEO title','_ks_meta_description'=>'Meta description'] as $key=>$label) {
            echo '<p><label>'.esc_html($label).'<textarea name="'.esc_attr($key).'" rows="2" class="widefat">'.esc_textarea(get_post_meta($page->ID,$key,true)).'</textarea></label></p>';
        }
    },'page','normal');
});
add_action('save_post_page',function ($id) {
    if (!isset($_POST['ks_snippet']) || !is_string($_POST['ks_snippet']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ks_snippet'])),'ks_update_snippet_'.$id) || !current_user_can('edit_post',$id) || !is_guide($id) || wp_is_post_autosave($id) || !use_local_fields()) return;
    foreach (['_ks_seo_title','_ks_meta_description'] as $key) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) update_post_meta($id,$key,wp_slash(sanitize_text_field(wp_unslash($_POST[$key]))));
    }
});
