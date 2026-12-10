<?php
/**
 * Site configuration for hm-core and hm-starter.
 */

namespace Woodpro;

add_filter( 'hm/config', function ( array $config ) {
	// Block colour themes (output as `theme--{value}`): set in src/scss/0-settings/_themes.scss.
	$config['themes']     = [
		'none'  => 'None',
		'dark'  => 'Black',
		'grey'  => 'Grey',
	];
	$config['icons_path']   = 'assets/icons';
	$config['icons']['arrow-down'] = 'Arrow down'; // buttons to a section lower on the page (Jobs: "Poste vacant")
	$config['field_labels'] = 'static'; // labels above the fields (Figma forms)
	$config['dropdown_icon'] = 'carret-down'; // ⌄ on Items with SubItems, text and button (hm-core menus)
	$config['dropdown_open'] = 'hover';       // open dropdowns on hover (click still works, touch screens click)
	$config['dropdown_morph'] = true;         // one box slides from one Item's panel to the next
	// Hero (media) instead of Hero; no Horizontal card, Call to action (CTA banner instead) or Form
	// (the contact forms are the theme's own, inc/forms.php).
	$config['blocks']         = array_values( array_diff( $config['blocks'], [ 'hero', 'card-horizontal', 'cta', 'form' ] ) );
	$config['post_types']     = [ 'page', 'post', 'realisation' ]; // hm blocks in the editor of these types (inc/content.php)
	$config['blocks'][]       = 'hero-media';  // Hero (media): page title over an image, a video or a carousel (hm-core)
	$config['blocks'][]       = 'sticky-nav';  // Sticky menu: blocks with a menu on the left (hm-core)
	$config['blocks'][]       = 'logos';       // Logos: intro + logos scrolling sideways (hm-core)
	$config['blocks'][]       = 'faq';         // FAQ: intro + questions that open on click (hm-core)
	$config['blocks'][]       = 'icon-cards';  // Icon cards: intro + cards with an icon, title and paragraph (hm-core)
	$config['svg_uploads']    = true;          // SVG logos in the media library (cleaned on upload, hm-core inc/Svg.php)
	$config['list_numbers']   = [ 'page' ];     // Pages list: a "N°" column before the title (01, 02_A…), sorted by it (hm-core inc/Numbers.php)
	$config['duo_single_image'] = true;       // Text & image: one image, no carousel
	$config['duo_boxed']      = true;         // Text & image: Content inside a box setting (src/scss/3-components/_duo-text-image.scss)
	$config['cards_layout']   = true;         // Cards: Alignment + Content inside boxes settings (src/scss/3-components/_cards.scss)
	$config['intro_extras']   = true;         // block intros: upper title, paragraph, divider (src/scss/3-components/_intro.scss)
	$config['blocks'][]       = 'duo-images';  // Image + image: two images side by side (hm-core)
	$config['blocks'][]       = 'duo-text';    // Text + text: upper title and title, text next to it (hm-core)
	$config['blocks'][]       = 'cta-banner';  // CTA banner: title, line, button; at the bottom of every page (inc/cta.php)
	$config['blocks'][]       = 'posts';      // Posts grid: 3, 4 or 6 réalisations + "all" button (hm-core, card: hm/partials/post-card-realisation.php)
	$config['post_grid_types'] = [ 'realisation' => 'Projects' ];
	$config['hero_media_opening'] = false;     // Hero (media): full size at once, no opening from a small frame
	$config['hero_media_nav'] = 'dots';        // Hero (media) carousel: one dot per image under the text, no preview
	$config['hero_media_scroll'] = true;       // Hero (media): the arrow at the bottom inviting to scroll down,
	$config['hero_media_scroll_icon'] = 'carret-down'; // the menus' ⌄
	$config['blocks'][]       = 'intro';      // Intro: an intro on its own, above blocks without one (hm-core)
	$config['blocks'][]       = 'map';        // Map: Google Maps, pulsing pins, address card (hm-core, src/scss/3-components/_map.scss)
	$config['map_default']    = [ 'lat' => 50.6498, 'lng' => 5.9845, 'zoom' => 11 ]; // the atelier, Chemin des Tilleuls 26, Welkenraedt
	// Inset until a block picks its image: Belgium and its neighbours, Welkenraedt's pin in % of it.
	// Shown 73–250px wide (30% of the map): 260px (1x, mobile) and 476px (retina) files.
	$config['map_inset']      = [
		'url'    => get_theme_file_uri( 'assets/images/map-inset-476.webp' ),
		'srcset' => get_theme_file_uri( 'assets/images/map-inset-260.webp' ) . ' 260w, ' . get_theme_file_uri( 'assets/images/map-inset-476.webp' ) . ' 476w',
		'sizes'  => '(min-width: 1440px) 250px, (min-width: 1024px) 18vw, 25vw',
		'x'      => 61.5,
		'y'      => 52,
	];
	// The map: Google Maps (key: Settings › General), on a click first (map_consent, default).
	// Greys: grey land (= --map-bg, src/scss/3-components/_map.scss), white roads, dark grey motorways, grey
	// route numbers but no street names, thick black country borders, dark place names; no points of
	// interest or transit.
	$style = fn( string $feature, string $element, array $stylers ) => array_filter( [ 'featureType' => $feature, 'elementType' => $element, 'stylers' => $stylers ] );
	$config['map_google_styles'] = [
		$style( '', '', [ [ 'saturation' => -100 ] ] ), // route shields and everything else in grey
		$style( 'landscape', 'geometry', [ [ 'color' => '#e4e4e4' ] ] ),
		$style( 'water', 'geometry', [ [ 'color' => '#d0d0d0' ] ] ),
		$style( 'poi', '', [ [ 'visibility' => 'off' ] ] ),
		$style( 'transit', '', [ [ 'visibility' => 'off' ] ] ),
		$style( 'administrative.land_parcel', '', [ [ 'visibility' => 'off' ] ] ),
		$style( 'administrative.country', 'geometry.stroke', [ [ 'color' => '#000000' ], [ 'weight' => 2.5 ], [ 'visibility' => 'on' ] ] ),
		$style( 'administrative.province', 'geometry.stroke', [ [ 'color' => '#555555' ] ] ),
		$style( 'administrative', 'labels.text.fill', [ [ 'color' => '#333333' ] ] ),
		$style( 'administrative.neighborhood', 'labels.text.fill', [ [ 'color' => '#666666' ] ] ),
		$style( '', 'labels.text.stroke', [ [ 'color' => '#e4e4e4' ] ] ),
		$style( 'road', 'geometry', [ [ 'color' => '#fafafa' ] ] ),
		$style( 'road.local', 'geometry', [ [ 'color' => '#efefef' ] ] ),
		$style( 'road.highway', 'geometry', [ [ 'color' => '#ffffff' ] ] ),
		$style( 'road.highway.controlled_access', 'geometry', [ [ 'color' => '#6e6e6e' ] ] ),
		$style( 'road', 'labels.text', [ [ 'visibility' => 'off' ] ] ),
	];
	return $config;
} );

