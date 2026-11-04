<?php
/**
 * Site header: top bar (Sup menu left + WPML languages, Sup menu right), logo, primary menu
 * (desktop), burger + panel (mobile).
 * Layout: woodpro/header_layout filter (inc/config.php), horizontal or vertical.
 * Colours: --header-* tokens (src/scss/3-components/_header.scss, page themes in 0-settings/_themes.scss).
 */

use function HM\Core\icon;

$layout = 'vertical' === apply_filters( 'woodpro/header_layout', 'horizontal' ) ? 'vertical' : 'horizontal';
$container =  'container';

// Top bar: "Sup menu left" (+ WPML languages) and "Sup menu right" (Appearance › Menus).
$top_menu = fn( string $location ): string => has_nav_menu( $location ) ? (string) wp_nav_menu( [
	'theme_location' => $location,
	'container'      => false,
	'menu_class'     => 'site-topbar__list',
	'fallback_cb'    => false,
	'depth'          => 1,
	'echo'           => false,
] ) : '';
// WPML: null when the plugin is inactive.
$languages = (array) apply_filters( 'wpml_active_languages', null, [ 'skip_missing' => 0, 'orderby' => 'custom' ] );
$top_left  = $top_menu( 'top_left' );
$top_right = $top_menu( 'top_right' );
// Per page: "Hide the top bar on this page" (Header box in the editor sidebar, inc/config.php).
$hide_topbar = is_singular() && function_exists( 'get_field' ) && get_field( 'hide_topbar', get_queried_object_id() );

// Minimal header (Contact – entry template, inc/contact-entry.php): back button and logo only.
// Back: the parent page when there is one; otherwise the previous page of this site unless it's one of
// this page's sub-pages, or home (src/js/modules/back.js: the last page visited outside these pages).
$minimal = \Woodpro\minimal_chrome();
$parent  = is_page() ? wp_get_post_parent_id( get_queried_object_id() ) : 0;
$referer = wp_get_referer();
$back    = $referer && wp_parse_url( $referer, PHP_URL_HOST ) === wp_parse_url( home_url(), PHP_URL_HOST )
	&& ! ( is_page() && str_starts_with( $referer, (string) get_permalink( get_queried_object_id() ) ) ) ? $referer : home_url( '/' );
$back    = $parent ? get_permalink( $parent ) : $back;
?>
<header class="site-header site-header--<?php echo esc_attr( $minimal ? 'minimal' : $layout ); ?>">
	<?php if ( ! $hide_topbar && ( $top_left || $top_right || count( $languages ) > 1 ) ) : ?>
		<div class="site-topbar">
			<div class="<?php echo esc_attr( $container ); ?> site-topbar__inner">
				<div class="site-topbar__side site-topbar__side--left">
					<?php
					// Languages: a dropdown with hm-core's markup (src/menus: opening, hover, morph): the
					// current code as trigger, every language by its own name in the panel (the current one marked).
					$current = current( array_filter( $languages, fn( $lang ) => ! empty( $lang['active'] ) ) ) ?: reset( $languages );
					if ( count( $languages ) > 1 ) :
						?>
						<ul class="site-topbar__langs">
							<li class="has-dropdown">
								<span class="dropdown">
									<button type="button" class="dropdown__toggle dropdown__toggle--label" aria-expanded="false" aria-haspopup="true" data-dropdown-toggle>
										<span class="u-sr-accessible"><?php esc_html_e( 'Language:', 'woodpro' ); ?> </span>
										<span class="dropdown__label" lang="<?php echo esc_attr( $current['code'] ); ?>"><?php echo esc_html( strtoupper( $current['code'] ) ); ?></span>
										<?php echo icon( (string) \HM\Core\Config::get( 'dropdown_icon', 'arrow-down' ) ); // phpcs:ignore -- inline SVG. ?>
									</button>
								</span>
								<ul class="sub-menu">
									<?php foreach ( $languages as $lang ) : ?>
										<li><a href="<?php echo esc_url( $lang['url'] ); ?>" hreflang="<?php echo esc_attr( $lang['code'] ); ?>" lang="<?php echo esc_attr( $lang['code'] ); ?>"<?php echo $lang['code'] === $current['code'] ? ' class="is-active" aria-current="true"' : ''; ?>><?php echo esc_html( $lang['native_name'] ?: strtoupper( $lang['code'] ) ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							</li>
						</ul>
					<?php endif; ?>
					<?php if ( $top_left ) : ?>
						<nav aria-label="<?php esc_attr_e( 'Top menu left', 'woodpro' ); ?>"><?php echo $top_left; // phpcs:ignore -- wp_nav_menu() output. ?></nav>
					<?php endif; ?>
				</div>
				<?php if ( $top_right ) : ?>
					<nav class="site-topbar__side site-topbar__side--right" aria-label="<?php esc_attr_e( 'Top menu right', 'woodpro' ); ?>"><?php echo $top_right; // phpcs:ignore -- wp_nav_menu() output. ?></nav>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
	<div class="<?php echo esc_attr( $container ); ?>">
		<div class="site-header__inner">
			<?php if ( $minimal ) : ?>
				<a class="site-header__back" href="<?php echo esc_url( $back ); ?>"<?php echo $parent ? '' : ' data-back'; ?>>
					<span class="u-sr-accessible"><?php esc_html_e( 'Back', 'woodpro' ); ?></span>
					<?php echo icon( 'chevron-left' ); // phpcs:ignore -- inline SVG. ?>
				</a>
			<?php endif; ?>
			<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Home', 'woodpro' ); ?>">
				<?php if ( is_readable( get_theme_file_path( 'assets/images/logo.svg' ) ) ) : ?>
					<?php echo file_get_contents( get_theme_file_path( 'assets/images/logo.svg' ) ); // phpcs:ignore -- theme file. ?>
				<?php else : ?>
					<span class="site-header__name"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>

			<?php if ( ! $minimal ) : ?>
			<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'woodpro' ); ?>" data-back-label="<?php esc_attr_e( 'Back', 'woodpro' ); ?>">
				<?php
				wp_nav_menu( [
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'fallback_cb'    => false,
					'depth'          => 3,
				] );
				?>
			</nav>

			<button class="site-header__burger" type="button" aria-controls="site-nav" aria-expanded="false">
				<span class="u-sr-accessible"><?php esc_html_e( 'Menu', 'woodpro' ); ?></span>
				<?php echo icon( 'burger' ); // phpcs:ignore -- inline SVG. ?>
			</button>
			<?php endif; ?>
		</div>
	</div>
</header>
