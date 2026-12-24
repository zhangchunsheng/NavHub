<?php
/**
 * WP-CLI demo content seed command.
 *
 * @package NavHub
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Seed NavHub favorites categories and sites.
 */
class NavHub_Seed_Command {

    /**
     * Create missing demo categories and sites.
     *
     * Existing sites with the same title are skipped by default.
     *
     * ## OPTIONS
     *
     * [--update]
     * : Update the content, metadata, status, and category of existing sites.
     *
     * ## EXAMPLES
     *
     *     wp navhub seed
     *     wp navhub seed --update
     *     wp navhub seed --url=https://example.com/subsite/
     *
     * On multisite, WP-CLI's global --url parameter selects the target blog.
     * Each blog is seeded independently; no network-wide changes are made.
     * Do not use --skip-themes: this command and its content types belong to the theme.
     *
     * @param array $args       Positional arguments.
     * @param array $assoc_args Associative arguments.
     */
    public function __invoke( $args, $assoc_args ) {
        $update = isset( $assoc_args['update'] );
        $groups = require get_theme_file_path( '/data/ai-tools.php' );
        $counts = array(
            'categories' => array(
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
            ),
            'sites'      => array(
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
            ),
        );

        foreach ( $groups as $group ) {
            $term = get_term_by( 'slug', $group['slug'], 'favorites' );
            $this->check_error( $term, sprintf( 'Unable to read category %s', $group['slug'] ) );

            if ( $term ) {
                $term_id = (int) $term->term_id;
                $counts['categories']['skipped']++;
            } else {
                $result = wp_insert_term(
                    $group['name'],
                    'favorites',
                    array( 'slug' => $group['slug'] )
                );
                $this->check_error( $result, sprintf( 'Unable to create category %s', $group['name'] ) );
                $term_id = (int) $result['term_id'];
                $counts['categories']['created']++;
            }

            $term_meta = array(
                '_term_order' => $group['order'],
                '_term_ico'   => $group['icon'],
                '_view_user'  => 0,
            );
            foreach ( $term_meta as $key => $value ) {
                $result = update_term_meta( $term_id, $key, $value );
                $this->check_error( $result, sprintf( 'Unable to save category meta %s', $key ) );
            }

            foreach ( $group['sites'] as $site ) {
                $post_id = $this->find_site( $site );

                if ( $post_id && ! $update ) {
                    $counts['sites']['skipped']++;
                    continue;
                }

                $content = $this->get_post_content( $site );
                $postarr = array(
                    'post_status'    => 'publish',
                    'comment_status' => 'closed',
                    'ping_status'    => 'closed',
                    'post_content'   => wp_slash( $content ),
                );

                if ( $post_id ) {
                    $postarr['ID'] = $post_id;
                    $result        = wp_update_post( $postarr, true );
                    $this->check_error( $result, sprintf( 'Unable to update site %s', $site['title'] ) );
                    $post_id = (int) $result;
                    $counts['sites']['updated']++;
                } else {
                    $postarr['post_type']  = 'sites';
                    $postarr['post_title'] = $site['title'];
                    $result = wp_insert_post( $postarr, true );
                    $this->check_error( $result, sprintf( 'Unable to create site %s', $site['title'] ) );
                    $post_id = (int) $result;
                    $counts['sites']['created']++;
                }

                $post_meta = array(
                    '_sites_link'     => $site['url'],
                    '_sites_sescribe' => $site['description'],
                    '_sites_order'    => $site['order'],
                    '_visible'        => 0,
                );
                foreach ( $post_meta as $key => $value ) {
                    $result = update_post_meta( $post_id, $key, $value );
                    $this->check_error( $result, sprintf( 'Unable to save site meta %s for %s', $key, $site['title'] ) );
                }

                if ( ! empty( $site['image'] ) ) {
                    $result = update_post_meta( $post_id, '_thumbnail', esc_url_raw( $site['image'] ) );
                    $this->check_error( $result, sprintf( 'Unable to save site image for %s', $site['title'] ) );
                }

                $result = wp_set_post_terms( $post_id, array( $term_id ), 'favorites' );
                $this->check_error( $result, sprintf( 'Unable to assign category for %s', $site['title'] ) );
                if ( false === $result ) {
                    WP_CLI::error( sprintf( 'Unable to assign category for %s', $site['title'] ) );
                }
            }
        }

        WP_CLI::log(
            sprintf(
                'Categories: created=%d, updated=%d, skipped=%d',
                $counts['categories']['created'],
                $counts['categories']['updated'],
                $counts['categories']['skipped']
            )
        );
        WP_CLI::success(
            sprintf(
                'Sites: created=%d, updated=%d, skipped=%d',
                $counts['sites']['created'],
                $counts['sites']['updated'],
                $counts['sites']['skipped']
            )
        );
    }

    /**
     * Find a site by its canonical link, then fall back to its exact title.
     *
     * @param array $site Site data.
     * @return int Post ID, or 0 when not found.
     */
    private function find_site( $site ) {
        $query = new WP_Query(
            array(
                'post_type'              => 'sites',
                'post_status'            => 'any',
                'posts_per_page'         => 1,
                'fields'                 => 'ids',
                'no_found_rows'          => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
                'meta_query'             => array(
                    array(
                        'key'     => '_sites_link',
                        'value'   => $site['url'],
                        'compare' => '=',
                    ),
                ),
            )
        );

        if ( ! empty( $query->posts ) ) {
            return (int) $query->posts[0];
        }

        return $this->find_site_by_title( $site['title'] );
    }

    /**
     * Find a site by its exact title.
     *
     * @param string $title Site title.
     * @return int Post ID, or 0 when not found.
     */
    private function find_site_by_title( $title ) {
        $query = new WP_Query(
            array(
                'post_type'              => 'sites',
                'post_status'            => 'any',
                'title'                  => $title,
                'posts_per_page'         => 1,
                'fields'                 => 'ids',
                'no_found_rows'          => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            )
        );

        if ( empty( $query->posts ) ) {
            return 0;
        }

        return (int) $query->posts[0];
    }

    /**
     * Build post content with the site description.
     *
     * @param array $site Site data.
     * @return string
     */
    private function get_post_content( $site ) {
        return sprintf( '<p>%s</p>', esc_html( $site['description'] ) );
    }

    /**
     * Stop the command when WordPress returns an error.
     *
     * @param mixed  $result  WordPress operation result.
     * @param string $message Error context.
     */
    private function check_error( $result, $message ) {
        if ( is_wp_error( $result ) ) {
            WP_CLI::error( $message . ': ' . $result->get_error_message() );
        }
    }
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'navhub seed', 'NavHub_Seed_Command' );
}
