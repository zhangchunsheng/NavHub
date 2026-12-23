<?php
/*
 * Category site queries and shared card grid.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function io_card_grid_classes() {
	$columns = io_get_option( 'columns' );
	$map = array(
		'col-sm-6'                          => 'sm:grid-cols-2',
		'col-sm-4'                          => 'sm:grid-cols-2 xl:grid-cols-3',
		'col-sm-4 col-md-3'                 => 'sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4',
		'col-sm-4 col-md-3 col-lg-2'        => 'sm:grid-cols-2 lg:grid-cols-4 2xl:grid-cols-6',
	);
	return isset( $map[ $columns ] ) ? $map[ $columns ] : $map['col-sm-4 col-md-3'];
}

function fav_con( $mid, $visible ) {
	$site_n         = io_get_option( 'site_n' );
	$category_count = $mid->category_count;
	$count          = $site_n;
	if ( $site_n == 0 ) {
		$count = min( get_option( 'posts_per_page' ), $category_count );
	}
	?>
	<section class="mb-10" aria-labelledby="term-title-<?php echo esc_attr( $mid->term_id ); ?>">
		<div class="mb-4 flex items-center justify-between gap-4">
			<h2 id="term-title-<?php echo esc_attr( $mid->term_id ); ?>" class="flex items-center gap-3 text-xl font-semibold text-slate-800 dark:text-slate-100">
				<span id="term-<?php echo esc_attr( $mid->term_id ); ?>" class="inline-flex h-9 w-9 scroll-mt-24 items-center justify-center rounded-xl bg-nav-50 text-nav-600 dark:bg-nav-900/60 dark:text-nav-100"><i class="fa fa-bookmark" aria-hidden="true"></i></span>
				<?php echo esc_html( $mid->name ); ?>
			</h2>
			<?php if ( $visible != 2 && $site_n >= 0 && $count < $category_count ) : ?>
				<a class="rounded-lg px-3 py-2 text-sm font-medium text-nav-600 hover:bg-nav-50 dark:text-nav-100 dark:hover:bg-nav-900/50" href="<?php echo esc_url( get_term_link( $mid, 'favorites' ) ); ?>"><?php _e( '查看全部', 'i_theme' ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $visible == 2 ) : ?>
			<div class="rounded-2xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400"><?php _e( '此分类需登陆后查看', 'i_theme' ); ?></div>
			</section>
			<?php return; ?>
		<?php endif; ?>

		<div class="grid grid-cols-1 gap-4 <?php echo esc_attr( io_card_grid_classes() ); ?>">
		<?php
		global $post;
		$args = array(
			'post_type'           => 'sites',
			'ignore_sticky_posts' => 1,
			'posts_per_page'      => $site_n,
			'meta_key'            => '_sites_order',
			'orderby'             => array( 'meta_value_num' => 'DESC', 'ID' => 'DESC' ),
			'tax_query'           => array(
				array(
					'taxonomy' => 'favorites',
					'field'    => 'id',
					'terms'    => $mid->term_id,
				),
			),
		);
		$myposts = new WP_Query( $args );
		if ( ! $myposts->have_posts() ) : ?>
			<div class="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400"><?php _e( '没有内容', 'i_theme' ); ?></div>
		<?php else :
			while ( $myposts->have_posts() ) :
				$myposts->the_post();
				$link_url    = get_post_meta( $post->ID, '_sites_link', true );
				$default_ico = get_theme_file_uri( '/images/favicon.png' );
				if ( io_is_visible( get_post_meta( $post->ID, '_visible', true ) ) ) {
					include( get_theme_file_path() . '/templates/site-card.php' );
				}
			endwhile;
		endif;
		wp_reset_postdata();
		?>
		</div>
	</section>
<?php }
