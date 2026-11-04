<?php
/**
 * Options pages (ACF Pro). Fields: acf-json/group_woodpro_footer.json.
 * Appearance › Footer: the left part of the footer (contact, legal links).
 */

namespace Woodpro;

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( [
		'page_title'  => __( 'Footer', 'woodpro' ),
		'menu_title'  => __( 'Footer', 'woodpro' ),
		'menu_slug'   => 'woodpro-footer',
		'parent_slug' => 'themes.php',
		'capability'  => 'edit_theme_options',
	] );
} );

/**
 * A footer option, or its default until the options page has been saved once.
 * An option saved empty stays empty (only a never-saved value falls back).
 */
function footer_option( string $name ): mixed {
	$defaults = [
		'footer_email'       => 'info@wood-pro.be',
		'footer_phone'       => '+32 (0) 87 88 28 04',
		'footer_address'     => "Chemin des Tilleuls, 26\nB-4840 Welkenraedt",
		'footer_legal_links' => null, // empty: the privacy policy page (Settings › Privacy)
		'footer_credit_text' => __( 'Site internet par', 'woodpro' ),
		'footer_credit_link' => [ 'url' => 'https://hellomarcel.be', 'title' => 'hellomarcel.be', 'target' => '_blank' ],
		'cta_title'          => __( 'Let’s shape your ideas.', 'woodpro' ), // call to action (inc/cta.php)
		'cta_link'           => null, // never saved: "Your project", to the Contact – entry page (inc/cta.php)
	];
	$value = function_exists( 'get_field' ) ? get_field( $name, 'option' ) : null;
	return $value ?? ( $defaults[ $name ] ?? null );
}
