<?php
/**
 * Site-wide features used only when KioskSupply Guide is the active theme.
 */
namespace KioskSupply\GuideTheme;

defined( 'ABSPATH' ) || exit;

function setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'custom-logo', [ 'flex-width' => true, 'flex-height' => true ] );
    add_theme_support( 'html5', [ 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ] );
    register_nav_menu( 'primary', __( 'Primary', 'kiosksupply-guide' ) );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );

// Only index.php registers this callback. Section requests use their own template.
function enqueue_fallback_assets() {
    wp_enqueue_style(
        'kiosksupply-guide-fallback',
        get_template_directory_uri() . '/style.css',
        [],
        '3.0.0'
    );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/section.php';
