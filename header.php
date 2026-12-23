<?php
/*
 * @Author: Peter
 * @Author URI: https://www.luomor.com/
 * @Date: 2026-02-21 21:26:02
 * @LastEditors: Peter
 * @LastEditTime: 2026-06-04 19:49:22
 * @FilePath: /NavHub/header.php
 * @Description: 
 */ 
if ( ! defined( 'ABSPATH' ) ) { exit; } 
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if ( is_home() || is_front_page() ) : ?>
<title><?php bloginfo('name'); ?> | <?php bloginfo( 'description');?></title>
<?php else : ?>
<title><?php wp_title( '|', true, 'right' ); bloginfo('name'); ?></title>
<?php endif; ?>
<meta name="theme-color" content="<?php echo io_get_option('theme_mode') === 'black' ? '#0c1422' : '#152137'; ?>" />
<meta name="keywords" content="<?php echo io_get_option('seo_home_keywords') ?>">
<meta name="description" content="<?php echo io_get_option('seo_home_desc') ?>">
<meta property="og:type" content="article">
<meta property="og:url" content="<?php echo home_url() ?>">
<meta property="og:title" content="<?php echo io_get_option('seo_home_desc') ?>">
<meta property="og:description" content="<?php echo io_get_option('seo_home_keywords') ?>">
<meta property="og:image" content="<?php echo get_theme_file_uri('/screenshot.png') ?>">
<meta property="og:site_name" content="<?php echo io_get_option('seo_home_desc') ?>">
<link rel="shortcut icon" href="<?php echo io_get_option('favicon') ?>">
<link rel="apple-touch-icon" href="<?php echo io_get_option('apple_icon') ?>">
<?php wp_head(); ?>
</head> 
<?php
$navhub_body_class = 'page-body ' . io_get_option( 'theme_mode' );
if ( function_exists( 'navhub_vue_home_enabled' ) && navhub_vue_home_enabled() ) {
	$navhub_body_class .= ' navhub-vue-page';
}
?>
 <body <?php body_class( $navhub_body_class ); ?>>
    <div class="page-container">
      