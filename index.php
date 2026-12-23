<?php 
/*
 * @Author: Peter
 * @Author URI: https://www.luomor.com/
 * @Date: 2026-06-04 17:15:18
 * @LastEditors: Peter
 * @LastEditTime: 2026-06-04 22:18:04
 * @FilePath: /NavHub/index.php
 * @Description: 
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( function_exists( 'navhub_vue_app_enabled' ) && navhub_vue_app_enabled() ) {
	get_header();
	?>
	<div id="app" class="navhub-app"></div>
	<noscript>
		<main style="max-width:720px;margin:80px auto;padding:24px;font-family:sans-serif;text-align:center">
			<h1><?php bloginfo( 'name' ); ?></h1>
			<p><?php bloginfo( 'description' ); ?></p>
			<p>请启用 JavaScript，以使用工具搜索、分类导航和账号菜单。</p>
		</main>
	</noscript>
	<?php
	get_footer();
	return;
}

get_header();

include( 'templates/header-nav.php' );
?>
<div class="main-content">

<?php include( 'templates/header-banner.php' ); ?>
 
<section class="home-hero" aria-labelledby="home-title">
    <div class="hero-copy">
        <h1 id="home-title"><?php bloginfo('name'); ?></h1>
        <?php if (get_bloginfo('description')) : ?>
            <p><?php bloginfo('description'); ?></p>
        <?php endif; ?>
    </div>
    <div class="hero-search">
        <?php if (io_get_option('is_search')) : ?>
            <?php include('search-tool.php'); ?>
        <?php else : ?>
            <div class="no-search"></div>
        <?php endif; ?>
    </div>
</section>

<?php get_template_part( 'templates/bulletin' ); ?>

<div class="sites-list" style="margin-bottom: 8.5rem;">
<?php if(!wp_is_mobile() && io_get_option('ad_home_s')) echo '<div class="row"><div class="ad ad-home col-md-6">' . navhub_decode_stored_code( stripslashes( io_get_option('ad_home') ) ) . '</div><div class="ad ad-home col-md-6 visible-md-block visible-lg-block">' . navhub_decode_stored_code( stripslashes( io_get_option('ad_home') ) ) . '</div></div>'; ?>

<?php
foreach($categories as $category) {
  $__visible = io_is_visible(get_term_meta($category->term_id, '_view_user', true));
  if ($__visible === 0) {
      continue;
  }
  if($category->category_parent == 0){
    $children = get_categories(array(
      'taxonomy'   => 'favorites',
      'meta_key'   => '_term_order',
      'orderby'    => 'meta_value_num',
      'order'      => 'desc',
      'child_of'   => $category->term_id,
      'hide_empty' => 0
      )
    );
    if(empty($children)){ 
      fav_con($category, $__visible);
    }else{
      foreach($children as $mid) {
        $__visible = io_is_visible(get_term_meta($mid->term_id, '_view_user', true));
        if ($__visible === 0) {
            continue;
        }
        fav_con($mid, $__visible);
      }
    }
  }
} 
get_template_part( 'templates/friendlink' ); 
?>
</div>
<?php
get_footer();
