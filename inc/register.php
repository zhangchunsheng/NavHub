<?php
/*
 * @Theme Name:NavHub
 * @Theme URI:https://nav.luomor.com/
 * @Author: Peter
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'THEME_URL', get_bloginfo('template_directory') );

function theme_load_scripts() {
	$theme_version = esc_attr( wp_get_theme()->get( 'Version' ) );

	wp_register_style( 'font-awesome', THEME_URL . '/css/font-awesome.min.css', array(), $theme_version, 'all' );
	wp_register_style( 'tailwind', THEME_URL . '/css/tailwind.css', array(), $theme_version, 'all' );
	wp_register_script( 'navigationjs', THEME_URL . '/js/navigation.js', array(), $theme_version, true );
	wp_register_script( 'lazyload', THEME_URL . '/js/lazyload.min.js', array( 'jquery' ), $theme_version, true );

	if ( ! is_admin() ) {
		wp_enqueue_style( 'font-awesome' );
		wp_enqueue_style( 'tailwind' );

		wp_deregister_script( 'jquery' );
		wp_register_script( 'jquery', THEME_URL . '/js/jquery-3.7.1.min.js', array(), $theme_version, false );
		wp_enqueue_script( 'jquery' );
		wp_enqueue_script( 'navigationjs' );

		if ( io_get_option( 'lazyload' ) ) {
			wp_enqueue_script( 'lazyload' );
		}

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	wp_localize_script( 'navigationjs', 'theme', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'addico'  => get_theme_file_uri( '/images/add.png' ),
		'version' => $theme_version,
	) );
}
add_action( 'wp_enqueue_scripts', 'theme_load_scripts' );

/**
 * Load the admin skin after WordPress and Codestar styles.
 */
function navhub_admin_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'navhub-admin', THEME_URL . '/css/admin.css', array(), $theme_version, 'all' );
}
add_action( 'admin_enqueue_scripts', 'navhub_admin_assets', 100 );
