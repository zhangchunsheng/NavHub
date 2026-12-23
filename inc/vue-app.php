<?php
/**
 * Vue application bootstrap and WordPress data bridge.
 *
 * @package NavHub
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * The compiled application is required. The PHP templates remain a fallback.
 */
function navhub_vue_app_enabled() {
    if ( is_admin() || ( ! is_home() && ! is_front_page() && ! is_singular( 'sites' ) ) ) {
        return false;
    }

    $entry = navhub_vue_manifest_entry();
    return $entry && file_exists( get_theme_file_path( '/assets/dist/' . $entry['file'] ) );
}

/**
 * Backward-compatible name used by the original home integration.
 */
function navhub_vue_home_enabled() {
    return navhub_vue_app_enabled();
}

/**
 * Read the Vite manifest and return the main entry.
 */
function navhub_vue_manifest_entry() {
    static $entry = null;

    if ( null !== $entry ) {
        return $entry;
    }

    $manifest_path = get_theme_file_path( '/assets/dist/manifest.json' );
    if ( ! file_exists( $manifest_path ) ) {
        return false;
    }

    $manifest = json_decode( file_get_contents( $manifest_path ), true );
    if ( empty( $manifest['resources/js/main.js']['file'] ) ) {
        return false;
    }

    $entry = $manifest['resources/js/main.js'];
    return $entry;
}

/**
 * Enqueue the self-contained production build and its WordPress data.
 */
