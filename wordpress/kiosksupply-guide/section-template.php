<?php
namespace KioskSupply\GuideTheme;
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_section_assets');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('ks-document'); ?>>
<?php
wp_body_open();
while (have_posts()) {
    the_post();
    if (post_password_required()) {
        echo '<main class="ks-locked">' . get_the_password_form() . '</main>';
        continue;
    }
    render_section(section_data(get_post()));
}
wp_footer();
?>
</body>
</html>
