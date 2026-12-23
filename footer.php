<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$_icp = '';
if ( io_get_option( 'icp' ) ) {
	$_icp .= '<a class="hover:text-nav-600" href="https://beian.miit.gov.cn/" target="_blank" rel="noopener">' . esc_html( io_get_option( 'icp' ) ) . '</a>';
}
if ( $police_icp = io_get_option( 'police_icp' ) ) {
	if ( preg_match( '/\d+/', $police_icp, $arr ) ) {
		$_icp .= ' <a class="hover:text-nav-600" href="http://www.beian.gov.cn/portal/registerSystemInfo?recordcode=' . esc_attr( $arr[0] ) . '" target="_blank" rel="noopener">' . esc_html( $police_icp ) . '</a>';
	}
}
?>
			<footer class="main-footer border-t border-slate-200 px-4 py-7 text-xs leading-6 text-slate-500 dark:border-slate-800 dark:text-slate-400 sm:px-6 lg:px-10">
				<div class="mx-auto flex max-w-[1440px] flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
					<span>Copyright © <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?></span>
					<?php if ( $_icp ) : ?><span><?php echo $_icp; ?></span><?php endif; ?>
					<span>Design by <a class="font-semibold hover:text-nav-600" href="https://github.com/luomor-web/luomor-nav" target="_blank" rel="noopener">NavHub</a> · Modify by <a class="font-semibold hover:text-nav-600" href="https://github.com/zhangchunsheng/NavHub" target="_blank" rel="noopener">Peter</a></span>
				</div>
			</footer>
			<a href="#" rel="go-top" class="fixed bottom-6 right-6 z-30 inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-nav-600 shadow-lg hover:bg-nav-600 hover:text-white dark:border-slate-700 dark:bg-slate-800 dark:text-nav-100" aria-label="<?php esc_attr_e( '返回顶部', 'i_theme' ); ?>"><i class="fa fa-angle-up text-xl" aria-hidden="true"></i></a>
		</div>
	</div>
<?php wp_footer(); ?>
<?php echo io_get_option( 'code_2_footer' ); ?>
</body>
</html>
