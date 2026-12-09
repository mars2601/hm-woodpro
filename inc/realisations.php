<?php
/**
 * Réalisations list: /realisations/ (all) and /type-de-mobilier/{slug}/ (one type), both shown
 * by archive-realisation.php: page header, type filters, cards, "load more".
 * 9 per page; the filters and "load more" are links (pages work without JS), src/js/modules/
 * list.js loads them in place.
 * Types in the Mobilier menu: bin/realisations-menu.php.
 *
 * The list's page (Settings › Reading, "Réalisations page"): a page whose address the list takes
 * (/{its slug}/) and whose blocks it shows above the cards, as the news page (home.php); its title
 * and Excerpt above them (unless they start with a hero). Without one: /realisations/ and a set title.
 *
 * One réalisation (single-realisation.php): hero, characteristics (fields below), its blocks, then
 * "other réalisations" (picked in the Related field, filled up with the same type, then others).
 */

namespace Woodpro;

const REALISATIONS_PER_PAGE = 9;
const REALISATIONS_PAGE     = 'woodpro_page_for_realisations';

/**
 * The list's page (Settings › Reading), in the current language (WPML). Null when none is set.
 */
function realisations_page(): ?\WP_Post {
	$id   = (int) apply_filters( 'wpml_object_id', (int) get_option( REALISATIONS_PAGE ), 'page', true );
	$page = $id ? get_post( $id ) : null;
	return $page && 'page' === $page->post_type && 'publish' === $page->post_status ? $page : null;
}

/**
 * The list's address (inc/content.php, has_archive): the page's path, else "realisations".
 */
function realisations_slug(): string {
	$id = (int) get_option( REALISATIONS_PAGE );
	return ( $id && 'publish' === get_post_status( $id ) ? get_page_uri( $id ) : '' ) ?: 'realisations';
}

// Pages have an Excerpt (the Réalisations page's text under its title).
add_action( 'init', fn() => add_post_type_support( 'page', 'excerpt' ) );

// Settings › Reading: the list's page, under the posts page.
add_action( 'admin_init', function () {
	register_setting( 'reading', REALISATIONS_PAGE, [ 'type' => 'integer', 'sanitize_callback' => 'absint', 'default' => 0 ] );
	add_settings_field( REALISATIONS_PAGE, __( 'Projects page', 'woodpro' ), function () {
		wp_dropdown_pages( [
			'name'              => REALISATIONS_PAGE,
			'selected'          => (int) get_option( REALISATIONS_PAGE ),
			'show_option_none'  => __( '&mdash; Select &mdash;' ), // phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- core string.
			'option_none_value' => 0,
		] );
		echo '<p class="description">' . esc_html__( 'Its address becomes the projects list\'s, its blocks are shown above the cards.', 'woodpro' ) . '</p>';
	}, 'reading' );
} );

// The address follows the page: new rules when it's changed, or its slug or parent.
add_action( 'update_option_' . REALISATIONS_PAGE, fn() => delete_option( 'rewrite_rules' ) );
add_action( 'post_updated', function ( int $id, \WP_Post $after, \WP_Post $before ) {
	if ( $id === (int) get_option( REALISATIONS_PAGE ) && ( $after->post_name !== $before->post_name || $after->post_parent !== $before->post_parent || $after->post_status !== $before->post_status ) ) {
		delete_option( 'rewrite_rules' );
	}
}, 10, 3 );

// Pages list: "Projects page" next to its title, as "Posts Page".
add_filter( 'display_post_states', function ( array $states, \WP_Post $post ): array {
	if ( 'page' === $post->post_type && (int) apply_filters( 'wpml_object_id', (int) get_option( REALISATIONS_PAGE ), 'page', true ) === $post->ID ) {
		$states['woodpro_realisations'] = __( 'Projects page', 'woodpro' );
	}
	return $states;
}, 10, 2 );

