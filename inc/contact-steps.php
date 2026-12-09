<?php
/**
 * "Contact – steps" page template (templates/contact-steps.php): the contact form in steps, the
 * page after "Configure my project › Start" (inc/contact-entry.php). The form is a CF7 form in the
 * page content; demo form and page: bin/contact-steps-form.php.
 */

namespace Woodpro;

const CONTACT_STEPS_TEMPLATE = 'templates/contact-steps.php';

// Minimal header and footer, as on the entry page.
add_filter( 'woodpro/minimal_chrome', fn( bool $minimal ): bool => $minimal || is_page_template( CONTACT_STEPS_TEMPLATE ) );

// Team photos above the title (the "Meet Woodpro" page), as on the entry page's card.
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( [
		'key'      => 'group_woodpro_contact_steps',
		'title'    => __( 'Contact – steps', 'woodpro' ),
		'fields'   => [
			[
				'key'           => 'field_woodpro_steps_team',
				'name'          => 'steps_team',
				'label'         => __( 'Team photos', 'woodpro' ),
				'instructions'  => __( 'Small round portraits above the title (up to 4).', 'woodpro' ),
				'type'          => 'gallery',
				'return_format' => 'id',
				'max'           => 4,
			],
		],
		'location' => [
			[ [ 'param' => 'page_template', 'operator' => '==', 'value' => CONTACT_STEPS_TEMPLATE ] ],
		],
		'position' => 'side',
	] );
} );
