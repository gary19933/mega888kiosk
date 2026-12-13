<?php
/**
 * Create top-level drafts on a fresh installation. The site kit controls the
 * nonce, lock, release and any separate migration from an earlier installation.
 */
defined( 'ABSPATH' ) || exit;

final class KS3_Fresh {
    private const SLUGS = array(
        'home'          => 'kiosksupply',
        'directory'     => 'platform-information',
        'mega'          => 'mega888',
        'pussy888'      => 'pussy888',
        '918kiss'       => '918kiss',
        'joker-gaming'  => 'joker-gaming',
        'live22'        => 'live22',
        'newtown'       => 'newtown',
        'king855'       => 'king855',
        'xe88'          => 'xe88',
        'scr888'        => 'scr888',
        'evo888'        => 'evo888',
        'ace333'        => 'ace333',
        'lucky-palace'  => 'lucky-palace',
        'playboy'       => 'playboy',
        'roller-casino' => 'roller-casino',
        'suncity'       => 'suncity',
    );
    private const DATA_FILE = __DIR__ . '/pages.json';

    private static function pages() {
        $rows = is_readable( self::DATA_FILE ) ? json_decode( file_get_contents( self::DATA_FILE ), true ) : null;
        if ( ! is_array( $rows ) || count( $rows ) !== count( self::SLUGS ) ) {
            return new WP_Error( 'ks_data', sprintf( 'The package must contain %d page records in pages.json.', count( self::SLUGS ) ) );
        }
        $pages = array();
        $seen  = array();
        foreach ( $rows as $row ) {
            foreach ( array( 'key', 'slug', 'title', 'content', 'image', 'alt', 'seo_title', 'meta_description' ) as $field ) {
                if ( ! isset( $row[ $field ] ) || ! is_string( $row[ $field ] ) || ( 'alt' !== $field && '' === trim( $row[ $field ] ) ) ) {
                    return new WP_Error( 'ks_fields', 'Check the page package. A required field is missing or invalid.' );
                }
            }
            $key = $row['key'];
            if ( ! isset( self::SLUGS[ $key ] ) || self::SLUGS[ $key ] !== $row['slug'] || isset( $pages[ $key ] ) ) {
                return new WP_Error( 'ks_paths', 'The page keys or slugs do not match the planned pages.' );
            }
            preg_match_all( '/\{\{ks_([^{}]+)\}\}/', $row['content'], $matches );
            foreach ( $matches[1] as $target ) {
                if ( 'image_url' !== $target && ! isset( self::SLUGS[ $target ] ) ) {
                    return new WP_Error( 'ks_link', 'Unknown KioskSupply link in ' . $row['title'] . '. Check pages.json before importing.' );
                }
            }
            $path = __DIR__ . '/media/' . $row['image'];
            if ( ! preg_match( '/^[a-z0-9_-]+\.webp$/iD', $row['image'] ) || ! is_readable( $path ) || 'image/webp' !== wp_get_image_mime( $path ) ) {
                return new WP_Error( 'ks_image', 'A valid WebP image is required for ' . $row['title'] . '.' );
            }
            $hash = hash_file( 'sha256', $path );
            if ( ! $hash || isset( $seen[ $hash ] ) ) {
                return new WP_Error( 'ks_duplicate', 'Each page must have its own distinct character image.' );
            }
            $seen[ $hash ]   = true;
            $row['hash']     = $hash;
            $pages[ $key ]   = $row;
        }
        return $pages;
    }


    private static function slot( $key ) {
        return 'home' === $key ? 'parent' : $key;
    }

    // Refuse the entire import before writing its first draft if a later URL
    // conflicts. Drafts do not get WordPress's normal unique-slug enforcement.
    private static function queue() {
        global $wpdb;
        if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_pages' ) || ! current_user_can( 'upload_files' ) ) {
            return new WP_Error( 'ks3_access', 'Administrator access with permission to edit Pages and upload images is required.' );
        }
        $pages = self::pages();
        if ( is_wp_error( $pages ) ) {
            return $pages;
        }

