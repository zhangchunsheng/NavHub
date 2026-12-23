<?php
/*
 * Shared site card. Callers provide $post, $link_url and $default_ico.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$tooltip_text = $link_url;
$tooltip_html = '';
$wechat_qr    = get_post_meta( $post->ID, '_wechat_qr', true );

if ( $wechat_qr ) {
	$tooltip_html = '<img src="' . esc_url( $wechat_qr ) . '" class="h-32 w-32 rounded-lg object-cover" alt="">';
} else {
	switch ( io_get_option( 'po_prompt' ) ) {
		case 'null':
			$tooltip_text = '';
			break;
		case 'url':
			if ( $link_url == '' ) {
				$tooltip_text = __( '地址错误！', 'i_theme' );
			}
			break;
		case 'summary':
			$tooltip_text = get_post_meta( $post->ID, '_sites_sescribe', true );
			break;
		case 'qr':
			if ( $link_url == '' ) {
				$tooltip_text = __( '地址错误！', 'i_theme' );
			} else {
				$qr_url       = '//api.qrserver.com/v1/create-qr-code/?size=150x150&margin=10&data=' . rawurlencode( $link_url );
				$tooltip_html = '<img src="' . esc_url( $qr_url ) . '" class="h-32 w-32 rounded-lg" alt="">';
			}
			break;
	}
}

$blank = '_blank';
if ( io_get_option( 'details_page' ) ) {
	$url = get_permalink();
	$blank = '';
} elseif ( $link_url == '' ) {
	$url   = 'javascript:void(0);';
	$blank = '';
} elseif ( io_get_option( 'is_go' ) ) {
	$url = home_url() . '/go/?url=' . base64_encode( $link_url );
} else {
	$url = $link_url;
}

$ico = io_theme_get_thumb();
if ( get_post_type() == 'post' ) {
	$tooltip_text = '';
	$tooltip_html = '';
	$url          = get_permalink();
	$blank        = '';
} else {
	$ico = $ico ?: ( io_get_option( 'ico_url' ) . format_url( $link_url ) . io_get_option( 'ico_png' ) );
}
$description = get_post_meta( $post->ID, '_sites_sescribe', true ) ?: preg_replace( "/(\s|\&nbsp\;|　|\xc2\xa0)/", '', get_the_excerpt( $post->ID ) );
?>
<a href="<?php echo $url === 'javascript:void(0);' ? 'javascript:void(0);' : esc_url( $url ); ?>" <?php echo $blank ? 'target="_blank" rel="noopener"' : ''; ?> class="group relative flex min-h-[104px] items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 text-slate-800 shadow-sm transition-all hover:-translate-y-0.5 hover:border-nav-600 hover:shadow-lg focus-visible:border-nav-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100 dark:hover:border-nav-500">
	<span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800">
		<img class="lazy h-10 w-10 rounded-xl object-cover" src="<?php echo esc_url( io_get_option( 'lazyload' ) ? $default_ico : ( $ico ?: $default_ico ) ); ?>" <?php if ( io_get_option( 'lazyload' ) ) : ?>data-src="<?php echo esc_url( $ico ); ?>"<?php endif; ?> onerror="this.onerror=null;this.src='<?php echo esc_js( $default_ico ); ?>'" width="40" height="40" alt="">
	</span>
	<span class="min-w-0 flex-1">
		<strong class="block truncate text-[15px] font-semibold leading-6"><?php the_title(); ?></strong>
		<span class="mt-1 block truncate text-[13px] leading-5 text-slate-500 dark:text-slate-400"><?php echo esc_html( $description ); ?></span>
	</span>
	<?php if ( $tooltip_html ) : ?>
		<span class="pointer-events-none absolute bottom-full left-1/2 z-50 mb-3 hidden -translate-x-1/2 rounded-xl border border-slate-200 bg-white p-2 shadow-xl group-hover:block group-focus:block dark:border-slate-700 dark:bg-slate-800"><?php echo $tooltip_html; ?></span>
	<?php elseif ( $tooltip_text ) : ?>
		<span class="pointer-events-none absolute bottom-full left-1/2 z-50 mb-3 hidden w-max max-w-[16rem] -translate-x-1/2 rounded-lg bg-slate-900 px-3 py-2 text-center text-xs leading-5 text-white shadow-lg group-hover:block group-focus:block dark:bg-slate-700"><?php echo esc_html( $tooltip_text ); ?></span>
	<?php endif; ?>
</a>
