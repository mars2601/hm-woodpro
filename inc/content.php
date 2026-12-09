<?php
/**
 * Content types: Réalisations (post type `realisation`) and their Types de mobilier
 * (taxonomy `type-mobilier`, hierarchical: checkboxes in the editor, filter in the list).
 * URLs: /realisations/{slug}/ and /type-de-mobilier/{slug}/ (after a permalink flush); the list: the
 * Réalisations page's address (inc/realisations.php), else /realisations/.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'realisation', [
		'labels'        => [
			'name'               => __( 'Projects', 'woodpro' ),
			'singular_name'      => __( 'Project', 'woodpro' ),
			'menu_name'          => __( 'Projects', 'woodpro' ),
			'add_new'            => __( 'Add project', 'woodpro' ),
			'add_new_item'       => __( 'Add a project', 'woodpro' ),
			'edit_item'          => __( 'Edit project', 'woodpro' ),
			'new_item'           => __( 'New project', 'woodpro' ),
			'view_item'          => __( 'View project', 'woodpro' ),
			'view_items'         => __( 'View projects', 'woodpro' ),
			'search_items'       => __( 'Search projects', 'woodpro' ),
			'not_found'          => __( 'No projects found.', 'woodpro' ),
			'not_found_in_trash' => __( 'No projects found in Trash.', 'woodpro' ),
			'all_items'          => __( 'All projects', 'woodpro' ),
			'featured_image'     => __( 'Project image', 'woodpro' ),
			'set_featured_image' => __( 'Set project image', 'woodpro' ),
		],
		'public'        => true,
		'show_in_rest'  => true, // block editor
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 20,
		'has_archive'   => Woodpro\realisations_slug(), // the list's page's address (inc/realisations.php)
		'rewrite'       => [ 'slug' => 'realisations', 'with_front' => false ],
		'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ],
		'template'      => Woodpro\realisation_template(), // a new one starts with these blocks (inc/realisations.php)
	] );

	register_taxonomy( 'type-mobilier', [ 'realisation' ], [
		'labels'            => [
			'name'          => __( 'Furniture types', 'woodpro' ),
			'singular_name' => __( 'Furniture type', 'woodpro' ),
			'menu_name'     => __( 'Furniture types', 'woodpro' ),
			'all_items'     => __( 'All furniture types', 'woodpro' ),
			'edit_item'     => __( 'Edit furniture type', 'woodpro' ),
			'view_item'     => __( 'View furniture type', 'woodpro' ),
			'add_new_item'  => __( 'Add a furniture type', 'woodpro' ),
			'new_item_name' => __( 'New furniture type', 'woodpro' ),
			'search_items'  => __( 'Search furniture types', 'woodpro' ),
			'not_found'     => __( 'No furniture types found.', 'woodpro' ),
			'back_to_items' => __( '← Back to furniture types', 'woodpro' ),
		],
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => [ 'slug' => 'type-de-mobilier', 'with_front' => false ],
	] );
} );

/**
 * First furniture types, created once (admin side). Delete or rename them freely afterwards:
 * they are not recreated (option woodpro_terms_v1).
 */
add_action( 'admin_init', function () {
	if ( get_option( 'woodpro_terms_v1' ) || ! taxonomy_exists( 'type-mobilier' ) ) {
		return;
	}
	$terms = [
		'Cuisine',
		'Dressing & Placard',
		'Chambre',
		'Meuble TV & Foyer',
		'Séjour',
		'Salle de bain',
		'Bureau',
		'Entreprise',
		'Commerce & Horeca',
		'Collectivité & Santé',
		'Divers',
	];
	foreach ( $terms as $order => $name ) {
		$term = term_exists( $name, 'type-mobilier' ) ?: wp_insert_term( $name, 'type-mobilier' );
		if ( ! is_wp_error( $term ) ) {
			update_term_meta( (int) $term['term_id'], 'order', $order ); // menu order, see below
		}
	}
	update_option( 'woodpro_terms_v1', 1, false );
	flush_rewrite_rules( false ); // new URLs work right away
} );

/**
 * Furniture types in their order (term meta `order`, then name) wherever they are listed,
 * in the admin and on the site.
 */
// parse_term_query, not get_terms_args: the meta query is read before that filter runs.
add_action( 'parse_term_query', function ( \WP_Term_Query $query ) {
	$args = &$query->query_vars;
	if ( [ 'type-mobilier' ] === array_values( (array) $args['taxonomy'] ) && in_array( $args['orderby'] ?? 'name', [ 'name', '' ], true ) && empty( $args['meta_query'] ) ) {
		// Terms without an order still listed (NOT EXISTS), after the ordered ones.
		$args['meta_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery -- a dozen terms.
			'relation'      => 'OR',
			'woodpro_order' => [ 'key' => 'order', 'type' => 'NUMERIC' ],
			[ 'key' => 'order', 'compare' => 'NOT EXISTS' ],
		];
		$args['orderby'] = 'woodpro_order';
		$args['order']   = 'ASC';
	}
} );

// New furniture types go to the end of the list (change `order` to move them).
add_action( 'created_type-mobilier', fn( $term_id ) => add_term_meta( $term_id, 'order', 100, true ) );