        $ids = $wpdb->get_col(
            "SELECT DISTINCT p.ID FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON p.ID = m.post_id
             WHERE p.post_type = 'page' AND m.meta_key IN ('_ks3_fresh', '_ks_section_key', '_ks_import_slot')"
        );
        if ( $wpdb->last_error ) {
            return new WP_Error( 'ks3_lookup', 'Unable to check existing KioskSupply Pages.' );
        }
        $existing = array();
        foreach ( $ids as $id ) {
            $id   = (int) $id;
            $post = get_post( $id );
            $key  = get_post_meta( $id, '_ks_section_key', true );
            if ( ! is_string( $key ) || ! isset( self::SLUGS[ $key ] ) || isset( $existing[ $key ] ) ||
                array( '1' ) !== get_post_meta( $id, '_ks3_fresh', false ) ||
                array( $key ) !== get_post_meta( $id, '_ks_section_key', false ) ||
                array( self::slot( $key ) ) !== get_post_meta( $id, '_ks_import_slot', false ) ) {
                return new WP_Error( 'ks3_markers', 'Page #' . $id . ' belongs to a previous import or has conflicting markers. Review the existing Pages before continuing.' );
            }
            if ( ! $post || 'draft' !== $post->post_status || 0 !== (int) $post->post_parent ||
                $post->post_name !== self::SLUGS[ $key ] || 'kiosksupply-section.php' !== get_page_template_slug( $id ) ||
                ! current_user_can( 'edit_post', $id ) ) {
                return new WP_Error( 'ks3_draft', 'Check the status, path, access and template of imported draft #' . $id . ' before continuing.' );
            }
            $existing[ $key ] = $id;
        }
        if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) &&
            (int) get_option( 'page_on_front' ) !== ( $existing['home'] ?? 0 ) ) {
            return new WP_Error( 'ks3_front', 'Another Page is already set as the site homepage. Review the site before using a fresh import.' );
        }

        $queue  = array();
        $routes = get_option( 'permalink_structure' ) && get_option( 'rewrite_rules' );
        foreach ( self::SLUGS as $key => $slug ) {
            $id = $existing[ $key ] ?? 0;
            $clash = $wpdb->get_var( $wpdb->prepare(
                "SELECT ID FROM {$wpdb->posts} WHERE ID <> %d AND post_name = %s
                 AND (post_type IN ('post','attachment') OR (post_type = 'page' AND post_parent = 0)) LIMIT 1",
                $id, $slug
            ) );
            if ( $wpdb->last_error ) {
                return new WP_Error( 'ks3_lookup', 'Unable to check the path /' . $slug . '/.' );
            }
            $route = $routes ? url_to_postid( home_url( '/' . $slug . '/' ) ) : 0;
            if ( $clash || ( $route && (int) $route !== $id ) || wp_unique_post_slug( $slug, $id, 'publish', 'page', 0 ) !== $slug ) {
                return new WP_Error( 'ks3_conflict', 'The path /' . $slug . '/ is already in use or reserved. Resolve the conflict before continuing.' );
            }
            if ( $id ) {
                continue;
            }

            $page   = $pages[ $key ];
            $images = $wpdb->get_col( $wpdb->prepare(
                "SELECT p.ID FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON p.ID = m.post_id
                 WHERE p.post_type = 'attachment' AND m.meta_key = '_ks_import_sha256' AND m.meta_value = %s LIMIT 2",
                $page['hash']
            ) );
            $image = (int) ( $images[0] ?? 0 );
            if ( $wpdb->last_error || count( $images ) > 1 || ( $image && (
                array( $page['hash'] ) !== get_post_meta( $image, '_ks_import_sha256', false ) ||
                'trash' === get_post_status( $image ) || ! wp_attachment_is_image( $image ) || ! wp_get_attachment_url( $image )
            ) ) ) {
                return new WP_Error( 'ks3_media', 'Check for duplicate or unavailable artwork for ' . $page['title'] . ' in the Media Library.' );
            }
            $page['image_id'] = $image;
            $queue[] = $page;
        }
        return $queue;
    }

    private static function artwork( $page ) {
        $id = $page['image_id'];
        if ( $id ) {
            // Core records an attachment before creating its responsive sizes.
            // Resume only an interrupted sideload, leaving completed media alone.
            if ( get_post_meta( $id, '_ks_import_resizing', true ) ) {
                $metadata = wp_update_image_subsizes( $id );
                if ( is_wp_error( $metadata ) ) {
                    return $metadata;
                }
                delete_post_meta( $id, '_ks_import_resizing' );
            }
            return $id;
        }
        $tmp = wp_tempnam( $page['image'] );
        if ( ! $tmp ) {
            return new WP_Error( 'ks_temp', 'The server could not allocate temporary storage for the illustration.' );
        }
        try {
            if ( ! copy( __DIR__ . '/media/' . $page['image'], $tmp ) ) {
                return new WP_Error( 'ks_copy', 'The illustration could not be copied to temporary storage.' );
            }
            $id = media_handle_sideload(
                array( 'name' => $page['image'], 'tmp_name' => $tmp ), 0,
                $page['title'] . ' illustration',
                array( 'meta_input' => array(
                    '_ks_import_sha256'        => $page['hash'],
                    '_ks_import_resizing'      => 1,
                    '_wp_attachment_image_alt' => wp_slash( $page['alt'] ),
                ) )
            );
            if ( ! is_wp_error( $id ) ) {
                update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $page['alt'] ) );
                delete_post_meta( $id, '_ks_import_resizing' );
            }
            return $id;
        } finally {
            if ( file_exists( $tmp ) ) {
                wp_delete_file( $tmp );
            }
        }
    }


    public static function pending() {
        $queue = self::queue();
        return is_wp_error( $queue ) ? $queue : count( $queue );
    }

    public static function step() {
        $queue = self::queue();
        if ( is_wp_error( $queue ) || ! $queue ) {
            return is_wp_error( $queue ) ? $queue : 0;
        }
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $page  = $queue[0];
        $image = self::artwork( $page );
        if ( is_wp_error( $image ) ) {
            return $image;
        }
        if ( ! $image || ! wp_get_attachment_url( $image ) ) {
            return new WP_Error( 'ks3_upload', 'WordPress could not save the illustration. Check the Media Library and retry.' );
        }
        $tokens = array( '{{ks_image_url}}' => wp_get_attachment_url( $image ) );
        foreach ( self::SLUGS as $key => $slug ) {
            $tokens[ '{{ks_' . $key . '}}' ] = home_url( 'home' === $key ? '/' : '/' . $slug . '/' );
        }
        $meta = array(
            '_ks3_fresh'           => '1',
            '_ks_import_slot'      => self::slot( $page['key'] ),
            '_ks_section_key'      => $page['key'],
            '_ks_seo_title'        => $page['seo_title'],
            '_ks_meta_description' => $page['meta_description'],
            '_thumbnail_id'        => $image,
            '_wp_page_template'    => 'kiosksupply-section.php',
        );
        if ( defined( 'WPSEO_VERSION' ) && ! defined( 'RANK_MATH_VERSION' ) ) {
            $meta['_yoast_wpseo_title']    = $page['seo_title'];
            $meta['_yoast_wpseo_metadesc'] = $page['meta_description'];
        } elseif ( defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) ) {
            $meta['rank_math_title']       = $page['seo_title'];
            $meta['rank_math_description'] = $page['meta_description'];
        }

        $id = wp_insert_post( wp_slash( array(
            'post_type'    => 'page',
            'post_status'  => 'draft',
            'post_parent'  => 0,
            'post_name'    => $page['slug'],
            'post_title'   => $page['title'],
            'post_content' => strtr( $page['content'], $tokens ),
            'meta_input'   => $meta,
        ) ), true );
        if ( is_wp_error( $id ) ) {
            return $id;
        }
        if ( ! $id || 'draft' !== get_post_status( $id ) || get_page_uri( $id ) !== $page['slug'] ||
            get_post_thumbnail_id( $id ) !== (int) $image || get_page_template_slug( $id ) !== 'kiosksupply-section.php' ||
            get_post_meta( $id, '_ks3_fresh', true ) !== '1' || get_post_meta( $id, '_ks_section_key', true ) !== $page['key'] ||
            get_post_meta( $id, '_ks_import_slot', true ) !== self::slot( $page['key'] ) ) {
            return new WP_Error( 'ks3_insert', 'Review the newly inserted draft for ' . $page['title'] . '. WordPress could not confirm the expected page settings.' );
        }
        return count( $queue ) - 1;
    }
}
