<?php
/* Favorites taxonomy archive. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$__visible = io_is_visible( get_term_meta( get_queried_object_id(), '_view_user', true ) );
if ( $__visible === 0 ) {
	wp_safe_redirect( home_url() );
	exit;
}

get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
	<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-[1440px] px-4 py-8 sm:px-6 lg:px-10">
		<?php if ( io_get_option( 'is_search' ) ) : ?>
			<div class="mx-auto mb-10 max-w-3xl"><?php include( 'search-tool.php' ); ?></div>
		<?php endif; ?>
		<header class="mb-6">
			<h1 class="text-2xl font-bold text-slate-900 dark:text-white"><?php single_cat_title(); ?></h1>
			<?php if ( term_description() ) : ?><div class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400"><?php echo term_description(); ?></div><?php endif; ?>
		</header>

		<?php if ( $__visible == 2 ) : ?>
			<div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400"><?php _e( '此分类需登陆后查看', 'i_theme' ); ?></div>
		<?php else : ?>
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
				<p class="text-slate-500 dark:text-slate-400"><?php _e( '没有内容', 'i_theme' ); ?></p>
			<?php endif; ?>
			</div>
			<nav class="posts-nav" aria-label="<?php esc_attr_e( '分页', 'i_theme' ); ?>">
				<?php echo paginate_links( array( 'prev_next' => false, 'mid_size' => 2 ) ); ?>
			</nav>
		<?php endif; ?>
	</main>
<?php get_footer(); ?>
