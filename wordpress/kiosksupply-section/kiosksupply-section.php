<?php
/**
 * Plugin Name: KioskSupply Section
 * Description: A selectable layout for KioskSupply Pages, independent of the active theme and draft importer.
 * Version: 2.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 */
namespace KioskSupply\Section;
defined('ABSPATH') || exit;
define('KIOSKSUPPLY_SECTION', '2.0.0');
const TEMPLATE = 'kiosksupply-section.php';
require_once __DIR__.'/layout.php';

add_filter('theme_page_templates', function ($templates) {
    $templates[TEMPLATE] = 'KioskSupply section';
    return $templates;
});
function applies() {
    return is_page() && get_page_template_slug(get_queried_object_id()) === TEMPLATE;
}
add_filter('template_include', function ($template) {
    return applies() ? __DIR__.'/section-template.php' : $template;
}, 99);
add_action('wp_enqueue_scripts', function () {
    if (!applies()) return;
    wp_enqueue_style('kiosksupply-section',plugins_url('assets/section.css',__FILE__),[],KIOSKSUPPLY_SECTION);
    wp_enqueue_script('kiosksupply-section',plugins_url('assets/section.js',__FILE__),[],KIOSKSUPPLY_SECTION,true);
}, 99);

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
    if (!use_local_fields() || get_page_template_slug($page)!==TEMPLATE) return;
    add_meta_box('ks-meta','KioskSupply search preview',function($page) {
        wp_nonce_field('ks_update_snippet_'.$page->ID,'ks_snippet');
        foreach (['_ks_seo_title'=>'SEO title','_ks_meta_description'=>'Meta description'] as $key=>$label) {
            echo '<p><label>'.esc_html($label).'<textarea name="'.esc_attr($key).'" rows="2" class="widefat">'.esc_textarea(get_post_meta($page->ID,$key,true)).'</textarea></label></p>';
        }
    },'page','normal');
});
add_action('save_post_page',function ($id) {
    if (!isset($_POST['ks_snippet']) || !is_string($_POST['ks_snippet']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ks_snippet'])),'ks_update_snippet_'.$id) || !current_user_can('edit_post',$id) || wp_is_post_autosave($id) || !use_local_fields()) return;
    foreach (['_ks_seo_title','_ks_meta_description'] as $key) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) update_post_meta($id,$key,wp_slash(sanitize_text_field(wp_unslash($_POST[$key]))));
    }
});

function section_data($page) {
    $id = $page->ID;
    $paths = [];
    foreach (catalogue() as $name=>$item) {
        $paths[$name] = $name==='home' ? 'kiosksupply' : 'kiosksupply/'.$item['slug'];
    }
    $key = get_post_meta($id,'_ks_section_key',true) ?: array_search(get_page_uri($page), $paths, true);
    if (!isset($paths[$key])) $key='mega';
    $preview = is_preview() && current_user_can('edit_post',$id);
    $links = $images = $thumbs = $map = $children = [];
    $parent = get_page_by_path('kiosksupply',OBJECT,['page']);
    if ($parent) {
        // Resolve the known children together, then check visibility for each destination.
        $posts = get_posts([
            'post_type'=>'page', 'post_parent'=>$parent->ID,
            'post_name__in'=>array_column(array_slice(catalogue(),1),'slug'),
            'post_status'=>$preview ? ['publish','draft','pending','future','private'] : ['publish'],
            'numberposts'=>-1, 'update_post_term_cache'=>false, 'orderby'=>'ID', 'order'=>'ASC'
        ]);
        foreach ($posts as $child) {
            if (get_page_template_slug($child)===TEMPLATE) $children['kiosksupply/'.$child->post_name]=$child;
        }
    }
    foreach ($paths as $name=>$path) {
        $target=$name==='home' ? $parent : ($children[$path]??null);
        if ($name===$key) {
            $target=$page;
        } elseif ($name==='home' && $preview) {
            $draft=get_page_by_path('kiosksupply-home-preview',OBJECT,['page']);
            if ($draft && get_post_meta($draft->ID,'_ks_import_slot',true)==='preview' && current_user_can('edit_post',$draft->ID)) $target=$draft;
        }
        $visible=$target && 'publish'===$target->post_status && !post_password_required($target);
        $can_preview=$target && $preview && in_array($target->post_status,['draft','pending','future','private'],true) && current_user_can('edit_post',$target->ID);
        $links[$name] = $visible ? get_permalink($target) : ($can_preview ? get_preview_post_link($target) : '');
        $map[home_url('/'.$path.'/')] = $links[$name];
        if (!$visible && !$can_preview && $name!==$key) continue;
        if ($name===$key || ($key==='home' && in_array($name,['directory','mega'],true))) {
            $images[$name] = get_the_post_thumbnail_url($target,'full');
        }
        if (($key==='directory' && !in_array($name,['home','directory'],true)) || in_array($name,catalogue()[$key]['related'],true)) {
            $thumbs[$name] = get_the_post_thumbnail_url($target,'medium');
        }
    }
    // Core blocks remain ordinary editable content. Use the introductory group beside the featured image.
    $blocks=parse_blocks($page->post_content);
    $intro='';
    foreach ($blocks as $i=>$block) {
        $classes=explode(' ',$block['attrs']['className']??'');
        if ($block['blockName']==='core/group' && in_array('ks-intro',$classes,true)) {
            $intro=render_block($block);
            unset($blocks[$i]);
            break;
        }
    }
    $body=apply_filters('the_content',serialize_blocks($blocks));
    // Editors can move between their own review drafts. Visitors only get published destinations.
    $relink=static function ($html) use ($map) {
        $tags=new \WP_HTML_Tag_Processor($html);
        while ($tags->next_tag('a')) {
            $href=$tags->get_attribute('href');
            if (!is_string($href)) continue;
            [$url,$hash]=array_pad(explode('#',$href,2),2,'');
            if (!array_key_exists($url,$map)) continue;
            if ($map[$url]) $tags->set_attribute('href',$map[$url].($hash!==''?'#'.$hash:''));
            else $tags->remove_attribute('href');
        }
        return $tags->get_updated_html();
    };
    return ['key'=>$key,'title'=>$page->post_title,'images'=>$images,'thumbs'=>$thumbs,'links'=>$links,'lead'=>$relink($intro),'body'=>$relink($body)];
}