add_action( 'pre_get_posts', function ( \WP_Query $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'realisation' ) || $query->is_tax( 'type-mobilier' ) ) {
		$query->set( 'posts_per_page', REALISATIONS_PER_PAGE );
		$query->set( 'orderby', [ 'menu_order' => 'ASC', 'date' => 'DESC' ] );
	}
} );

// The list, a type or a réalisation: the menu item holding the types (Mobilier) is active
// (.current-menu-ancestor, underlined in _header.scss), whatever its label or link.
add_filter( 'wp_nav_menu_objects', function ( array $items ): array {
	if ( ! is_post_type_archive( 'realisation' ) && ! is_tax( 'type-mobilier' ) && ! is_singular( 'realisation' ) ) {
		return $items;
	}
	$parents = [];
	foreach ( $items as $item ) {
		if ( 'type-mobilier' === $item->object && $item->menu_item_parent ) {
			$parents[ (int) $item->menu_item_parent ] = true;
		}
	}
	foreach ( $items as $item ) {
		if ( isset( $parents[ (int) $item->ID ] ) && ! in_array( 'current-menu-ancestor', $item->classes, true ) ) {
			$item->classes[] = 'current-menu-ancestor';
			$item->current_item_ancestor = true;
		}
	}
	return $items;
} );

// A type's page: the same list, filtered.
add_filter( 'taxonomy_template', function ( string $template ) {
	return is_tax( 'type-mobilier' ) ? ( locate_template( 'archive-realisation.php' ) ?: $template ) : $template;
} );

const REALISATIONS_RELATED = 3;

// A réalisation's fields (ACF, registered in code: nothing to import).
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$text = fn( string $name, string $label, string $instructions = '', string $default = '' ) => [
		'key'           => "field_woodpro_realisation_$name",
		'name'          => "realisation_$name",
		'label'         => $label,
		'instructions'  => $instructions,
		'type'          => 'text',
		'default_value' => $default,
		'wrapper'       => [ 'width' => 25 ],
	];
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_realisation',
		'title'    => __( 'Project', 'woodpro' ),
		'fields'   => [
			$text( 'conception', __( 'Design', 'woodpro' ), __( 'Who designed it (architect, designer…).', 'woodpro' ) ),
			$text( 'maker', __( 'Made by', 'woodpro' ), '', 'WOODPRO' ),
			$text( 'place', __( 'Place', 'woodpro' ), __( 'Town: also on the cards.', 'woodpro' ) ),
			[
				'key'           => 'field_woodpro_realisation_client',
				'name'          => 'realisation_client',
				'label'         => __( 'Client', 'woodpro' ),
				'type'          => 'select',
				'choices'       => [
					''             => '—',
					'particulier'  => __( 'Private', 'woodpro' ),
					'professionnel' => __( 'Professional', 'woodpro' ),
				],
				'return_format' => 'array',
				'wrapper'       => [ 'width' => 25 ],
			],
			[
				'key'           => 'field_woodpro_realisation_related',
				'name'          => 'realisation_related',
				'label'         => __( 'Other projects', 'woodpro' ),
				'instructions'  => __( 'Shown at the bottom (up to 3). Left empty or short: filled with projects of the same type, then others.', 'woodpro' ),
				'type'          => 'relationship',
				'post_type'     => [ 'realisation' ],
				'filters'       => [ 'search', 'taxonomy' ],
				'max'           => REALISATIONS_RELATED,
				'return_format' => 'id',
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'realisation' ] ],
		],
		'position' => 'normal',
		'style'    => 'default',
	] );
	// A furniture type's card (Furniture types page template).
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_type_mobilier',
		'title'    => __( 'Card', 'woodpro' ),
		'fields'   => [
			[
				'key'           => 'field_woodpro_type_image',
				'name'          => 'type_image',
				'label'         => __( 'Image', 'woodpro' ),
				'instructions'  => __( 'Its card on the Furniture types page. Empty: the image of its latest project.', 'woodpro' ),
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			],
		],
		'location' => [
			[ [ 'param' => 'taxonomy', 'operator' => '==', 'value' => 'type-mobilier' ] ],
		],
	] );
} );

