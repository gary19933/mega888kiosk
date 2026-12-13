<?php
/**
 * Classic-theme fallback for standalone sites. No section plugin is required.
 */
namespace KioskSupply\GuideTheme;

defined( 'ABSPATH' ) || exit;
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_fallback_assets' );
$ksg_site_name = get_bloginfo( 'name' ) ?: __( 'Home', 'kiosksupply-guide' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'ksg-fallback' ); ?>>
<?php wp_body_open(); ?>
<div class="ksg-frame" id="ksg-top">
    <a class="ksg-skip" href="#ksg-main"><?php esc_html_e( 'Skip to content', 'kiosksupply-guide' ); ?></a>
    <header class="ksg-header">
        <div class="ksg-wrap">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="ksg-name" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $ksg_site_name ); ?></a>
            <?php endif; ?>
            <nav aria-label="<?php esc_attr_e( 'Primary', 'kiosksupply-guide' ); ?>">
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( [
                        'theme_location' => 'primary',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ] );
                } else {
                    // Keep the same short navigation on search, blog and error pages.
                    $ksg_pages = section_pages( false );
                    echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'kiosksupply-guide' ) . '</a></li>';
                    foreach ( [ 'directory', 'mega' ] as $ksg_key ) {
                        if ( isset( $ksg_pages[ $ksg_key ] ) ) {
                            echo '<li><a href="' . esc_url( get_permalink( $ksg_pages[ $ksg_key ] ) ) . '">' . esc_html( catalogue()[ $ksg_key ]['label'] ) . '</a></li>';
                        }
                    }
                    echo '</ul>';
                }
                ?>
            </nav>
        </div>
    </header>
    <main class="ksg-main" id="ksg-main" tabindex="-1">
        <?php if ( is_404() ) : ?>
            <h1><?php esc_html_e( 'Page not found', 'kiosksupply-guide' ); ?></h1>
            <p><?php esc_html_e( 'Check the address or search for another page.', 'kiosksupply-guide' ); ?></p>
            <?php get_search_form(); ?>
        <?php else : ?>
            <?php if ( is_search() ) : ?>
                <?php /* translators: %s is the search term. */ ?>
                <h1><?php printf( esc_html__( 'Search results for “%s”', 'kiosksupply-guide' ), esc_html( get_search_query( false ) ) ); ?></h1>
            <?php elseif ( is_archive() ) : ?>
                <?php the_archive_title( '<h1>', '</h1>' ); ?>
                <?php the_archive_description( '<div class="ksg-description">', '</div>' ); ?>
            <?php elseif ( is_home() ) : ?>
                <h1><?php echo esc_html( single_post_title( '', false ) ?: __( 'Latest posts', 'kiosksupply-guide' ) ); ?></h1>
            <?php endif; ?>

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php $ksg_title = get_the_title() ?: __( 'Untitled', 'kiosksupply-guide' ); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'ksg-entry' ); ?>>
                        <?php if ( 'post' === get_post_type() ) : ?>
                            <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        <?php endif; ?>
                        <?php if ( is_singular() ) : ?>
                            <h1><?php echo esc_html( $ksg_title ); ?></h1>
                        <?php else : ?>
                            <h2><a href="<?php the_permalink(); ?>"><?php echo esc_html( $ksg_title ); ?></a></h2>
                        <?php endif; ?>
                        <?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
                            <?php the_post_thumbnail( 'large', [ 'class' => 'ksg-featured' ] ); ?>
                        <?php endif; ?>
                        <div class="ksg-copy">
                            <?php if ( is_singular() ) : ?>
                                <?php the_content(); ?>
                                <?php wp_link_pages(); ?>
                            <?php else : ?>
                                <?php the_excerpt(); ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php esc_html_e( 'Read more', 'kiosksupply-guide' ); ?>
                                    <span class="screen-reader-text"> <?php echo esc_html( $ksg_title ); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                    <?php
                    if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
                        comments_template();
                    }
                    ?>
                <?php endwhile; ?>
                <?php the_posts_pagination(); ?>
            <?php else : ?>
                <p><?php esc_html_e( 'No posts found. Try another search.', 'kiosksupply-guide' ); ?></p>
                <?php get_search_form(); ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    <footer class="ksg-footer">
        <div class="ksg-wrap">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $ksg_site_name ); ?></a>
            <a href="#ksg-top"><?php esc_html_e( 'Back to top', 'kiosksupply-guide' ); ?> ↑</a>
        </div>
    </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
