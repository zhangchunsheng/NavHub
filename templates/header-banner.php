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
		<script>(function(T,h,i,n,k,P,a,g,e){g=function(){P=h.createElement(i);a=h.getElementsByTagName(i)[0];P.src=k;P.charset="utf-8";P.async=1;a.parentNode.insertBefore(P,a)};T["ThinkPageWeatherWidgetObject"]=n;T[n]||(T[n]=function(){(T[n].q=T[n].q||[]).push(arguments)});T[n].l=+new Date();if(T.attachEvent){T.attachEvent("onload",g)}else{T.addEventListener("load",g,false)}}(window,document,"script","tpwidget","//widget.seniverse.com/widget/chameleon.js"))</script>
		<script>tpwidget("init",{"flavor":"slim","location":"WX4FBXXFKE4F","geolocation":"enabled","language":"zh-chs","unit":"c","theme":"chameleon","container":"he-plugin-simple","bubble":"enabled","alarmType":"badge","color":"#65738a","uid":"UD5EFC1165","hash":"2ee497836a31c599f67099ec09b0ef62"});tpwidget("show");</script>
	</div>
	<a href="https://github.com/zhangchunsheng/NavHub" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-500 hover:bg-slate-100 hover:text-nav-600 dark:text-slate-400 dark:hover:bg-slate-800 sm:inline-flex">
		<i class="fa fa-github" aria-hidden="true"></i><span>GitHub</span>
	</a>
</nav>