/**
 * The blocks a new réalisation starts with (Add project): the Herve one's (bin/realisations-demo.php),
 * texts to rewrite, images to pick. Changed or removed freely: only empty new ones get it.
 */
function realisation_template(): array {
	$p      = fn( string $text ) => [ 'core/paragraph', [ 'content' => $text ] ];
	$h      = fn( string $text ) => [ 'core/heading', [ 'level' => 2, 'content' => $text ] ];
	$list   = fn( array $items ) => [ 'core/list', [], array_map( fn( $item ) => [ 'core/list-item', [ 'content' => $item ] ], $items ) ];
	$text   = 'Chaque intérieur a ses propres besoins, ses usages et son caractère. C’est pourquoi nous concevons du mobilier sur mesure qui s’intègre parfaitement à votre espace aujourd’hui et s’adapte à votre quotidien au fil du temps.';
	$checks = [ 'Vous participez à la phase de conception', 'Nous fabriquons tout dans notre atelier', 'Nous installons l’ensemble chez vous, soigneusement.' ];
	$step   = fn( string $kicker, string $title ) => [
		'hm/duo-text-image',
		[ 'kicker' => $kicker, 'disposition' => 'text_and_image', 'textValign' => 'center' ],
		[ $h( $title ), $p( $text ), $list( $checks ) ],
	];
	return [
		[ 'hm/duo-text', [ 'kicker' => 'Étape 1', 'title' => 'Cuisine sur mesure' ], [ $p( 'Une réalisation pensée sur mesure, fabriquée par WOODPRO avec une attention particulière portée aux proportions, aux matières et aux détails. Cette zone restera volontairement courte afin de laisser la priorité aux images du projet.' ) ] ],
		[ 'hm/duo-images' ],
		[ 'hm/gallery', [ 'text' => 'Vous êtes particuliers, faites nous confiance' ] ],
		$step( 'Étape 2', 'Salon sur mesure' ),
		[ 'hm/duo-images' ],
		$step( 'Service global', 'Fabrication, placement et suivi de chantier' ),
	];
}

function realisation_field( string $name, ?int $post_id = null ): mixed {
	return function_exists( 'get_field' ) ? get_field( "realisation_$name", $post_id ?? get_the_ID() ) : null;
}

/**
 * Its furniture types' names.
 *
 * @return string[]
 */
function realisation_types( ?int $post_id = null ): array {
	$types = get_the_terms( $post_id ?? get_the_ID(), 'type-mobilier' );
	return $types && ! is_wp_error( $types ) ? array_map( fn( $type ) => html_entity_decode( $type->name ), $types ) : [];
}

/**
 * The characteristics under the hero, in this order: Conception, Réalisation, Type, Lieu (label =>
 * value, empty ones left out).
 */
function realisation_specs( ?int $post_id = null ): array {
	return array_filter( [
		__( 'Design', 'woodpro' )  => (string) realisation_field( 'conception', $post_id ),
		__( 'Made by', 'woodpro' ) => (string) realisation_field( 'maker', $post_id ),
		__( 'Type', 'woodpro' )    => implode( ', ', realisation_types( $post_id ) ),
		__( 'Place', 'woodpro' )   => (string) realisation_field( 'place', $post_id ),
	], fn( $value ) => '' !== trim( $value ) );
}

/**
 * Other réalisations: the picked ones, then the same type, then the latest others.
 *
 * @return int[]
 */
