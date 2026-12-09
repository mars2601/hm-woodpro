<?php
/**
 * Call to action at the bottom of every page (hm/cta-banner, hm-core): "Donnons forme à vos idées." and
 * a "Votre projet" button to the Contact – entry page.
 * - Default title and button: Appearance › Footer, "Call to action" tab (below), shared by every page.
 * - Every page (réalisations, the réalisations list… too) gets the block before the footer, unless it
 *   has one of its own (anywhere in the content: that one is used, with its own title or buttons, the
 *   default for the empty ones), has "Hide the call to action" ticked (sidebar), or has the minimal
 *   chrome.
 */

namespace Woodpro;

add_filter( 'hm/cta_banner_default', function (): array {
	$link = (array) ( footer_option( 'cta_link' ) ?? [ 'url' => contact_entry_url(), 'title' => __( 'Your project', 'woodpro' ) ] );
	return [
		'title' => (string) footer_option( 'cta_title' ),
		'links' => empty( $link['url'] ) ? [] : [ [ 'url' => $link['url'], 'title' => $link['title'] ?? '', 'target' => $link['target'] ?? '' ] ],
	];
} );

/** Slug of the "How would you like to continue?" page, when it no longer uses the Contact – entry template. */
const CONTACT_ENTRY_SLUG = 'projets-comment-souhaitez-vous-continuer';

/**
 * The Contact – entry page, in the current language: the default button's link. The page with that
 * template, or else the page with that slug (its two ways in as blocks).
 */
function contact_entry_url(): string {
	$pages = get_pages( [ 'meta_key' => '_wp_page_template', 'meta_value' => CONTACT_ENTRY_TEMPLATE, 'number' => 1 ] );
	$page  = $pages[0] ?? get_page_by_path( CONTACT_ENTRY_SLUG );
	if ( ! $page ) {
		return '';
	}
	$id = (int) apply_filters( 'wpml_object_id', $page->ID, 'page', true ); // WPML: the translation, if any
	return (string) get_permalink( $id );
}

/**
 * The default call to action, right before the footer (parts/site-footer.php): after everything the
 * template adds below the content too (related réalisations…).
 */
function cta(): void {
	if ( is_404() || minimal_chrome() ) {
		return;
	}
	if ( settings_post_id() ) { // the page shown, or the news page (inc/news.php)
		$post = get_post( settings_post_id() );
		if ( has_block( 'hm/cta-banner', $post ) || ( function_exists( 'get_field' ) && get_field( 'hide_cta', $post->ID ) ) ) {
			return;
		}
	}
	echo do_blocks( '<!-- wp:hm/cta-banner /-->' ); // phpcs:ignore -- rendered block.
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	// Appearance › Footer: the default.
	acf_add_local_field_group( [
		'key'        => 'group_woodpro_cta',
		'title'      => __( 'Call to action', 'woodpro' ),
		'fields'     => [
			[
				'key'          => 'field_woodpro_cta_title',
				'name'         => 'cta_title',
				'label'        => __( 'Title', 'woodpro' ),
				'instructions' => __( 'At the bottom of every page. A page can have its own: add a "CTA banner" block to it.', 'woodpro' ),
				'type'         => 'text',
				'placeholder'  => __( 'Let’s shape your ideas.', 'woodpro' ),
			],
			[
				'key'           => 'field_woodpro_cta_link',
				'name'          => 'cta_link',
				'label'         => __( 'Button', 'woodpro' ),
				'type'          => 'link',
				'return_format' => 'array',
			],
		],
		'location'   => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'woodpro-footer' ] ] ],
		'menu_order' => 10,
	] );
	// Per page: off.
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_hide_cta',
		'title'    => __( 'Call to action', 'woodpro' ),
		'fields'   => [
			[
				'key'           => 'field_woodpro_hide_cta',
				'name'          => 'hide_cta',
				'label'         => '',
				'message'       => __( 'Hide the call to action', 'woodpro' ),
				'instructions'  => __( 'The banner at the bottom of the page (default: Appearance › Footer).', 'woodpro' ),
				'type'          => 'true_false',
				'ui'            => 0,
				'default_value' => 0,
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ] ],
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ] ],
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'realisation' ] ],
		],
		'position' => 'side',
	] );
} );
