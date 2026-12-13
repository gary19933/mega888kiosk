<?php
namespace KioskSupply\GuideTheme;

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
    return;
}
?>
<section id="comments" class="ksg-comments">
    <?php if ( have_comments() ) : ?>
        <h2><?php esc_html_e( 'Comments', 'kiosksupply-guide' ); ?></h2>
        <ol class="ksg-discussion">
            <?php wp_list_comments( [ 'style' => 'ol', 'avatar_size' => 36, 'short_ping' => true ] ); ?>
        </ol>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>
    <?php comment_form(); ?>
</section>