function realisation_related( ?int $post_id = null, int $count = REALISATIONS_RELATED ): array {
	$post_id = $post_id ?? get_the_ID();
	// The field left empty is '' (not []): only real IDs, or get_post_status( 0 ) would read the current post.
	$ids     = array_map( 'intval', (array) realisation_field( 'related', $post_id ) );
	$ids     = array_values( array_filter( $ids, fn( $id ) => $id > 0 && 'publish' === get_post_status( $id ) ) );
	$types   = wp_get_post_terms( $post_id, 'type-mobilier', [ 'fields' => 'ids' ] );
	$queries = [
		is_wp_error( $types ) || ! $types ? null : [ [ 'taxonomy' => 'type-mobilier', 'terms' => $types ] ],
		[],
	];
	foreach ( $queries as $tax_query ) {
		if ( count( $ids ) >= $count || null === $tax_query ) {
			continue;
		}
		$ids = array_merge( $ids, get_posts( [
			'post_type'      => 'realisation',
			'posts_per_page' => $count - count( $ids ),
			'post__not_in'   => array_merge( $ids, [ $post_id ] ),
			'tax_query'      => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery -- a few posts.
			'fields'         => 'ids',
		] ) );
	}
	return array_slice( $ids, 0, $count );
}

/**
 * Card of a réalisation: image, then "Type · Place" (or its title) on a dark band.
 */
function realisation_card( ?int $post_id = null ): void {
	$post_id = $post_id ?? get_the_ID();
	$types   = realisation_types( $post_id );
	$place   = (string) realisation_field( 'place', $post_id );
	$label   = implode( ' · ', array_filter( [ $types[0] ?? '', $place ?: get_the_title( $post_id ) ] ) );
	card( (string) get_permalink( $post_id ), (int) get_post_thumbnail_id( $post_id ), $label );
}

/**
 * Card of a furniture type, to its réalisations: same card, its image (or its latest
 * réalisation's), its name.
 */
function type_card( \WP_Term $type ): void {
	$image = function_exists( 'get_field' ) ? (int) get_field( 'type_image', $type ) : 0;
	if ( ! $image ) {
		$latest = get_posts( [
			'post_type'      => 'realisation',
			'posts_per_page' => 1,
			'tax_query'      => [ [ 'taxonomy' => 'type-mobilier', 'terms' => $type->term_id ] ], // phpcs:ignore WordPress.DB.SlowDBQuery -- one post.
			'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery -- with an image.
			'fields'         => 'ids',
		] );
		$image = $latest ? (int) get_post_thumbnail_id( $latest[0] ) : 0;
	}
	card( (string) get_term_link( $type ), $image, html_entity_decode( $type->name ) );
}

/** The card's markup (src/scss/3-components/_realisations.scss), in a .realisations__grid. */
function card( string $url, int $image, string $label ): void {
	?>
	<li class="realisations__item" data-animate="fade-up">
		<a class="realisation-card" href="<?php echo esc_url( $url ); ?>">
			<span class="realisation-card__media">
				<?php echo wp_get_attachment_image( $image, 'large', false, [ 'sizes' => '(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw' ] ); // phpcs:ignore -- core markup. ?>
			</span>
			<span class="realisation-card__title"><?php echo esc_html( $label ); ?></span>
		</a>
	</li>
	<?php
}

/**
 * The type filters: "All", then each type that has réalisations. The current one is pressed.
 */
function realisation_filters(): void {
	$current = is_tax( 'type-mobilier' ) ? get_queried_object_id() : 0;
	$types   = get_terms( [ 'taxonomy' => 'type-mobilier', 'hide_empty' => true ] );
	$links   = [ [ get_post_type_archive_link( 'realisation' ), __( 'All', 'woodpro' ), ! $current ] ];
	foreach ( is_wp_error( $types ) ? [] : $types as $type ) {
		$links[] = [ get_term_link( $type ), html_entity_decode( $type->name ), $type->term_id === $current ];
	}
	?>
	<nav class="realisations__filters" aria-label="<?php esc_attr_e( 'Furniture types', 'woodpro' ); ?>">
		<?php foreach ( $links as [ $url, $name, $active ] ) : ?>
			<a class="realisations__filter<?php echo $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?> data-filter><?php echo esc_html( $name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

