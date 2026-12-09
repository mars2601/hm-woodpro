<?php
/**
 * "Contact – entry" page template (templates/contact-entry.php): the start of the contact form,
 * two ways in ("Configure my project" with its steps, "Meet Woodpro" with a photo and the team).
 * Fields: below (ACF, shown on pages using the template). Title: the page title.
 * The page has the minimal chrome: header with a back button and the logo only (top bar kept),
 * footer with the big logo only (minimal_chrome(), parts/site-header.php, parts/site-footer.php).
 */

namespace Woodpro;

const CONTACT_ENTRY_TEMPLATE = 'templates/contact-entry.php';

/**
 * Minimal header and footer on this page. Other templates can turn it on with the filter.
 */
function minimal_chrome(): bool {
	return (bool) apply_filters( 'woodpro/minimal_chrome', is_page_template( CONTACT_ENTRY_TEMPLATE ) );
}

/**
 * A field of the page, or its default until it has been filled. A field saved empty stays empty.
 */
function contact_entry_field( string $name, ?int $post_id = null ): mixed {
	$defaults = [
		'entry_config_image' => 0,
		'entry_config_steps' => 5,
		'entry_config_title' => 'Configurer mon projet',
		'entry_config_text'  => '<p>Nous permettre de comprendre votre besoin et préparer votre demande efficacement en répondant à <strong>notre questionnaire en quelques étapes clés.</strong></p>',
		'entry_config_link'  => [ 'url' => '#', 'title' => 'Commencer', 'target' => '' ],
		'entry_meet_image'   => 0,
		'entry_meet_team'    => [],
		'entry_meet_title'   => 'Rencontrer WOODPRO',
		'entry_meet_text'    => '<p>Entrez directement en <strong>contact avec notre équipe commerciale</strong> qui se fera un plaisir de vous répondre au mieux à votre demande.</p>',
		'entry_meet_link'    => [ 'url' => '#', 'title' => 'Prendre contact', 'target' => '' ],
	];
	$value = function_exists( 'get_field' ) ? get_field( $name, $post_id ?? get_queried_object_id() ) : null;
	return $value ?? ( $defaults[ $name ] ?? null );
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$text = fn( string $key, string $label ) => [
		'key'          => "field_woodpro_$key",
		'name'         => $key,
		'label'        => $label,
		'type'         => 'wysiwyg',
		'tabs'         => 'visual',
		'toolbar'      => 'basic',
		'media_upload' => 0,
		'delay'        => 1, // TinyMCE on the first click: the block editor moves the box after load (blank editor otherwise)
	];
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_contact_entry',
		'title'    => __( 'Contact – entry', 'woodpro' ),
		'fields'   => [
			[
				'key'   => 'field_woodpro_entry_tab_config',
				'label' => __( 'Configure my project', 'woodpro' ),
				'type'  => 'tab',
			],
			[
				'key'           => 'field_woodpro_entry_config_image',
				'name'          => 'entry_config_image',
				'label'         => __( 'Image', 'woodpro' ),
				'instructions'  => __( 'Left part of the card (portrait).', 'woodpro' ),
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			],
			[
				'key'           => 'field_woodpro_entry_config_steps',
				'name'          => 'entry_config_steps',
				'label'         => __( 'Number of steps', 'woodpro' ),
				'instructions'  => __( 'Numbered circles before the check mark.', 'woodpro' ),
				'type'          => 'number',
				'min'           => 0,
				'max'           => 9,
				'default_value' => 5,
			],
			[
				'key'           => 'field_woodpro_entry_config_title',
				'name'          => 'entry_config_title',
				'label'         => __( 'Title', 'woodpro' ),
				'type'          => 'text',
				'default_value' => 'Configurer mon projet',
			],
			$text( 'entry_config_text', __( 'Text', 'woodpro' ) ),
			[
				'key'   => 'field_woodpro_entry_config_link',
				'name'  => 'entry_config_link',
				'label' => __( 'Button', 'woodpro' ),
				'type'  => 'link',
			],
			[
				'key'   => 'field_woodpro_entry_tab_meet',
				'label' => __( 'Meet Woodpro', 'woodpro' ),
				'type'  => 'tab',
			],
			[
				'key'           => 'field_woodpro_entry_meet_image',
				'name'          => 'entry_meet_image',
				'label'         => __( 'Image', 'woodpro' ),
				'instructions'  => __( 'Left part of the card (portrait).', 'woodpro' ),
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			],
			[
				'key'           => 'field_woodpro_entry_meet_team',
				'name'          => 'entry_meet_team',
				'label'         => __( 'Team photos', 'woodpro' ),
				'instructions'  => __( 'Small round portraits above the title (up to 4).', 'woodpro' ),
				'type'          => 'gallery',
				'return_format' => 'id',
				'max'           => 4,
			],
			[
				'key'           => 'field_woodpro_entry_meet_title',
				'name'          => 'entry_meet_title',
				'label'         => __( 'Title', 'woodpro' ),
				'type'          => 'text',
				'default_value' => 'Rencontrer WOODPRO',
			],
			$text( 'entry_meet_text', __( 'Text', 'woodpro' ) ),
			[
				'key'   => 'field_woodpro_entry_meet_link',
				'name'  => 'entry_meet_link',
				'label' => __( 'Button', 'woodpro' ),
				'type'  => 'link',
			],
		],
		'location' => [
			[ [ 'param' => 'page_template', 'operator' => '==', 'value' => CONTACT_ENTRY_TEMPLATE ] ],
		],
		'position' => 'normal',
		'style'    => 'default',
	] );
} );
