<?php
/**
 * <head> additions: theme colour, favicon (assets/images/favicon/: the logo's "dp", orange and red,
 * as SVG; PNGs for browsers without SVG icons and for iOS' home screen, on white). A Site Icon set in
 * Appearance › Customize replaces it (WordPress prints its own).
 */

namespace Woodpro;

add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#000000">' . "\n";
}, 5 );

// The favicon on the site, in the admin and on the login page.
$favicon = function () {
	if ( has_site_icon() ) {
		return;
	}
	$icon = fn( string $file ) => esc_url( add_query_arg( 'v', (string) filemtime( get_theme_file_path( "assets/images/favicon/$file" ) ), get_theme_file_uri( "assets/images/favicon/$file" ) ) );
	echo '<link rel="icon" href="' . $icon( 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . $icon( 'favicon-48.png' ) . '" type="image/png" sizes="48x48">' . "\n";
	echo '<link rel="icon" href="' . $icon( 'favicon-32.png' ) . '" type="image/png" sizes="32x32">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . $icon( 'apple-touch-icon.png' ) . '">' . "\n";
};
add_action( 'wp_head', $favicon, 5 );
add_action( 'admin_head', $favicon );
add_action( 'login_head', $favicon );
