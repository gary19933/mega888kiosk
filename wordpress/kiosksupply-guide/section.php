<?php
namespace KioskSupply\GuideTheme;
defined('ABSPATH') || exit;

const TEMPLATE = 'kiosksupply-section.php';
const VERSION = '3.0.0';

// Preserve the page-template choice stored by the earlier import plugin.
add_filter('theme_page_templates', static function ($templates) {
    $templates[TEMPLATE] = __('KioskSupply section', 'kiosksupply-guide');
    return $templates;
});

function page_key($page) {
    if (!$page || $page->post_type !== 'page') return '';
    $key = get_post_meta($page->ID, '_ks_section_key', true);
    $slot = get_post_meta($page->ID, '_ks_import_slot', true);
    if (!is_string($key) || !isset(catalogue()[$key])) return '';
    if ($key === 'home') return in_array($slot, ['parent','preview'], true) ? 'home' : '';
    return $slot === $key ? $key : '';
}

add_filter('template_include', static function ($template) {
    if (!is_page() || !page_key(get_queried_object())) return $template;
    // Some prior imports have valid page IDs and roles but no template assignment.
    $assigned = get_page_template_slug(get_queried_object_id());
    if ($assigned && $assigned !== TEMPLATE) return $template;
    return __DIR__ . '/section-template.php';
}, 999);

function enqueue_section_assets() {
    $url = get_template_directory_uri() . '/assets/';
    wp_enqueue_style('kiosksupply-section', $url . 'section.css', [], VERSION);
    wp_enqueue_script('kiosksupply-section', $url . 'section.js', [], VERSION, true);
}

// Resolve the saved IDs in one query. If setup hasn't run yet, discover the
// original draft pages using the matching key and import slot, regardless of URL.
function section_pages($preview) {
    $items = catalogue();
    $ids = array_map('absint', array_intersect_key((array) get_option('ks3_page_ids', []), $items));
    $ids = array_filter($ids);
    $args = [
        'post_type' => 'page',
        'post_status' => $preview ? ['publish','draft','pending','future','private'] : ['publish'],
        'numberposts' => -1,
        'update_post_term_cache' => false,
        'orderby' => 'ID',
        'order' => 'ASC',
    ];
    if (count($ids) === count($items)) {
        $args['post__in'] = array_values($ids);
    } else {
        $args['meta_query'] = [[
            'key' => '_ks_section_key', 'value' => array_keys($items), 'compare' => 'IN',
        ]];
    }
    $pages = [];
    foreach (get_posts($args) as $candidate) {
        $key = page_key($candidate);
        if (!$key || (isset($ids[$key]) && $ids[$key] !== (int) $candidate->ID)) continue;
        if (post_password_required($candidate)) continue;
        $public = $candidate->post_status === 'publish';
        if (!$public && (!$preview || !current_user_can('edit_post', $candidate->ID))) continue;
        if (isset($pages[$key])) {
            if ($key !== 'home') continue;
            // The separate home review draft wins only in an editor's preview.
            $preferred = $preview ? 'preview' : 'parent';
            if (get_post_meta($candidate->ID, '_ks_import_slot', true) !== $preferred) continue;
        }
        $pages[$key] = $candidate;
    }
    return $pages;
}

// Match only this installation's URL variants. Leave local hashes, third-party
// links and unrelated query URLs unchanged, including subdirectory installations.
function url_aliases($key, $slug) {
    $paths = $key === 'home'
        ? ['/', '/kiosksupply/', '/kiosksupply-home-preview/']
        : ['/' . $slug . '/', '/kiosksupply/' . $slug . '/'];
    $aliases = [];
    foreach ($paths as $path) {
        $url = home_url($path);
        $aliases[] = $path;
        $aliases[] = wp_parse_url($url, PHP_URL_PATH);
        $aliases[] = set_url_scheme($url, 'http');
        $aliases[] = set_url_scheme($url, 'https');
        $aliases[] = set_url_scheme($url, 'relative');
    }
    return array_unique($aliases);
}

function relink($html, $map) {
    $tags = new \WP_HTML_Tag_Processor($html);
    while ($tags->next_tag('a')) {
        $href = $tags->get_attribute('href');
        if (!is_string($href)) continue;
        [$url, $fragment] = array_pad(explode('#', $href, 2), 2, null);
        if ($url === '') continue;
        $lookup = untrailingslashit($url);
        if (!array_key_exists($lookup, $map)) continue;
        $target = $map[$lookup];
        if ($target) {
            $tags->set_attribute('href', $target . ($fragment !== null ? '#' . $fragment : ''));
        } else {
            $tags->remove_attribute('href');
        }
    }
    return $tags->get_updated_html();
}

function primary_navigation($map) {
    if (!has_nav_menu('primary')) return '';
    $menu = wp_nav_menu([
        'theme_location' => 'primary', 'container' => false, 'depth' => 1,
        'fallback_cb' => false, 'echo' => false, 'menu_class' => 'ks-custom-menu',
    ]);
    if (!$menu) return '';
    $menu = relink($menu, $map);
    return preg_match('/<a\b[^>]*\bhref\s*=/i', $menu) ? $menu : '';
}

function section_data($page) {
    $key = page_key($page);
    $items = catalogue();
    $preview = is_preview() && current_user_can('edit_post', $page->ID);
    $pages = section_pages($preview);
    $pages[$key] = $page;
    $links = $images = $thumbs = $map = [];
    foreach ($items as $name => $item) {
        $target = $pages[$name] ?? null;
        $url = '';
        if ($target) {
            if ($target->post_status === 'publish') {
                $url = get_permalink($target);
            } elseif ($preview && current_user_can('edit_post', $target->ID)) {
                $url = get_preview_post_link($target);
            }
        }
        $links[$name] = $url ?: '';
        foreach (url_aliases($name, $item['slug']) as $alias) {
            $map[untrailingslashit($alias)] = $links[$name];
        }
        if (!$target || (!$url && $name !== $key)) continue;
        if ($name === $key || ($key === 'home' && in_array($name, ['directory','mega'], true))) {
            $images[$name] = get_the_post_thumbnail_url($target, 'full');
        }
        if (($key === 'directory' && !in_array($name, ['home','directory'], true)) ||
            in_array($name, $items[$key]['related'], true)) {
            $thumbs[$name] = get_the_post_thumbnail_url($target, 'medium');
        }
    }
    // Split the editable intro group into the hero, then run the normal content
    // filters once on the article. No post or metadata writes occur on a visit.
    $blocks = parse_blocks($page->post_content);
    $intro = '';
    foreach ($blocks as $index => $block) {
        $classes = preg_split('/\s+/', $block['attrs']['className'] ?? '');
        if ($block['blockName'] === 'core/group' && in_array('ks-intro', $classes, true)) {
            $intro = render_block($block);
            unset($blocks[$index]);
            break;
        }
    }
    $body = apply_filters('the_content', serialize_blocks($blocks));
    return [
        'key' => $key, 'title' => $page->post_title, 'images' => $images, 'thumbs' => $thumbs,
        'links' => $links, 'lead' => relink($intro, $map), 'body' => relink($body, $map),
        'menu' => primary_navigation($map),
    ];
}
