<?php
/*
 * @Author: Peter
 * @Author URI: https://www.luomor.com/
 * @Date: 2026-06-04 17:15:18
 * @LastEditors: Peter
 * @LastEditTime: 2026-06-04 20:40:43
 * @FilePath: /NavHub/single.php
 * @Description:
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 lg:px-10">
		<article class="nh-panel px-5 py-6 sm:px-8 sm:py-8">
			<h1 class="text-2xl font-semibold leading-snug tracking-tight text-slate-900 dark:text-white sm:text-3xl"><?php echo get_the_title() ?></h1>
			<div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
				<?php
				$category = get_the_category();
				if($category[0]){   ?>
				<span>
					<a class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-600 hover:bg-nav-50 hover:text-nav-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-nav-900/60 dark:hover:text-nav-100" href="<?php echo get_category_link($category[0]->term_id ) ?>"><?php echo $category[0]->cat_name ?></a>
				</span>
				<?php } ?>
				<time class="shrink-0"><?php echo get_the_time('Y-m-d G:i') ?></time>
			</div>
			<div class="nh-prose mt-6 max-w-none break-words border-t border-slate-200 pt-6 dark:border-slate-800">
				<?php while( have_posts() ): the_post(); ?>
					<?php the_content();?>
					<?php edit_post_link(__('编辑','i_theme'), '<span class="mt-6 inline-block font-medium">', '</span>' ); ?>
				<?php endwhile; ?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		?>
	</main>
<?php get_footer(); ?>
