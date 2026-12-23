<?php
/*
 * Home page.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
	<?php include( 'templates/header-banner.php' ); ?>

	<main id="main-content" class="mx-auto w-full max-w-[1440px] px-4 pb-20 sm:px-6 lg:px-10">
		<section class="grid items-center gap-8 py-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-14 lg:py-16" aria-labelledby="home-title">
			<div class="border-l-4 border-nav-600 pl-5 sm:pl-6">
				<h1 id="home-title" class="text-3xl font-bold leading-tight tracking-tight text-slate-900 dark:text-white sm:text-4xl"><?php bloginfo( 'name' ); ?></h1>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="mt-3 max-w-xl text-sm leading-7 text-slate-500 dark:text-slate-400 sm:text-base"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>
			<div class="min-w-0">
				<?php if ( io_get_option( 'is_search' ) ) : ?>
					<?php include( 'search-tool.php' ); ?>
				<?php endif; ?>
			</div>
		</section>

		<?php get_template_part( 'templates/bulletin' ); ?>

		<div class="sites-list">
			<?php if ( ! wp_is_mobile() && io_get_option( 'ad_home_s' ) ) : ?>
				<div class="mb-10 grid gap-4 lg:grid-cols-2">
					<div class="overflow-hidden rounded-2xl"><?php echo stripslashes( io_get_option( 'ad_home' ) ); ?></div>
					<div class="hidden overflow-hidden rounded-2xl lg:block"><?php echo stripslashes( io_get_option( 'ad_home' ) ); ?></div>
				</div>
			<?php endif; ?>

			<?php
			foreach ( $categories as $category ) {
				$__visible = io_is_visible( get_term_meta( $category->term_id, '_view_user', true ) );
				if ( $__visible === 0 ) {
					continue;
				}
				if ( $category->category_parent == 0 ) {
					$children = get_categories( array(
						'taxonomy'   => 'favorites',
						'meta_key'   => '_term_order',
						'orderby'    => 'meta_value_num',
						'order'      => 'desc',
						'child_of'   => $category->term_id,
						'hide_empty' => 0,
					) );
					if ( empty( $children ) ) {
						fav_con( $category, $__visible );
					} else {
						foreach ( $children as $mid ) {
							$__visible = io_is_visible( get_term_meta( $mid->term_id, '_view_user', true ) );
							if ( $__visible === 0 ) {
								continue;
							}
							fav_con( $mid, $__visible );
						}
					}
				}
			}
			get_template_part( 'templates/friendlink' );
			?>
		</div>
	</main>
<?php get_footer(); ?>
