<?php
/**
 * First-load intro (src/js/modules/intro.js, src/scss/3-components/_intro-loader.scss): white
 * screen, the logo drawn (the "d" and "p" as lines), then it rises into the header logo while the
 * page is revealed from the bottom up. Once per browser session; not with reduced motion.
 *
 * The screen is in the HTML (no flash of the page before the JS) but only shown when the inline
 * <head> script adds html.is-intro, so without JS, on later pages or with reduced motion there is none.
 */

namespace Woodpro;

const INTRO_KEY = 'woodpro-intro';

/*
 * To see it again: add ?intro to the URL (any environment); on the local site a reload also
 * replays it (navigating between pages does not).
 */
add_action( 'wp_head', function () {
	$replay_on_reload = 'local' === wp_get_environment_type();
	?>
	<script>
		try {
			var seen = sessionStorage.getItem( '<?php echo esc_js( INTRO_KEY ); ?>' );
			var forced = /[?&]intro(=|&|$)/.test( location.search );
			<?php if ( $replay_on_reload ) : ?>
				var nav = performance.getEntriesByType && performance.getEntriesByType( 'navigation' )[ 0 ];
				forced = forced || ( nav && nav.type === 'reload' );
			<?php endif; ?>
			if ( ( ! seen || forced ) && ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
				document.documentElement.classList.add( 'is-intro' );
			}
		} catch ( e ) {}
	</script>
	<?php
}, 1 );

add_action( 'wp_body_open', function () {
	$logo = get_theme_file_path( 'assets/images/logo.svg' );
	if ( ! is_readable( $logo ) ) {
		return;
	}
	printf(
		'<div class="intro-loader" data-intro-key="%s" aria-hidden="true"><div class="intro-loader__bg"></div><div class="intro-loader__logo">%s</div></div>',
		esc_attr( INTRO_KEY ),
		file_get_contents( $logo ) // phpcs:ignore -- theme file.
	);
} );
