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
