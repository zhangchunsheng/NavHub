<?php
/* Single site detail. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$__visible = io_is_visible( get_post_meta( get_the_ID(), '_visible', true ) );
if ( $__visible === 0 ) {
	wp_safe_redirect( home_url() );
	exit;
}

get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
	<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-10">
		<article class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
			<?php if ( $__visible == 2 ) : ?>
				<div class="text-center text-slate-500 dark:text-slate-400"><?php _e( '此内容需登陆后查看', 'i_theme' ); ?></div>
			<?php else : ?>
				<?php while ( have_posts() ) : the_post();
					$site_id       = get_the_ID();
					$m_link_url    = get_post_meta( $site_id, '_sites_link', true );
					$m_thumbnail   = get_post_meta( $site_id, '_thumbnail', true );
					$default_ico   = get_theme_file_uri( '/images/favicon.png' );
					$imgurl        = $m_thumbnail ?: ( $m_link_url ? io_get_option( 'ico_url' ) . format_url( $m_link_url ) . io_get_option( 'ico_png' ) : $default_ico );
					$description   = get_post_meta( $site_id, '_sites_sescribe', true );
					$qrurl         = '//api.qrserver.com/v1/create-qr-code/?size=150x150&margin=10&data=' . rawurlencode( $m_link_url ?: get_permalink( $site_id ) );
					$qrname        = __( '手机查看', 'i_theme' );
					if ( get_post_meta( $site_id, '_wechat_qr', true ) ) {
						$qrurl  = get_post_meta( $site_id, '_wechat_qr', true );
						$qrname = __( '公众号', 'i_theme' );
					}
				?>
				<div class="grid gap-7 md:grid-cols-[140px_1fr] md:items-center">
					<div class="flex h-36 w-36 items-center justify-center rounded-3xl bg-slate-100 dark:bg-slate-800">
						<img class="h-24 w-24 rounded-2xl object-cover" src="<?php echo esc_url( $imgurl ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" onerror="this.onerror=null;this.src='<?php echo esc_js( $default_ico ); ?>'">
					</div>
					<div class="min-w-0">
						<div class="mb-3 flex flex-wrap gap-2">
							<?php $terms = get_the_terms( $site_id, 'favorites' ); ?>
							<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : foreach ( $terms as $term ) : ?>
								<a class="rounded-lg bg-nav-50 px-3 py-1 text-xs font-medium text-nav-600 dark:bg-nav-900/60 dark:text-nav-100" href="<?php echo esc_url( get_term_link( $term, 'favorites' ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
							<?php endforeach; endif; ?>
						</div>
						<h1 class="text-3xl font-bold text-slate-900 dark:text-white"><?php the_title(); ?></h1>
						<?php if ( $description ) : ?><p class="mt-3 leading-7 text-slate-500 dark:text-slate-400"><?php echo esc_html( $description ); ?></p><?php endif; ?>
						<div class="mt-5 flex flex-wrap gap-3">
							<?php if ( $m_link_url ) : ?>
								<a href="<?php echo io_get_option( 'is_go' ) ? esc_url( home_url() . '/go/?url=' . base64_encode( $m_link_url ) ) : esc_url( $m_link_url ); ?>" target="_blank" rel="noopener" class="nh-button"><?php _e( '链接直达', 'i_theme' ); ?><i class="fa fa-external-link" aria-hidden="true"></i></a>
							<?php endif; ?>
							<span class="group relative">
								<button type="button" class="nh-button-secondary"><i class="fa fa-qrcode" aria-hidden="true"></i><?php echo esc_html( $qrname ); ?></button>
								<span class="pointer-events-none absolute left-0 top-full z-20 mt-3 hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl group-hover:block group-focus-within:block dark:border-slate-700 dark:bg-slate-800"><img src="<?php echo esc_url( $qrurl ); ?>" class="h-36 w-36 rounded-lg" alt="<?php echo esc_attr( $qrname ); ?>"></span>
							</span>
						</div>
					</div>
				</div>
				<div class="nh-prose mt-8 border-t border-slate-200 pt-7 dark:border-slate-800">
					<?php if ( get_the_content() ) : the_content(); else : echo esc_html( $description ); endif; ?>
				</div>
				<?php edit_post_link( __( '编辑', 'i_theme' ), '<span class="mt-5 inline-block text-sm">', '</span>' ); ?>
				<?php endwhile; ?>
			<?php endif; ?>
		</article>

		<?php if ( io_get_option( 'ad_right_s' ) ) : ?><aside class="mt-6 overflow-hidden rounded-2xl"><?php echo stripslashes( io_get_option( 'ad_right' ) ); ?></aside><?php endif; ?>

		<section class="mt-12" aria-labelledby="related-title">
			<h2 id="related-title" class="mb-5 text-xl font-semibold text-slate-800 dark:text-slate-100"><?php _e( '相关导航', 'i_theme' ); ?></h2>
			<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
			<?php
			$related_items = null;
			if ( isset( $site_id ) ) {
				$custom_taxterms = wp_get_object_terms( $site_id, 'favorites', array( 'fields' => 'ids' ) );
				$related_items = new WP_Query( array(
					'post_type'      => 'sites',
					'post_status'    => 'publish',
					'posts_per_page' => 6,
					'orderby'        => 'rand',
					'tax_query'      => array( array( 'taxonomy' => 'favorites', 'field' => 'id', 'terms' => $custom_taxterms ) ),
					'post__not_in'   => array( $site_id ),
				) );
				if ( $related_items->have_posts() ) :
					while ( $related_items->have_posts() ) : $related_items->the_post();
						$link_url    = get_post_meta( $post->ID, '_sites_link', true );
						$default_ico = get_theme_file_uri( '/images/favicon.png' );
						if ( io_is_visible( get_post_meta( $post->ID, '_visible', true ) ) ) {
							include( 'templates/site-card.php' );
						}
					endwhile;
				else : ?>
					<p class="text-slate-500 dark:text-slate-400"><?php _e( '没有相关内容!', 'i_theme' ); ?></p>
				<?php endif;
				wp_reset_postdata();
			}
			?>
			</div>
		</section>
		<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
		<?php if ( io_get_option( 'ad_footer_s' ) ) : ?><aside class="mt-8 overflow-hidden rounded-2xl"><?php echo stripslashes( io_get_option( 'ad_footer' ) ); ?></aside><?php endif; ?>
	</main>
<?php get_footer(); ?>
