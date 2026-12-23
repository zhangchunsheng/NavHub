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
     * Existing sites with the same destination URL or title are skipped by default.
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
                if ( $update ) {
                    $counts['categories']['updated']++;
                } else {
                    $counts['categories']['skipped']++;
                }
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
     * Find a site by its destination URL, falling back to its exact title.
     *
     * @param array $site Site data.
     * @return int Post ID, or 0 when not found.
     */
    private function find_site( $site ) {
        $args = array(
            'post_type'              => 'sites',
            'post_status'            => 'any',
            'posts_per_page'         => 1,
            'fields'                 => 'ids',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        );

        $url_query = array_merge(
            $args,
            array(
                'meta_key'   => '_sites_link',
                'meta_value' => $site['url'],
            )
        );
        $query = new WP_Query( $url_query );
        if ( ! empty( $query->posts ) ) {
            return (int) $query->posts[0];
        }

        $args['title'] = $site['title'];
        $query         = new WP_Query( $args );
        if ( empty( $query->posts ) ) {
            return 0;
        }

        return (int) $query->posts[0];
    }

    /**
     * Build post content with the description and source attribution.
     *
     * @param array $site Site data.
     * @return string
     */
    private function get_post_content( $site ) {
        return sprintf(
            '<p>%1$s</p><p>内容整理参考：<a href="%2$s" target="_blank" rel="noopener noreferrer">AI工具集</a></p>',
            esc_html( $site['description'] ),
            esc_url( $site['source'] )
        );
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
