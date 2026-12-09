<?php
/**
 * Capitals as typed: no text is put in capitals by the styles any more, the editors type them.
 * The texts that were (buttons, kickers, the hero's line, the Cards' titles in the Wide and Square
 * formats, the menu Items, the Sup menus, the footer's titles, the forms' kickers and buttons) are
 * rewritten in capitals once, admin side (option woodpro_capitals_v1); change them freely
 * afterwards. Generated texts (a réalisation card's "type · place", a news date, the Types de mobilier
 * page's kicker: its title) stay in capitals by the code: nobody types them.
 */

namespace Woodpro;

const CAPITALS_OPTION = 'woodpro_capitals_v1';

// hm-core's fixed button texts, in capitals as every button (the theme's own: languages/fr_FR.po).
add_filter( 'gettext_hm-core', function ( string $translation, string $text ): string {
	return in_array( $text, [ 'Show the Google map', 'See all' ], true ) ? mb_strtoupper( $translation, 'UTF-8' ) : $translation;
}, 10, 2 );

add_action( 'admin_init', function () {
	if ( ! get_option( CAPITALS_OPTION ) && current_user_can( 'edit_theme_options' ) ) {
		capitals_v1();
	}
} );

/**
 * A text in capitals; its tags and entities (&amp;, <br>) as they are.
 */
