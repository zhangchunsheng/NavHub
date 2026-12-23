<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 lg:px-10">
		<section class="nh-panel px-6 py-16 text-center sm:px-10 sm:py-20">
			<h1 class="text-7xl font-bold tracking-tight text-nav-600 dark:text-nav-100 sm:text-8xl">404</h1>
			<p class="mt-5 text-base leading-8 text-slate-600 dark:text-slate-300"><?php _e('抱歉，没有你要找的内容...','i_theme') ?></p>
			<a class="nh-button mt-8 min-w-40" href="<?php bloginfo('url'); ?>"><?php _e('返回首页','i_theme') ?></a>
		</section>
	</main>
<?php get_footer(); ?>
