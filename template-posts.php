<?php
/*
Template Name: 文章列表
*/

get_header();

include( 'templates/header-nav.php' );

// 获取文章列表

$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
$args = array(
    'ignore_sticky_posts' => 1,
    'paged' => $paged,
);

if(isset($_GET['cat']))
    $args['cat'] = $_GET['cat'];
$args = apply_filters('io_blog_post_query_var_filters', $args);
query_posts( $args );


?>
<div class="main-content">
<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 lg:px-10">
		<section class="nh-panel overflow-hidden">
			<div class="divide-y divide-slate-200 dark:divide-slate-800">
			<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post();?>
				<article class="px-5 py-6 sm:px-8 sm:py-7">
					<h2 class="text-xl font-semibold leading-8 text-slate-900 dark:text-white">
						<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" class="line-clamp-2 transition-colors hover:text-nav-600 dark:hover:text-nav-100"><?php the_title(); ?></a>
					</h2>
					<div class="mt-3 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
						<?php
						$category = get_the_category();
						if($category[0]){   ?>
						<span>
							<a class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-600 hover:bg-nav-50 hover:text-nav-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-nav-900/60 dark:hover:text-nav-100" href="<?php echo get_category_link($category[0]->term_id ) ?>"><?php echo $category[0]->cat_name ?></a>
						</span>
						<?php } ?>
						<time class="shrink-0"><?php echo get_the_time('Y-m-d G:i') ?></time>
					</div>
					<div class="mt-4 line-clamp-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
						<?php echo io_get_excerpt(150) ?>
					</div>
				</article>
			<?php endwhile; endif;?>
			</div>
			<div class="posts-nav flex flex-wrap items-center gap-2 border-t border-slate-200 px-5 py-5 dark:border-slate-800 sm:px-8 [&_.page-numbers]:inline-flex [&_.page-numbers]:min-h-10 [&_.page-numbers]:min-w-10 [&_.page-numbers]:items-center [&_.page-numbers]:justify-center [&_.page-numbers]:rounded-lg [&_.page-numbers]:px-3 [&_.page-numbers]:py-2 [&_.page-numbers]:text-sm [&_.page-numbers]:font-medium [&_a.page-numbers]:text-slate-600 [&_a.page-numbers]:hover:bg-nav-50 [&_a.page-numbers]:hover:text-nav-700 [&_.page-numbers.current]:bg-nav-600 [&_.page-numbers.current]:text-white dark:[&_a.page-numbers]:text-slate-300 dark:[&_a.page-numbers]:hover:bg-slate-800 dark:[&_a.page-numbers]:hover:text-nav-100">
			<?php echo paginate_links(array(
			    'prev_next'          => 0,
			    'before_page_number' => '',
			    'mid_size'           => 2,
			));?>
			</div>
		</section>
	</main>

<?php get_footer(); ?>
