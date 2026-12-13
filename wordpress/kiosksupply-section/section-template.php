<?php
namespace KioskSupply\Section;
defined('ABSPATH') || exit;
require_once __DIR__.'/layout.php';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<?php if (false === has_action('wp_head','_block_template_viewport_meta_tag')): ?>
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php endif; ?>
<?php if (!current_theme_supports('title-tag') && false===has_action('wp_head','_block_template_render_title_tag')) echo '<title>'.wp_get_document_title().'</title>'; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class('ks-document'); ?>>
<?php
wp_body_open();
while (have_posts()) {
    the_post();
    if (post_password_required()) { echo get_the_password_form(); continue; }
    render_section(section_data(get_post()));
}
wp_footer();
?>
</body>
</html>
