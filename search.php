<?php
/* Search results. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
	<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-10">
		<form name="formsearch" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="mb-8 flex gap-3" role="search">
			<label for="search-results-input" class="sr-only"><?php _e( '输入关键字搜索', 'i_theme' ); ?></label>
			<input id="search-results-input" type="search" name="s" class="nh-input h-12" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( '输入关键字搜索', 'i_theme' ); ?>">
			<button type="submit" class="nh-button shrink-0"><i class="fa fa-search" aria-hidden="true"></i><span class="hidden sm:inline"><?php _e( '搜索', 'i_theme' ); ?></span></button>
		</form>

		<h1 class="mb-6 text-2xl font-bold text-slate-900 dark:text-white">“<?php echo esc_html( get_search_query() ); ?>” <span class="font-normal text-slate-500 dark:text-slate-400"><?php _e( '的搜索结果', 'i_theme' ); ?></span></h1>
		<div class="grid grid-cols-1 gap-4 <?php echo esc_attr( io_card_grid_classes() ); ?>">
		<?php if ( have_posts() ) :
			while ( have_posts() ) : the_post();
				$link_url    = get_post_meta( $post->ID, '_sites_link', true );
				$default_ico = get_theme_file_uri( '/images/favicon.png' );
				if ( io_is_visible( get_post_meta( $post->ID, '_visible', true ) ) ) {
					include( 'templates/site-card.php' );
				}
			endwhile;
		else : ?>
			<div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-slate-500 dark:border-slate-700 dark:text-slate-400"><?php _e( '没有内容', 'i_theme' ); ?></div>
		<?php endif; ?>
		</div>
		<nav class="posts-nav" aria-label="<?php esc_attr_e( '分页', 'i_theme' ); ?>"><?php echo paginate_links( array( 'prev_next' => false, 'mid_size' => 2 ) ); ?></nav>
		<div class="mt-8 text-center"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nh-button-secondary"><?php _e( '返回主页', 'i_theme' ); ?></a></div>
	</main>
<?php get_footer(); ?>
