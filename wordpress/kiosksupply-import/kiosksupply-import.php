<?php
/**
 * Plugin Name: KioskSupply Draft Import
 * Description: Preview and import the KioskSupply home, platform directory and 15 guides as editable drafts under Tools.
 * Version: 2.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: KioskSupply
 */

defined( 'ABSPATH' ) || exit;

final class KioskSupply_Draft_Import {
    // Keep the original three keys stable. Their import markers identify pilot
    // drafts even after an editor changes their titles, locations or artwork.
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
    private const PREVIEW_SLUG = 'kiosksupply-home-preview';
    private const DATA_FILE = __DIR__ . '/pages.json';

    public static function menu() {
        add_management_page( 'KioskSupply drafts', 'KioskSupply drafts', 'manage_options', 'kiosksupply-import', array( __CLASS__, 'screen' ) );
    }

    private static function allowed() {
        return current_user_can( 'manage_options' ) && current_user_can( 'edit_pages' ) && current_user_can( 'upload_files' );
    }

    private static function path( $key ) {
        return '/kiosksupply/' . ( 'home' === $key ? '' : self::SLUGS[ $key ] . '/' );
    }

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

    // Drafts bypass WordPress's normal slug uniqueness check. Count drafts and
    // attachments explicitly and check public routes that resolve to other posts.
    private static function occupants( $slug, $parent, $path ) {
        global $wpdb;
        $ids = array();
        // A null parent means a new hierarchy. Matching top-level slugs are
        // unrelated in that case, but a plugin can still own the public path.
        if ( null !== $parent ) {
            $ids = $wpdb->get_col( $wpdb->prepare(
                "SELECT ID FROM {$wpdb->posts} WHERE post_parent = %d AND post_name = %s AND post_type IN ('page', 'attachment')",
                $parent, $slug
            ) );
        }
        if ( get_option( 'permalink_structure' ) ) {
            $ids[] = url_to_postid( home_url( $path ) );
        }
        return array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) );
    }

    // An editor might have moved, renamed or trashed a draft since import.
    // Its origin marker stays with the record, independent of its current URL.
    private static function previous( $type, $field, $value ) {
        global $wpdb;
        return (int) $wpdb->get_var( $wpdb->prepare(
            "SELECT p.ID FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID
             WHERE p.post_type = %s AND m.meta_key = %s AND m.meta_value = %s ORDER BY p.ID LIMIT 1",
            $type, $field, $value
        ) );
    }

    public static function plan() {
        if ( ! self::allowed() ) {
            return new WP_Error( 'ks_access', 'Administrator access with page editing and media upload permissions is required.' );
        }
        $pages = self::pages();
        if ( is_wp_error( $pages ) ) {
            return $pages;
        }
        $roots     = self::occupants( self::SLUGS['home'], 0, self::path( 'home' ) );
        $parent    = $roots[0] ?? 0;
        $prior     = self::previous( 'page', '_ks_import_slot', 'parent' );
        $existing  = $parent ? get_post( $parent ) : null;
        if ( $parent && 'page' === get_option( 'show_on_front' ) && in_array( $parent, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) ) {
            return new WP_Error( 'ks_site_home', 'WordPress uses the matching Page as the site homepage or posts index. Review the section path before importing.' );
        }
        if ( count( $roots ) > 1 || ( $prior && $prior !== $parent ) || ( $parent && (
            ! $existing || 'page' !== $existing->post_type || 'kiosksupply' !== get_page_uri( $existing ) ||
            ! in_array( $existing->post_status, array( 'publish', 'draft', 'private', 'pending', 'future' ), true ) ||
            ! current_user_can( 'edit_post', $parent )
        ) ) ) {
            return new WP_Error( 'ks_parent', 'The parent path is ambiguous, inaccessible or has moved. Check /kiosksupply/ and any previous draft in Trash before importing.' );
        }

        $use_preview = $parent && $parent !== $prior;
        $items       = array();
        foreach ( self::SLUGS as $key => $slug ) {
            $home = 'home' === $key;
            $slot = $home ? ( $use_preview ? 'preview' : 'parent' ) : $key;
            $slug = 'preview' === $slot ? self::PREVIEW_SLUG : $slug;
            $path = 'preview' === $slot ? '/' . $slug . '/' : self::path( $key );
            $id   = self::previous( 'page', '_ks_import_slot', $slot );
            if ( $id ) {
                $status = 'Already imported. Keep all edits.';
            } else {
                $ids = self::occupants( $slug, $home ? 0 : ( $parent ?: null ), $path );
                $id  = $ids[0] ?? 0;
                $status = $id ? 'Path in use. Skip and preserve existing content.' : 'Create draft';
            }
            $items[ $key ] = compact( 'slot', 'slug', 'path', 'id', 'status' );
        }
        return compact( 'parent', 'items', 'pages' );
    }

    private static function artwork( $page ) {
        $id = self::previous( 'attachment', '_ks_import_sha256', $page['hash'] );
        if ( $id ) {
            if ( 'trash' === get_post_status( $id ) || ! wp_attachment_is_image( $id ) || ! wp_get_attachment_url( $id ) ) {
                return new WP_Error( 'ks_media', 'Check the previously imported artwork in the Media Library before retrying.' );
            }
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

    private static function seo_plugin() {
        $yoast = defined( 'WPSEO_VERSION' );
        $rank  = defined( 'RANK_MATH_VERSION' );
        if ( $yoast && $rank ) {
            return 'Both SEO plugins detected. Only the draft’s local metadata will be stored.';
        }
        return $yoast ? 'Yoast SEO' : ( $rank ? 'Rank Math' : 'Local metadata only' );
    }

    private static function insert( $page, $item, $parent ) {
        $image = self::artwork( $page );
        if ( is_wp_error( $image ) ) {
            return $image;
        }
        $tokens = array( '{{ks_image_url}}' => wp_get_attachment_url( $image ) );
        foreach ( array_keys( self::SLUGS ) as $key ) {
            $tokens[ '{{ks_' . $key . '}}' ] = home_url( self::path( $key ) );
        }
        $meta = array(
            '_ks_import_slot'      => $item['slot'],
            '_ks_section_key'      => $page['key'],
            '_ks_seo_title'        => $page['seo_title'],
            '_ks_meta_description' => $page['meta_description'],
            '_thumbnail_id'        => $image,
        );
        if ( defined( 'KIOSKSUPPLY_SECTION' ) ) {
            $meta['_wp_page_template'] = 'kiosksupply-section.php';
        }
        if ( 'Yoast SEO' === self::seo_plugin() ) {
            $meta['_yoast_wpseo_title']    = $page['seo_title'];
            $meta['_yoast_wpseo_metadesc'] = $page['meta_description'];
        } elseif ( 'Rank Math' === self::seo_plugin() ) {
            $meta['rank_math_title']       = $page['seo_title'];
            $meta['rank_math_description'] = $page['meta_description'];
        }
        return wp_insert_post( wp_slash( array(
            'post_type'    => 'page',
            'post_status'  => 'draft',
            'post_parent'  => $parent,
            'post_name'    => $item['slug'],
            'post_title'   => $page['title'],
            'post_content' => strtr( $page['content'], $tokens ),
            'meta_input'   => $meta,
        ) ), true );
    }

    // Programmatic callers can process all drafts. The Tools screen uses one
    // image and Page per request, so no browser request has to resize 17 images.
    public static function run( $allow_new_parent = false, $limit = 0 ) {
        if ( ! self::allowed() ) {
            return new WP_Error( 'ks_access', 'Administrator access is required.' );
        }
        // Serialize double clicks without storing settings in the WordPress database.
        $lock = is_readable( self::DATA_FILE ) ? fopen( self::DATA_FILE, 'r' ) : false;
        if ( ! $lock || ! flock( $lock, LOCK_EX | LOCK_NB ) ) {
            if ( $lock ) {
                fclose( $lock );
            }
            return new WP_Error( 'ks_busy', 'The package is unavailable or another import is running. Refresh the preview before retrying.' );
        }
        try {
            $plan = self::plan();
            if ( is_wp_error( $plan ) ) {
                return $plan;
            }
            $parent = $plan['parent'];
            if ( ! $parent && ! $allow_new_parent ) {
                return new WP_Error( 'ks_missing', 'No existing /kiosksupply/ Page was found. Creating a new staging parent needs explicit confirmation.' );
            }
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';
            require_once ABSPATH . 'wp-admin/includes/image.php';
            $result = array( 'created' => array(), 'skipped' => array() );
            foreach ( $plan['items'] as $key => $item ) {
                if ( $item['id'] ) {
                    $result['skipped'][ $key ] = $item['id'];
                    continue;
                }
                if ( $limit && count( $result['created'] ) >= $limit ) {
                    continue;
                }
                $id = self::insert( $plan['pages'][ $key ], $item, 'home' === $key ? 0 : $parent );
                if ( is_wp_error( $id ) || ! $id ) {
                    return new WP_Error( 'ks_insert', $item['path'] . ' — ' . ( is_wp_error( $id ) ? $id->get_error_message() : 'Could not create the draft.' ) . ' Retry after resolving the issue. Completed drafts will be preserved.' );
                }
                $result['created'][ $key ] = $id;
                if ( 'parent' === $item['slot'] ) {
                    $parent = $id;
                }
            }
            return $result;
        } finally {
            flock( $lock, LOCK_UN );
            fclose( $lock );
        }
    }

    public static function next_draft() {
        check_ajax_referer( 'ks_create_drafts', '_wpnonce' );
        $result = self::run( isset( $_POST['ks_new_parent'] ) && '1' === $_POST['ks_new_parent'], 1 );
        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }
        wp_send_json_success( array(
            'remaining' => count( self::SLUGS ) - count( $result['created'] ) - count( $result['skipped'] ),
        ) );
    }

    private static function form( $pending, $new_parent ) {
        ?>
        <form id="ks-import-form" method="post">
            <?php wp_nonce_field( 'ks_create_drafts' ); ?>
            <?php if ( $new_parent ) : ?>
                <p><label><input type="checkbox" name="ks_new_parent" value="1" required> Create a new draft parent at /kiosksupply/ on this staging site.</label></p>
            <?php endif; ?>
            <p>Remaining drafts: <strong><?php echo (int) $pending; ?></strong>. Each draft imports separately. If the connection drops, reopen this screen and import the remaining drafts. Earlier work stays intact.</p>
            <noscript><p>With JavaScript disabled, each click imports one draft. Repeat until there are no remaining drafts.</p></noscript>
            <?php submit_button( 'Import missing drafts', 'primary', 'ks_create' ); ?>
            <p id="ks-import-progress" role="status" aria-live="polite"></p>
        </form>
        <script>
        (() => {
            if (!window.fetch || !window.FormData || !window.ajaxurl) return;
            const form = document.getElementById('ks-import-form');
            const button = form.querySelector('[type="submit"]');
            const progress = document.getElementById('ks-import-progress');
            const initial = <?php echo (int) $pending; ?>;
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (button.disabled) return;
                button.disabled = true;
                const data = new FormData(form);
                data.set('action', 'ks_import_next');
                try {
                    for (let step = 1; step <= initial; step++) {
                        progress.textContent = 'Importing draft ' + step + ' of ' + initial + '…';
                        const response = await fetch(window.ajaxurl, {method: 'POST', body: data, credentials: 'same-origin'});
                        const result = await response.json();
                        if (!response.ok || !result || !result.success) {
                            progress.textContent = typeof result?.data === 'string' ? result.data : 'The import stopped. Refresh this screen to continue.';
                            button.disabled = false;
                            return;
                        }
                        data.delete('ks_new_parent');
                        if (result.data.remaining === 0) break;
                    }
                    progress.textContent = 'Refreshing draft previews…';
                    window.location.replace(<?php echo wp_json_encode( admin_url( 'tools.php?page=kiosksupply-import' ) ); ?>);
                } catch (error) {
                    progress.textContent = 'Import interrupted. Refresh this screen and import the remaining drafts.';
                    button.disabled = false;
                }
            });
        })();
        </script>
        <?php
    }

    private static function notice( $text, $error = false ) {
        echo '<div class="notice ' . ( $error ? 'notice-error' : 'notice-success' ) . '"><p>' . esc_html( $text ) . '</p></div>';
    }

    public static function screen() {
        if ( ! self::allowed() ) {
            wp_die( 'Administrator access with page editing and media upload permissions is required.' );
        }
        echo '<div class="wrap"><h1>KioskSupply drafts</h1>';
        if ( isset( $_POST['ks_create'] ) ) {
            check_admin_referer( 'ks_create_drafts' );
            // Fallback for browsers with JavaScript disabled.
            $result = self::run( isset( $_POST['ks_new_parent'] ) && '1' === $_POST['ks_new_parent'], 1 );
            if ( is_wp_error( $result ) ) {
                self::notice( $result->get_error_message(), true );
            } else {
                self::notice( sprintf( 'Drafts created this step: %d. Nothing was published.', count( $result['created'] ) ) );
            }
        }
        $plan = self::plan();
        if ( is_wp_error( $plan ) ) {
            self::notice( $plan->get_error_message(), true );
            echo '</div>';
            return;
        }
        echo '<p>Review the planned paths before importing. Previously imported drafts, including any pilot edits, stay unchanged. The importer never publishes Pages or changes the site homepage, theme or navigation.</p>';
        if ( $plan['parent'] ) {
            echo '<p>Parent Page #' . (int) $plan['parent'] . ' at <code>/kiosksupply/</code> will stay unchanged.</p>';
            if ( 'preview' === $plan['items']['home']['slot'] ) {
                echo '<p>The home preview is a separate draft. After review, transfer the approved content, template, SEO fields and Featured Image to the existing parent. Keep the preview unpublished.</p>';
            }
        } else {
            echo '<p><strong>No parent Page found.</strong> On an existing site, check how /kiosksupply/ is served before continuing.</p>';
        }
        if ( ! defined( 'KIOSKSUPPLY_SECTION' ) ) {
            echo '<p><strong>Layout plugin inactive.</strong> Activate KioskSupply Section before importing to assign the custom page template automatically.</p>';
        }
        if ( ! get_option( 'permalink_structure' ) ) {
            echo '<p><strong>Plain permalinks detected.</strong> Use Preview for these drafts. Review URL routing before launch because this importer leaves permalink settings unchanged.</p>';
        }
        echo '<p>SEO fields: ' . esc_html( self::seo_plugin() ) . '</p>';
        echo '<table class="widefat striped"><thead><tr><th>Page and illustration</th><th>Planned path</th><th>Next import</th><th>Review</th></tr></thead><tbody>';
        $pending   = 0;
        $conflicts = 0;
        foreach ( $plan['items'] as $key => $item ) {
            $page = $plan['pages'][ $key ];
            $id   = $item['id'];
            if ( $id && get_post_meta( $id, '_ks_import_slot', true ) !== $item['slot'] ) {
                ++$conflicts;
            }
            echo '<tr><td>' . esc_html( $page['title'] ) . '<br><code>' . esc_html( $page['image'] ) . '</code></td><td><code>' . esc_html( $item['path'] ) . '</code></td><td>' . esc_html( $item['status'] ) . '</td><td>';
            if ( ! $id ) {
                ++$pending;
                echo '—';
            } elseif ( current_user_can( 'edit_post', $id ) && 'trash' !== get_post_status( $id ) ) {
                echo '<a href="' . esc_url( get_edit_post_link( $id ) ) . '">Edit #' . (int) $id . '</a>';
                if ( 'page' === get_post_type( $id ) ) {
                    echo ' &middot; <a href="' . esc_url( get_preview_post_link( $id ) ) . '" target="_blank" rel="noopener">Preview</a>';
                }
            } else {
                echo 'Check record #' . (int) $id;
            }
            echo '</td></tr>';
        }
        echo '</tbody></table>';
        if ( $conflicts ) {
            echo '<p><strong>Occupied paths skipped: ' . (int) $conflicts . '.</strong> Check the existing records above before releasing any pages.</p>';
        }
        if ( $pending ) {
            self::form( $pending, ! $plan['parent'] );
        } else {
            echo '<p><strong>No drafts left to import.</strong> Imported Pages: ' . ( count( self::SLUGS ) - $conflicts ) . '.</p>';
        }
        echo '<p>Open each draft with Preview. Links to planned URLs may remain unavailable until the destination is published. After review you can deactivate this importer and keep the section layout plugin active.</p></div>';
    }
}

add_action( 'admin_menu', array( 'KioskSupply_Draft_Import', 'menu' ) );
add_action( 'wp_ajax_ks_import_next', array( 'KioskSupply_Draft_Import', 'next_draft' ) );
