<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( io_get_option( 'links' ) ) : ?>
<section class="mt-12" aria-labelledby="friendlink-title">
	<h2 id="friendlink-title" class="mb-4 flex items-center gap-3 text-xl font-semibold text-slate-800 dark:text-slate-100">
		<span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-nav-50 text-nav-600 dark:bg-nav-900/60 dark:text-nav-100"><i class="fa fa-link" aria-hidden="true"></i></span>
		<?php _e( '友情链接', 'i_theme' ); ?>
	</h2>
	<div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
		<ul class="friendlink m-0 flex list-none flex-wrap gap-x-6 gap-y-3 p-0 text-sm">
			<?php wp_list_bookmarks( 'title_li=&before=&after=&categorize=0&show_images=0&orderby=rating&order=DESC&category=' . get_option( 'link_f_cat' ) ); ?>
		</ul>
	</div>
</section>
<?php endif; ?>
