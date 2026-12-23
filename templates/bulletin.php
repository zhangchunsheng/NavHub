<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( io_get_option( 'bulletin' ) ) : ?>
<section id="bulletin_box" class="mb-8 flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900" aria-label="<?php esc_attr_e( '站点公告', 'i_theme' ); ?>">
	<i class="fa fa-volume-up shrink-0 text-nav-600 dark:text-nav-100" aria-hidden="true"></i>
	<div class="bulletin h-7 min-w-0 flex-1 overflow-hidden">
		<ul class="bulletin-ul m-0 list-none p-0">
			<?php
			$args = array(
				'post_type'      => 'bulletin',
				'posts_per_page' => io_get_option( 'bulletin_n' ),
			);
			query_posts( $args );
			while ( have_posts() ) : the_post();
				the_title( sprintf( '<li class="scrolltext-title h-7 truncate text-sm leading-7"><a class="text-slate-500 hover:text-nav-600 dark:text-slate-400" href="%s" rel="bulletin">', esc_url( get_permalink() ) ), '</a> <span class="ml-1 text-slate-400">(' . get_the_time( 'm/d' ) . ')</span></li>' );
			endwhile;
			wp_reset_query();
			?>
		</ul>
	</div>
	<button type="button" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white" data-dismiss-bulletin aria-label="<?php esc_attr_e( '关闭公告', 'i_theme' ); ?>"><i class="fa fa-times" aria-hidden="true"></i></button>
</section>
<script>
jQuery(function ($) {
	var $list = $('.bulletin-ul');
	var $items = $list.children();
	if ($items.length < 2) return;
	setInterval(function () {
		var height = $items.first().outerHeight();
		$list.animate({ marginTop: -height }, 350, function () {
			$list.css({ marginTop: 0 }).children().first().appendTo($list);
			$items = $list.children();
		});
	}, 4000);
});
</script>
<?php endif; ?>