function navhub_enqueue_vue_app() {
    $entry = navhub_vue_manifest_entry();
    if ( ! $entry ) {
        return;
    }

    $script_path = get_theme_file_path( '/assets/dist/' . $entry['file'] );
    if ( ! file_exists( $script_path ) ) {
        return;
    }

    $version = (string) filemtime( $script_path );
    if ( ! empty( $entry['css'] ) ) {
        foreach ( $entry['css'] as $index => $css_file ) {
            $css_path = get_theme_file_path( '/assets/dist/' . $css_file );
            if ( file_exists( $css_path ) ) {
                wp_enqueue_style( 'navhub-vue-' . $index, get_theme_file_uri( '/assets/dist/' . $css_file ), array(), (string) filemtime( $css_path ) );
            }
        }
    }

    wp_enqueue_script( 'navhub-vue-app', get_theme_file_uri( '/assets/dist/' . $entry['file'] ), array(), $version, true );
    wp_script_add_data( 'navhub-vue-app', 'type', 'module' );
    if ( is_singular( 'sites' ) && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
    wp_add_inline_script(
        'navhub-vue-app',
        'window.NavHubData = ' . wp_json_encode( navhub_get_vue_data(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE ) . ';',
        'before'
    );
}

/**
 * Mark the Vite bundle as an ES module on WordPress versions without script modules.
 */
function navhub_vue_script_type( $tag, $handle ) {
    if ( 'navhub-vue-app' !== $handle ) {
        return $tag;
    }

    if ( preg_match( '/\stype=([\"\'])(.*?)\1/i', $tag ) ) {
        return preg_replace( '/\stype=([\"\'])(.*?)\1/i', ' type=$1module$1', $tag, 1 );
    }

    return str_replace( '<script ', '<script type="module" ', $tag );
}
add_filter( 'script_loader_tag', 'navhub_vue_script_type', PHP_INT_MAX, 2 );

/**
 * Locate the public contribution page without assuming a fixed permalink.
 */
function navhub_vue_contribute_url() {
    $pages = get_pages(
        array(
            'meta_key'    => '_wp_page_template',
            'meta_value'  => 'template-contribute.php',
            'number'      => 1,
            'post_status' => 'publish',
        )
    );

    return empty( $pages ) ? '' : get_permalink( $pages[0] );
}

/**
 * Build a remote favicon URL using the existing theme settings.
 */
function navhub_vue_site_image( $post, $link_url ) {
    $thumbnail = io_theme_get_thumb( $post );
    if ( $thumbnail ) {
        return $thumbnail;
    }

    if ( ! $link_url ) {
        return '';
    }

    return navhub_decode_stored_code( io_get_option( 'ico_url', 'https://t3.gstatic.cn/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&size=256&url=' ) )
        . format_url( $link_url )
        . navhub_decode_stored_code( io_get_option( 'ico_png', '' ) );
}

/**
 * Convert a sites post to the shared card shape used by home and detail pages.
 */
function navhub_vue_format_site( $post ) {
    if ( 1 !== io_is_visible( get_post_meta( $post->ID, '_visible', true ) ) ) {
        return false;
    }

    $link_url = get_post_meta( $post->ID, '_sites_link', true );
    $description = get_post_meta( $post->ID, '_sites_sescribe', true );
    return array(
        'id'          => (int) $post->ID,
        'title'       => get_the_title( $post ),
        'url'         => $link_url ? $link_url : get_permalink( $post ),
        'description' => $description ? $description : io_get_excerpt( 90, '_seo_desc', '...', $post ),
        'image'       => navhub_vue_site_image( $post, $link_url ),
        'permalink'   => get_permalink( $post ),
    );
}

/**
 * Query the public sites assigned to a category.
 */
function navhub_vue_category_sites( $term ) {
    $limit = (int) io_get_option( 'site_n', -1 );
    if ( 0 === $limit ) {
        $limit = (int) get_option( 'posts_per_page' );
    }

    $posts = get_posts(
        array(
            'post_type'           => 'sites',
            'post_status'         => 'publish',
            'posts_per_page'      => $limit,
            'ignore_sticky_posts' => true,
            'meta_key'            => '_sites_order',
            'orderby'             => array(
                'meta_value_num' => 'DESC',
                'ID'             => 'DESC',
            ),
            'tax_query'           => array(
                array(
                    'taxonomy' => 'favorites',
                    'field'    => 'id',
                    'terms'    => $term->term_id,
                ),
            ),
        )
    );

    $sites = array();
    foreach ( $posts as $post ) {
        $site = navhub_vue_format_site( $post );
        if ( $site ) {
            $sites[] = $site;
        }
    }

    return $sites;
}

/**
 * Build the current sites detail, related cards and server-rendered comments.
 */
function navhub_vue_site_detail( $detail_post ) {
    $permalink = get_permalink( $detail_post );
    $visibility = io_is_visible( get_post_meta( $detail_post->ID, '_visible', true ) );
    if ( 2 === $visibility ) {
        return array(
            'locked'   => true,
            'loginUrl' => wp_login_url( $permalink ),
        );
    }

    $link_url = get_post_meta( $detail_post->ID, '_sites_link', true );
    $target_url = $link_url;
    if ( $link_url && io_get_option( 'is_go' ) ) {
        $target_url = home_url( '/go/?url=' . base64_encode( $link_url ) );
    }

    $categories = array();
    $term_ids = array();
    $terms = get_the_terms( $detail_post->ID, 'favorites' );
    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $term_ids[] = (int) $term->term_id;
            $term_link = get_term_link( $term );
            $categories[] = array(
                'id'   => (int) $term->term_id,
                'name' => $term->name,
                'slug' => $term->slug,
                'url'  => is_wp_error( $term_link ) ? '' : $term_link,
            );
        }
    }

    $related = array();
    if ( $term_ids ) {
        $related_posts = get_posts(
            array(
                'post_type'      => 'sites',
                'post_status'    => 'publish',
                'posts_per_page' => 6,
                'orderby'        => 'rand',
                'post__not_in'   => array( $detail_post->ID ),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'favorites',
                        'field'    => 'id',
                        'terms'    => $term_ids,
                    ),
                ),
            )
        );
        foreach ( $related_posts as $related_post ) {
            $site = navhub_vue_format_site( $related_post );
            if ( $site ) {
                $related[] = $site;
            }
        }
    }

    $qr_target = $link_url ? $link_url : $permalink;
    $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=10&data=' . rawurlencode( $qr_target );
    $qr_name = __( '手机查看', 'i_theme' );
    $wechat_qr = get_post_meta( $detail_post->ID, '_wechat_qr', true );
    if ( $wechat_qr ) {
        $qr_url = $wechat_qr;
        $qr_name = __( '公众号', 'i_theme' );
    }

    global $post;
    $post = $detail_post;
    setup_postdata( $post );
    $content = apply_filters( 'the_content', $detail_post->post_content );
    $comments_html = '';
    if ( comments_open() || get_comments_number() ) {
        ob_start();
        comments_template();
        $comments_html = ob_get_clean();
    }
    wp_reset_postdata();

    return array(
        'locked'       => false,
        'id'           => (int) $detail_post->ID,
        'title'        => get_the_title( $detail_post ),
        'description'  => get_post_meta( $detail_post->ID, '_sites_sescribe', true ),
        'content'      => $content,
        'targetUrl'    => $target_url,
        'image'        => navhub_vue_site_image( $detail_post, $link_url ),
        'permalink'    => $permalink,
        'categories'   => $categories,
        'qrUrl'        => $qr_url,
        'qrName'       => $qr_name,
        'editUrl'      => current_user_can( 'edit_post', $detail_post->ID ) ? get_edit_post_link( $detail_post->ID ) : '',
        'related'      => $related,
        'commentsHtml' => $comments_html,
        'adRight'      => io_get_option( 'ad_right_s' ) ? navhub_decode_stored_code( stripslashes( io_get_option( 'ad_right', '' ) ) ) : '',
        'adFooter'     => io_get_option( 'ad_footer_s' ) ? navhub_decode_stored_code( stripslashes( io_get_option( 'ad_footer', '' ) ) ) : '',
    );
}

