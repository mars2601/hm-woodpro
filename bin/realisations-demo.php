<?php
/**
 * Demo réalisations (more than 9: "load more" shows), with photos from the media library, their
 * fields (place = the town, made by, year, client) and, on the first one, blocks as in the design
 * (Text + text, Image + image, Gallery, Text & image).
 * Found by their place on a second run: fields and the first one's blocks are reset, titles kept.
 * Delete them in Réalisations when the real ones are in.
 *
 *   wp @woodpro eval-file wp-content/themes/hm-woodpro/bin/realisations-demo.php
 */

namespace Woodpro\Bin;

// Place (town) => type slug.
$demo = [
	'Herve'       => 'cuisine',
	'Welkenraedt' => 'cuisine',
	'Eupen'       => 'cuisine',
	'Verviers'    => 'cuisine',
	'Spa'         => 'dressing-placard',
	'Liège'       => 'dressing-placard',
	'Malmedy'     => 'chambre',
	'Battice'     => 'meuble-tv-foyer',
	'Dison'       => 'sejour',
	'Theux'       => 'salle-de-bain',
	'Stavelot'    => 'bureau',
	'Aubel'       => 'entreprise',
	'Limbourg'    => 'commerce-horeca',
	'Jalhay'      => 'collectivite-sante',
];

// Photos: the library's JPEGs, in turn.
$photos  = get_posts( [ 'post_type' => 'attachment', 'post_mime_type' => 'image/jpeg', 'numberposts' => -1, 'fields' => 'ids' ] );
$photo   = fn( int $n ) => $photos ? $photos[ $n % count( $photos ) ] : 0;
$created = 0;
$first   = 0;
foreach ( array_keys( $demo ) as $i => $place ) {
	// Earlier runs titled them with the town.
	$found = get_posts( [ 'post_type' => 'realisation', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'realisation_place', 'meta_value' => $place ] )
		?: get_posts( [ 'post_type' => 'realisation', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'title' => $place ] );
	$type  = get_term_by( 'slug', $demo[ $place ], 'type-mobilier' );
	$title = 0 === $i ? 'Cuisine et living en bois couleur brut' : sprintf( '%s sur mesure', html_entity_decode( $type->name ?? 'Mobilier' ) );
	$id    = $found ? $found[0] : wp_insert_post( [
		'post_type'   => 'realisation',
		'post_status' => 'publish',
		'post_date'   => gmdate( 'Y-m-d H:i:s', time() - $i * DAY_IN_SECONDS ), // listed in this order
	], true );
	if ( is_wp_error( $id ) ) {
		\WP_CLI::warning( $id );
		continue;
	}
	if ( ! $found ) {
		++$created;
		wp_set_object_terms( $id, $demo[ $place ], 'type-mobilier' );
		set_post_thumbnail( $id, $photo( $i ) );
	}
	if ( ! $found || get_the_title( $id ) === $place ) {
		wp_update_post( [ 'ID' => $id, 'post_title' => $title ] );
	}
	update_field( 'field_woodpro_realisation_place', $place, $id );
	update_field( 'field_woodpro_realisation_maker', 'WOODPRO', $id );
	update_field( 'field_woodpro_realisation_year', (string) ( 2025 - $i % 3 ), $id );
	update_field( 'field_woodpro_realisation_client', $i % 2 ? 'particulier' : 'professionnel', $id );
	$first = $first ?: $id;
}

// The first one: the design's blocks.
$p    = fn( string $text ) => "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->";
$h    = fn( string $text ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$text</h2>\n<!-- /wp:heading -->";
$list = fn( array $items ) => "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( fn( $item ) => "<!-- wp:list-item -->\n<li>$item</li>\n<!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->";
$text = 'Chaque intérieur a ses propres besoins, ses usages et son caractère. C’est pourquoi nous concevons du mobilier sur mesure qui s’intègre parfaitement à votre espace aujourd’hui et s’adapte à votre quotidien au fil du temps.';
$checks = [ 'Vous participez à la phase de conception', 'Nous fabriquons tout dans notre atelier', 'Nous installons l’ensemble chez vous, soigneusement.' ];
$block  = fn( string $name, array $attrs, string $inner = '' ) => sprintf( '<!-- wp:hm/%s %s %s', $name, wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), '' === $inner ? '/-->' : "-->\n$inner\n<!-- /wp:hm/$name -->" );
$content = implode( "\n\n", [
	$block( 'duo-text', [ 'kicker' => 'Étape 1', 'title' => 'Cuisine sur mesure' ], $p( 'Une réalisation pensée sur mesure, fabriquée par WOODPRO avec une attention particulière portée aux proportions, aux matières et aux détails. Cette zone restera volontairement courte afin de laisser la priorité aux images du projet.' ) ),
	$block( 'duo-images', [ 'images' => [ $photo( 1 ), $photo( 2 ) ] ] ),
	$block( 'gallery', [ 'images' => array_map( $photo, range( 3, 9 ) ), 'text' => 'Vous êtes particuliers, faites nous confiance' ] ),
	$block( 'duo-text-image', [ 'images' => [ $photo( 10 ) ], 'kicker' => 'Étape 2', 'disposition' => 'text_and_image', 'textValign' => 'center' ], $h( 'Salon sur mesure' ) . "\n" . $p( $text ) . "\n" . $list( $checks ) ),
	$block( 'duo-images', [ 'images' => [ $photo( 11 ), $photo( 12 ) ] ] ),
	$block( 'duo-text-image', [ 'images' => [ $photo( 13 ) ], 'kicker' => 'Service global', 'disposition' => 'text_and_image', 'textValign' => 'center' ], $h( 'Fabrication, placement et suivi de chantier' ) . "\n" . $p( $text ) . "\n" . $list( $checks ) ),
] );
wp_update_post( [ 'ID' => $first, 'post_content' => $content ] );

\WP_CLI::success( sprintf( '%d réalisations created, fields set (%d photos available). With blocks: %s', $created, count( $photos ), get_permalink( $first ) ) );