/**
 * Page colour theme (body class `theme-{name}`). One for the whole site to start with.
 */
add_filter( 'hm_starter/page_theme', fn() => 'default' );

/**
 * Top bar menus (thin black bar above the header, parts/site-header.php), next to hm-starter's
 * Primary and Footer. The left one also holds the WPML language selector.
 */
add_action( 'after_setup_theme', function () {
	register_nav_menus( [
		'top_left'    => __( 'Sup menu left', 'woodpro' ),
		'top_right'   => __( 'Sup menu right', 'woodpro' ),
		'footer_home' => __( 'Footer – Home', 'woodpro' ), // the footer's first column (else the Sup menus)
	] );
}, 20 );

/**
 * Header layout: 'horizontal' (logo left, menu right) or 'vertical' (logo, then menu under it).
 * Desktop only; mobile keeps logo + burger. Class `site-header--{layout}` (parts/site-header.php).
 * Default for the whole site: Appearance › Customize › Header.
 * Per page: the "Header layout" field in the page's sidebar (Default / Horizontal / Vertical).
 */
add_filter( 'woodpro/header_layout', function () {
	$id   = settings_post_id(); // the page shown, or the news page (inc/news.php)
	$page = $id && function_exists( 'get_field' ) ? get_field( 'header_layout', $id ) : '';
	return in_array( $page, [ 'horizontal', 'vertical' ], true ) ? $page : get_theme_mod( 'header_layout', 'vertical' );
} );

// The per-page field (ACF, registered in code: nothing to import).
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_header_layout',
		'title'    => __( 'Header', 'woodpro' ),
		'fields'   => [
			[
				'key'           => 'field_woodpro_header_layout',
				'name'          => 'header_layout',
				'label'         => __( 'Header layout', 'woodpro' ),
				'instructions'  => __( 'Desktop only. "Default" uses the site setting (Appearance › Customize › Header).', 'woodpro' ),
				'type'          => 'select',
				'choices'       => [
					''           => __( 'Default', 'woodpro' ),
					'horizontal' => __( 'Horizontal (logo left, menu right)', 'woodpro' ),
					'vertical'   => __( 'Vertical (logo, then menu)', 'woodpro' ),
				],
				'default_value' => '',
				'allow_null'    => 0,
				'return_format' => 'value',
			],
			[
				'key'           => 'field_woodpro_hide_topbar',
				'name'          => 'hide_topbar',
				'label'         => __( 'Top bar', 'woodpro' ),
				'message'       => __( 'Hide the top bar on this page', 'woodpro' ),
				'instructions'  => __( 'The small bar above the logo (top menus, languages).', 'woodpro' ),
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
		'style'    => 'default',
	] );
} );

add_action( 'customize_register', function ( \WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'woodpro_header', [
		'title'    => __( 'Header', 'woodpro' ),
		'priority' => 30,
	] );
	$wp_customize->add_setting( 'header_layout', [
		'default'           => 'vertical',
		'sanitize_callback' => fn( $value ) => 'horizontal' === $value ? 'horizontal' : 'vertical',
	] );
	$wp_customize->add_control( 'header_layout', [
		'label'       => __( 'Layout', 'woodpro' ),
		'description' => __( 'Default for all pages (desktop only: mobile always shows logo + burger). A page can choose another one in its sidebar, "Header layout".', 'woodpro' ),
		'section'     => 'woodpro_header',
		'type'        => 'radio',
		'choices'     => [
			'horizontal' => __( 'Horizontal (logo left, menu right)', 'woodpro' ),
			'vertical'   => __( 'Vertical (logo, then menu)', 'woodpro' ),
		],
	] );
} );

/**
 * Storybook (hm-core): theme parts rendered by `npm run storybook:fixtures`
 * (site-header and site-footer are included by default). Stories: src/stories/.
 */
add_filter( 'hm/storybook/parts', fn( array $parts ): array => $parts );