/**
 * Build the public application configuration. No credentials are exposed here.
 */
function navhub_get_vue_data() {
    $categories = array();
    $parents = get_categories(
        array(
            'taxonomy'   => 'favorites',
            'parent'     => 0,
            'meta_key'   => '_term_order',
            'orderby'    => 'meta_value_num',
            'order'      => 'DESC',
            'hide_empty' => 0,
        )
    );

    foreach ( $parents as $parent ) {
        if ( 0 === io_is_visible( get_term_meta( $parent->term_id, '_view_user', true ) ) ) {
            continue;
        }

        $children = get_categories(
            array(
                'taxonomy'   => 'favorites',
                'meta_key'   => '_term_order',
                'orderby'    => 'meta_value_num',
                'order'      => 'DESC',
                'child_of'   => $parent->term_id,
                'hide_empty' => 0,
            )
        );
        $terms = empty( $children ) ? array( $parent ) : $children;

        foreach ( $terms as $term ) {
            $visibility = io_is_visible( get_term_meta( $term->term_id, '_view_user', true ) );
            if ( 0 === $visibility ) {
                continue;
            }

            $locked = ( 2 === $visibility );
            $sites = $locked ? array() : navhub_vue_category_sites( $term );
            if ( ! $locked && empty( $sites ) ) {
                continue;
            }

            $term_link = get_term_link( $term );
            $categories[] = array(
                'id'       => (int) $term->term_id,
                'key'      => $term->slug,
                'name'     => $term->name,
                'slug'     => $term->slug,
                'url'      => is_wp_error( $term_link ) ? '' : $term_link,
                'total'    => (int) $term->count,
                'locked'   => $locked,
                'loginUrl' => $locked ? wp_login_url( is_wp_error( $term_link ) ? home_url() : $term_link ) : '',
                'sites'    => $sites,
            );
        }
    }

    $hot_sites = array();
    foreach ( $categories as $category ) {
        foreach ( $category['sites'] as $site ) {
            $hot_sites[] = $site;
            if ( 5 === count( $hot_sites ) ) {
                break 2;
            }
        }
    }

    $bulletins = array();
    $bulletin_posts = get_posts(
        array(
            'post_type'      => 'bulletin',
            'post_status'    => 'publish',
            'posts_per_page' => 2,
        )
    );
    foreach ( $bulletin_posts as $bulletin ) {
        $bulletins[] = array(
            'id'    => (int) $bulletin->ID,
            'title' => get_the_title( $bulletin ),
            'url'   => get_permalink( $bulletin ),
            'date'  => get_the_time( 'm/d', $bulletin ),
        );
    }

    $user = array(
        'loggedIn'        => is_user_logged_in(),
        'loginUrl'        => wp_login_url( home_url() ),
        'registrationUrl' => get_option( 'users_can_register' ) ? wp_registration_url() : '',
    );
    if ( $user['loggedIn'] ) {
        $current_user = wp_get_current_user();
        $user = array_merge(
            $user,
            array(
                'name'       => $current_user->display_name,
                'email'      => $current_user->user_email,
                'avatar'     => get_avatar_url( $current_user->ID, array( 'size' => 64 ) ),
                'profileUrl' => admin_url( 'profile.php' ),
                'adminUrl'   => current_user_can( 'read' ) ? admin_url() : '',
                'logoutUrl'  => wp_logout_url( home_url() ),
            )
        );
    }

    $icp = io_get_option( 'icp', '' );
    $police = io_get_option( 'police_icp', '' );
    $police_url = '';
    if ( $police && preg_match( '/\d+/', $police, $matches ) ) {
        $police_url = 'http://www.beian.gov.cn/portal/registerSystemInfo?recordcode=' . $matches[0];
    }

    $data = array(
        'page' => is_singular( 'sites' ) ? 'site-detail' : 'home',
        'site' => array(
            'name'          => get_bloginfo( 'name' ),
            'tagline'       => __( 'AI 工具导航', 'i_theme' ),
            'description'   => get_bloginfo( 'description' ),
            'homeUrl'       => home_url( '/' ),
            'logoMark'      => io_get_option( 'logo_small', get_theme_file_uri( '/images/logo-mark.svg' ) ),
            'githubUrl'     => 'https://github.com/zhangchunsheng/NavHub',
            'contributeUrl' => navhub_vue_contribute_url(),
        ),
        'user' => $user,
        'themeMode' => 'black' === io_get_option( 'theme_mode' ) ? 'dark' : 'light',
        'options' => array(
            'detailsPage' => (bool) io_get_option( 'details_page' ),
            'lazyload'    => (bool) io_get_option( 'lazyload' ),
        ),
        'engines' => array(
            array( 'id' => 'local', 'name' => __( '站内', 'i_theme' ), 'url' => '', 'placeholder' => __( '搜索工具名称或功能', 'i_theme' ) ),
            array( 'id' => 'baidu', 'name' => __( '百度', 'i_theme' ), 'url' => 'https://www.baidu.com/s?wd=', 'placeholder' => __( '百度一下', 'i_theme' ) ),
            array( 'id' => 'google', 'name' => 'Google', 'url' => 'https://www.google.com/search?q=', 'placeholder' => __( '使用 Google 搜索', 'i_theme' ) ),
            array( 'id' => 'bing', 'name' => 'Bing', 'url' => 'https://cn.bing.com/search?q=', 'placeholder' => __( '使用 Bing 搜索', 'i_theme' ) ),
            array( 'id' => 'perplexity', 'name' => __( 'AI 搜索', 'i_theme' ), 'url' => 'https://www.perplexity.ai/search?q=', 'placeholder' => __( '使用 AI 搜索', 'i_theme' ) ),
        ),
        'categories' => $categories,
        'hotSites' => $hot_sites,
        'bulletins' => io_get_option( 'bulletin', true ) ? $bulletins : array(),
        'footer' => array(
            'year'      => (int) date( 'Y' ),
            'icp'       => $icp,
            'icpUrl'    => $icp ? 'https://beian.miit.gov.cn/' : '',
            'police'    => $police,
            'policeUrl' => $police_url,
        ),
    );

    if ( is_singular( 'sites' ) ) {
        $data['detail'] = navhub_vue_site_detail( get_queried_object() );
    }

    return $data;
}
