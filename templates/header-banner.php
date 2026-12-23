<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<nav class="user-info-navbar sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/90 sm:px-6 lg:px-10" aria-label="<?php esc_attr_e( '工具栏', 'i_theme' ); ?>">
	<div class="flex min-w-0 items-center gap-2">
		<button type="button" class="hidden h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 hover:text-nav-600 dark:text-slate-400 dark:hover:bg-slate-800 lg:inline-flex" data-toggle="sidebar" aria-label="<?php esc_attr_e( '折叠导航', 'i_theme' ); ?>">
			<i class="fa fa-bars" aria-hidden="true"></i>
		</button>
		<button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 hover:text-nav-600 dark:text-slate-400 dark:hover:bg-slate-800 lg:hidden" data-toggle="mobile-menu" aria-label="<?php esc_attr_e( '打开导航', 'i_theme' ); ?>">
			<i class="fa fa-bars" aria-hidden="true"></i>
		</button>
		<div id="he-plugin-simple" class="min-w-0 text-sm text-slate-500 dark:text-slate-400"></div>
	</div>
	<a href="https://github.com/zhangchunsheng/NavHub" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-500 hover:bg-slate-100 hover:text-nav-600 dark:text-slate-400 dark:hover:bg-slate-800 sm:inline-flex">
		<i class="fa fa-github" aria-hidden="true"></i><span>GitHub</span>
	</a>
</nav>