function capitals( string $text ): string {
	return implode( '', array_map(
		fn( string $part ) => preg_match( '/^(<[^>]*>|&#?\w+;)$/', $part ) ? $part : mb_strtoupper( $part, 'UTF-8' ),
		preg_split( '/(<[^>]*>|&#?\w+;)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY )
	) );
}

/**
 * A block's texts that were shown in capitals; its inner blocks too. $format: the Cards block's format,
 * for its cards.
 */
function capitals_block( array $block, string $format = '' ): array {
	$attrs = &$block['attrs'];
	foreach ( [ 'introKicker', 'kicker', 'markerKicker', 'cardKicker' ] as $key ) {
		if ( is_string( $attrs[ $key ] ?? null ) ) {
			$attrs[ $key ] = capitals( $attrs[ $key ] );
		}
	}
	// Buttons.
	foreach ( [ 'links', 'buttons' ] as $key ) {
		foreach ( is_array( $attrs[ $key ] ?? null ) ? array_keys( $attrs[ $key ] ) : [] as $i ) {
			if ( is_string( $attrs[ $key ][ $i ]['title'] ?? null ) ) {
				$attrs[ $key ][ $i ]['title'] = capitals( $attrs[ $key ][ $i ]['title'] );
			}
		}
	}
	if ( is_string( $attrs['allLabel'] ?? null ) ) { // hm/posts: "See all"
		$attrs['allLabel'] = capitals( $attrs['allLabel'] );
	}
	if ( 'hm/cta' === $block['blockName'] && is_string( $attrs['link']['title'] ?? null ) ) {
		$attrs['link']['title'] = capitals( $attrs['link']['title'] );
	}
	// The line under the hero's title.
	if ( 'hm/hero-media' === $block['blockName'] && is_string( $attrs['text'] ?? null ) ) {
		$attrs['text'] = capitals( $attrs['text'] );
	}
	// Cards in the Wide and Square formats: their title.
	if ( in_array( $block['blockName'], [ 'hm/card', 'hm/card-horizontal' ], true ) && in_array( $format, [ 'wide', 'square' ], true ) && is_string( $attrs['title'] ?? null ) ) {
		$attrs['title'] = capitals( $attrs['title'] );
	}
	unset( $attrs );

	$format = 'hm/cards' === $block['blockName'] ? (string) ( $block['attrs']['format'] ?? '' ) : '';
	foreach ( $block['innerBlocks'] as $i => $inner ) {
		$block['innerBlocks'][ $i ] = capitals_block( $inner, $format );
	}
	return $block;
}

function capitals_v1(): void {
	global $wpdb;
	update_option( CAPITALS_OPTION, time(), false ); // once, even if a step below fails

	// Blocks (pages, posts, réalisations, patterns): saved directly, as typed (no revision, no filter).
	$rows = $wpdb->get_results( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type IN ( 'page', 'post', 'realisation', 'wp_block' ) AND post_status NOT IN ( 'auto-draft', 'inherit' ) AND post_content LIKE '%<!-- wp:hm/%'" );
	foreach ( $rows as $row ) {
		$content = serialize_blocks( array_map( fn( $block ) => $block['blockName'] ? capitals_block( $block ) : $block, parse_blocks( $row->post_content ) ) );
		if ( $content !== $row->post_content ) {
			$wpdb->update( $wpdb->posts, [ 'post_content' => $content ], [ 'ID' => $row->ID ] );
			clean_post_cache( (int) $row->ID );
		}
	}

	// Buttons in fields: a news' button, the Contact – entry page's.
	foreach ( get_posts( [ 'post_type' => 'post', 'numberposts' => -1, 'post_status' => 'any', 'meta_key' => 'news_button', 'fields' => 'ids' ] ) as $id ) {
		$label = (string) get_post_meta( $id, 'news_button', true );
		if ( '' !== $label ) {
			update_post_meta( $id, 'news_button', capitals( $label ) );
		}
	}
	foreach ( [ 'entry_config_link', 'entry_meet_link' ] as $key ) {
		foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s", $key ) ) as $id ) {
			$link = get_post_meta( (int) $id, $key, true );
			if ( is_array( $link ) && ! empty( $link['title'] ) ) {
				$link['title'] = capitals( $link['title'] );
				update_post_meta( (int) $id, $key, $link );
			}
		}
	}
	$cta = function_exists( 'get_field' ) ? get_field( 'cta_link', 'option' ) : null;
	if ( is_array( $cta ) && ! empty( $cta['title'] ) ) {
		$cta['title'] = capitals( $cta['title'] );
		update_field( 'cta_link', $cta, 'option' );
	}

	// Menus. The footer's first column lists the Sup menus' links as typed: they get a menu of their
	// own first (Footer – Home), with the titles as they are now.
	$locations = get_nav_menu_locations();
	$items     = fn( string $location ): array => ! empty( $locations[ $location ] ) ? (array) wp_get_nav_menu_items( $locations[ $location ] ) : [];
	$top       = fn( array $menu_items ): array => array_filter( $menu_items, fn( $item ) => ! $item->menu_item_parent );
	if ( empty( $locations['footer_home'] ) && ( $items( 'top_left' ) || $items( 'top_right' ) ) ) {
		$menu = wp_create_nav_menu( __( 'Footer – Home', 'woodpro' ) );
		if ( ! is_wp_error( $menu ) ) {
			foreach ( $top( array_merge( $items( 'top_left' ), $items( 'top_right' ) ) ) as $item ) {
				wp_update_nav_menu_item( $menu, 0, [
					'menu-item-title'     => $item->title,
					'menu-item-url'       => $item->url,
					'menu-item-type'      => $item->type,
					'menu-item-object'    => $item->object,
					'menu-item-object-id' => $item->object_id,
					'menu-item-target'    => $item->target,
					'menu-item-status'    => 'publish',
				] );
			}
			set_theme_mod( 'nav_menu_locations', array_merge( $locations, [ 'footer_home' => $menu ] ) );
		}
	}
	// Items of the main menu and the footer (their SubItems as typed), the Sup menus'.
	$menu_items = array_merge( $top( $items( 'primary' ) ), $top( $items( 'footer' ) ), $items( 'top_left' ), $items( 'top_right' ) );
	foreach ( $menu_items as $item ) {
		$wpdb->update( $wpdb->posts, [ 'post_title' => capitals( $item->title ) ], [ 'ID' => $item->ID ] );
		clean_post_cache( (int) $item->ID );
	}

	// Forms (Contact Form 7): the steps' kickers, the summary's labels, the buttons.
	foreach ( get_posts( [ 'post_type' => 'wpcf7_contact_form', 'numberposts' => -1, 'fields' => 'ids' ] ) as $id ) {
		$form = (string) get_post_meta( $id, '_form', true );
		$new  = preg_replace_callback(
			'/(class="(?:[^"]*\s)?(?:form-step__kicker|intro__kicker|btn__label)(?:\s[^"]*)?"[^>]*>|<dt>)([^<]+)(?=<)/',
			fn( $m ) => $m[1] . capitals( $m[2] ),
			$form
		);
		if ( $new !== $form ) {
			update_post_meta( $id, '_form', wp_slash( $new ) );
		}
	}
}
