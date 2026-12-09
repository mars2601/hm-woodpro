<?php
/**
 * News: the posts page (Settings › Reading, "Actualités"), shown by home.php. Its blocks first (any
 * hm block: hero, text…), then the posts as cards (as hm/cards with "Content inside boxes", text on
 * the left): image, title, excerpt, button. 9 per page, "load more" (src/js/modules/list.js).
 * Without a hero block at the top, the page's title is shown above its blocks.
 *
 * A post (fields below, "Card" box in its sidebar) leads to its own page (single.php: title, then its
 * blocks) or to an external link (new tab, no page of its own: its URL goes to the link). The
 * button's label can be changed; the card's text is its Excerpt.
 */

namespace Woodpro;

const NEWS_PER_PAGE = 9;

add_action( 'pre_get_posts', function ( \WP_Query $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
		$query->set( 'posts_per_page', NEWS_PER_PAGE );
	}
} );

// WordPress opens an empty posts page in the classic editor (no editor at all): blocks there too.
add_filter( 'use_block_editor_for_post', function ( bool $use, \WP_Post $post ): bool {
	return $use || (int) get_option( 'page_for_posts' ) === $post->ID;
}, 10, 2 );

// A post's link (ACF, registered in code: nothing to import).
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_news',
		'title'    => __( 'Card', 'woodpro' ),
		'fields'   => [
			[
				'key'           => 'field_woodpro_news_link_type',
				'name'          => 'news_link_type',
				'label'         => __( 'Leads to', 'woodpro' ),
				'type'          => 'radio',
				'choices'       => [
					'page'     => __( 'Its own page (its blocks)', 'woodpro' ),
					'external' => __( 'An external link (no page)', 'woodpro' ),
				],
				'default_value' => 'page',
				'layout'        => 'vertical',
				'return_format' => 'value',
			],
			[
				'key'               => 'field_woodpro_news_url',
				'name'              => 'news_url',
				'label'             => __( 'Link', 'woodpro' ),
				'instructions'      => __( 'Opens in a new tab. Empty: the card has no button.', 'woodpro' ),
				'type'              => 'url',
				'conditional_logic' => [ [ [ 'field' => 'field_woodpro_news_link_type', 'operator' => '==', 'value' => 'external' ] ] ],
			],
			[
				'key'          => 'field_woodpro_news_button',
				'name'         => 'news_button',
				'label'        => __( 'Button', 'woodpro' ),
				'instructions' => __( 'The card\'s text is the Excerpt (below).', 'woodpro' ),
				'type'         => 'text',
				'placeholder'  => __( 'Read the article', 'woodpro' ),
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ] ],
		],
		'position' => 'side',
		'style'    => 'default',
	] );
} );

/**
 * Where a post's card leads: [ url, external ]. An external link without its URL: [ '', true ].
 *
 * @return array{0: string, 1: bool}
 */
function news_link( ?int $post_id = null ): array {
	$post_id = $post_id ?? get_the_ID();
	$field   = fn( string $name ) => function_exists( 'get_field' ) ? (string) get_field( $name, $post_id ) : '';
	return 'external' === $field( 'news_link_type' ) ? [ $field( 'news_url' ), true ] : [ (string) get_permalink( $post_id ), false ];
}

// An external post has no page: its URL goes to the link (or to the news when there's none).
add_action( 'template_redirect', function () {
	if ( ! is_singular( 'post' ) || is_preview() ) {
		return;
	}
	[ $url, $external ] = news_link( get_queried_object_id() );
	if ( $external ) {
		wp_redirect( $url ?: get_permalink( (int) get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); // phpcs:ignore WordPress.Security.SafeRedirect -- the editor's own link.
		exit;
	}
} );

/**
 * The page or post whose sidebar settings apply (header layout, top bar, call to action): the one
 * shown, the posts page on the news list, the Réalisations page on the projects list
 * (inc/realisations.php). 0 elsewhere.
 */
function settings_post_id(): int {
	if ( is_post_type_archive( 'realisation' ) || is_tax( 'type-mobilier' ) ) {
		return realisations_page()->ID ?? 0;
	}
	return is_singular() || ( is_home() && get_option( 'page_for_posts' ) ) ? get_queried_object_id() : 0;
}

/**
 * A page's blocks start with a hero (it holds the title): the posts page, the Réalisations page.
 */
function news_has_hero( \WP_Post $page ): bool {
	$first = array_values( array_filter( parse_blocks( $page->post_content ), fn( $block ) => null !== $block['blockName'] ) )[0] ?? null;
	return $first && in_array( $first['blockName'], [ 'hm/hero', 'hm/hero-media' ], true );
}

/**
 * Card of a post (hm-core's card partial, in a .cards__grid): its image, title, excerpt and button
 * (to its page, or its external link in a new tab, ↗).
 */
function news_card( ?int $post_id = null ): void {
	$post_id = $post_id ?? get_the_ID();
	$image   = (int) get_post_thumbnail_id( $post_id );
	$excerpt = get_the_excerpt( $post_id ); // its Excerpt field, or the start of its text
	$label   = function_exists( 'get_field' ) ? (string) get_field( 'news_button', $post_id ) : '';
	[ $url, $external ] = news_link( $post_id );
	?>
	<div class="card--wrapper grid-col-6-sm grid-col-4" data-animate="fade-up">
		<?php
		\HM\Core\partial( 'card', [
			'card'   => [
				// The whole card links too (behind its button).
				'link'    => $url ? [ 'url' => $url, 'title' => get_the_title( $post_id ), 'target' => $external ? '_blank' : '' ] : null,
				// The title with the text (not over the image's box, hm-core's card__header): on phones the
				// image is as tall as both (_news.scss).
				'content' => '<h2 class="h3">' . esc_html( get_the_title( $post_id ) ) . '</h2>' . ( $excerpt ? wpautop( esc_html( $excerpt ) ) : '' ),
				'buttons' => \HM\Core\link_rows( [ [
					'url'    => $url,
					'title'  => $label ?: __( 'Read the article', 'woodpro' ),
					'target' => $external ? '_blank' : '',
					'icon'   => $external ? 'external-link' : 'arrow-right',
				] ] ),
			],
			'images' => $image ? \HM\Core\filter_images_by_sizes( [ $image ], 'gallery' ) : [],
			'class'  => 'card--splash image_r_3_2',
		] );
		?>
	</div>
	<?php
}
