<?php
/*
 * Sidebar navigation shared by all front-end templates.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$categories = get_categories( array(
	'taxonomy'   => 'favorites',
	'parent'     => 0,
	'meta_key'   => '_term_order',
	'orderby'    => 'meta_value_num',
	'order'      => 'desc',
	'hide_empty' => 0,
) );
$category_url_base = ( is_home() || is_front_page() ) ? '' : trailingslashit( home_url() );
?>
<aside id="navhub-sidebar" class="sidebar-menu fixed inset-y-0 left-0 z-50 border-r border-white/10 bg-nav-950 text-slate-300 transition-transform duration-200 lg:translate-x-0" aria-label="<?php esc_attr_e( '站点导航', 'i_theme' ); ?>">
	<div class="flex h-full flex-col">
		<header class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-5">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-full flex min-w-0 items-center">
				<img class="h-12 w-auto max-w-full object-contain" src="<?php echo esc_url( io_get_option( 'logo_normal' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-mark hidden">
				<img class="h-10 w-10 object-contain" src="<?php echo esc_url( io_get_option( 'logo_small' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			</a>
			<button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-400 hover:bg-white/10 hover:text-white lg:hidden" data-toggle="mobile-menu" aria-label="<?php esc_attr_e( '关闭导航', 'i_theme' ); ?>">
				<i class="fa fa-times" aria-hidden="true"></i>
			</button>
		</header>

		<nav class="flex-1 overflow-y-auto px-3 py-5">
			<ul id="main-menu" class="main-menu space-y-1">
			<?php foreach ( $categories as $category ) :
				$_visible = io_is_visible( get_term_meta( $category->term_id, '_view_user', true ) );
				if ( $_visible === 0 ) {
					continue;
				}
				$children = get_categories( array(
					'taxonomy'   => 'favorites',
					'meta_key'   => '_term_order',
					'orderby'    => 'meta_value_num',
					'order'      => 'desc',
					'child_of'   => $category->term_id,
					'hide_empty' => 0,
				) );
				$term_icon = get_term_meta( $category->term_id, '_term_ico', true );
			?>
				<?php if ( empty( $children ) ) : ?>
				<li>
					<a href="<?php echo esc_url( $category_url_base . '#term-' . $category->term_id ); ?>" class="sidebar-link smooth flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-400 hover:bg-white/10 hover:text-white">
						<i class="<?php echo esc_attr( $term_icon ); ?> fa-fw w-5 text-center text-slate-500" aria-hidden="true"></i>
						<span class="nav-label"><?php echo esc_html( $category->name ); ?></span>
					</a>
				</li>
				<?php else : ?>
				<li class="has-sub">
					<button type="button" class="sidebar-link flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-slate-400 hover:bg-white/10 hover:text-white" data-submenu-toggle aria-expanded="false">
						<i class="<?php echo esc_attr( $term_icon ); ?> fa-fw w-5 text-center text-slate-500" aria-hidden="true"></i>
						<span class="nav-label flex-1"><?php echo esc_html( $category->name ); ?></span>
						<i class="submenu-chevron fa fa-angle-down text-xs transition-transform" aria-hidden="true"></i>
					</button>
					<ul class="sidebar-submenu ml-7 mt-1 hidden space-y-1 border-l border-white/10 pl-4">
					<?php foreach ( $children as $mid ) :
						$_visible = io_is_visible( get_term_meta( $mid->term_id, '_view_user', true ) );
						if ( $_visible === 0 ) {
							continue;
						}
					?>
						<li><a href="<?php echo esc_url( $category_url_base . '#term-' . $mid->term_id ); ?>" class="smooth block rounded-lg px-3 py-2 text-sm text-slate-500 hover:bg-white/10 hover:text-white"><?php echo esc_html( $mid->name ); ?></a></li>
					<?php endforeach; ?>
					</ul>
				</li>
				<?php endif; ?>
			<?php endforeach; ?>
			</ul>

			<?php if ( has_nav_menu( 'nav_main' ) ) : ?>
			<div class="custom-nav mt-6 border-t border-white/10 pt-4">
				<?php wp_nav_menu( array( 'container' => false, 'items_wrap' => '<ul class="space-y-1">%3$s</ul>', 'theme_location' => 'nav_main' ) ); ?>
			</div>
			<?php endif; ?>
		</nav>
	</div>
</aside>
<button type="button" class="sidebar-backdrop" data-sidebar-close aria-label="<?php esc_attr_e( '关闭导航', 'i_theme' ); ?>"></button>
