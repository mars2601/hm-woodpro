<?php
/**
 * "Rencontrer WOODPRO" form (CF7) and its page ("Contact – steps" template, one card, no steps),
 * linked from the entry page's "Meet Woodpro" button. A child of the entry page when created.
 *
 *   wp @woodpro eval-file wp-content/themes/hm-woodpro/bin/meet-form.php
 *
 * Run again to reset the form template and its mail (same form, same page: found by their title /
 * slug; the page keeps its parent). Edit the questions in Contact › Rencontrer WOODPRO afterwards.
 */

namespace Woodpro\Bin;

if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
	\WP_CLI::error( 'Contact Form 7 must be active.' );
}

const MEET_TITLE = 'Rencontrer WOODPRO';
const MEET_SLUG  = 'rencontrer-woodpro';

$template = <<<'CF7'
<div class="form-step">
<div class="intro">
<p class="intro__kicker">Contact direct</p>
<h2 class="form-step__title">Organisons un premier échange</h2>
<p class="form-step__intro">Dites-nous comment vous joindre et indiquez les moments qui vous conviennent. Nous vous répondrons pour convenir d’un rendez-vous.</p>
</div>

<div class="fields-row">
<div class="field field--text">
<label class="field__label" for="meet-name">Nom et prénom</label>
[text* meet-name id:meet-name class:field__control autocomplete:name]
</div>
<div class="field field--email">
<label class="field__label" for="meet-email">Adresse e-mail</label>
[email* meet-email id:meet-email class:field__control autocomplete:email]
</div>
</div>

<div class="fields-row">
<div class="field field--tel">
<label class="field__label" for="meet-phone">Téléphone <span class="field__optional">(facultatif)</span></label>
[tel meet-phone id:meet-phone class:field__control autocomplete:tel]
</div>
<div class="field field--select" data-select="list">
<label class="field__label" for="meet-profile">Vous êtes</label>
[select meet-profile id:meet-profile class:field__control "Particulier" "Professionnel" "Architecte / designer"]
</div>
</div>

<div class="fields-row">
<div class="field field--date" data-min="today" data-days="1-5">
<label class="field__label" for="meet-day">Jour souhaité <span class="field__optional">(facultatif)</span></label>
[date meet-day id:meet-day class:field__control]
</div>
<div class="field field--select" data-select="list">
<label class="field__label" for="meet-moment">Moment préféré</label>
[select meet-moment id:meet-moment class:field__control "Sans préférence" "Matin" "Après-midi"]
</div>
</div>

<div class="field field--textarea">
<label class="field__label" for="meet-subject">Sujet de l’échange</label>
[textarea meet-subject id:meet-subject class:field__control placeholder "Votre projet ou les points que vous souhaitez aborder…"]
</div>

<div class="field field--checkbox">
[acceptance meet-consent]J’accepte que WOODPRO utilise ces informations pour répondre à ma demande.[/acceptance]
</div>
</div>

<div class="form-steps__nav">
<button type="submit" class="btn btn--primary wpcf7-submit has-spinner"><span class="btn__content"><span class="btn__label">Demander un rendez-vous</span><i data-icon="arrow-right"></i></span></button>
</div>
CF7;

$body = <<<'MAIL'
[meet-name] – [meet-profile]
[meet-email] – [meet-phone]

Jour souhaité : [meet-day]
Moment préféré : [meet-moment]

Sujet :
[meet-subject]

--
Formulaire « Rencontrer WOODPRO » envoyé depuis [_site_title] ([_url]).
MAIL;

// The form: found by its title, created from CF7's French template (messages) otherwise.
$existing = get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => MEET_TITLE, 'numberposts' => 1, 'fields' => 'ids' ] );
$form     = $existing ? \WPCF7_ContactForm::get_instance( $existing[0] ) : \WPCF7_ContactForm::get_template( [ 'locale' => 'fr_FR', 'title' => MEET_TITLE ] );
$form->set_properties( [
	'form' => $template,
	'mail' => array_merge( $form->prop( 'mail' ), [
		'subject'            => '[_site_title] Rencontrer WOODPRO – [meet-name]',
		'body'               => $body,
		'recipient'          => '[_site_admin_email]',
		'additional_headers' => 'Reply-To: [meet-email]',
		'use_html'           => 0,
		'exclude_blank'      => 1,
	] ),
] );
$form_id = $form->save();

// The entry page(s): "Meet Woodpro" links here; the first one is the new page's parent.
$entries = get_posts( [ 'post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => \Woodpro\CONTACT_ENTRY_TEMPLATE, 'numberposts' => -1, 'fields' => 'ids' ] );

// The page: found by its slug, wherever it is (its parent, set in the admin, is kept).
$page    = get_posts( [ 'post_type' => 'page', 'name' => MEET_SLUG, 'post_status' => 'any', 'numberposts' => 1 ] )[0] ?? null;
$page_id = wp_insert_post( [
	'ID'            => $page ? $page->ID : 0,
	'post_parent'   => $page ? $page->post_parent : ( $entries[0] ?? 0 ),
	'post_type'     => 'page',
	'post_status'   => 'publish',
	'post_title'    => MEET_TITLE,
	'post_name'     => MEET_SLUG,
	'post_content'  => sprintf( '<!-- wp:shortcode -->[contact-form-7 id="%d" title="%s"]<!-- /wp:shortcode -->', $form_id, MEET_TITLE ),
	'page_template' => \Woodpro\CONTACT_STEPS_TEMPLATE,
], true );
if ( is_wp_error( $page_id ) ) {
	\WP_CLI::error( $page_id );
}

foreach ( $entries as $entry ) {
	$link = \Woodpro\contact_entry_field( 'entry_meet_link', $entry );
	update_field( 'field_woodpro_entry_meet_link', [ 'url' => get_permalink( $page_id ), 'title' => $link['title'] ?? 'Prendre contact', 'target' => '' ], $entry );
}

\WP_CLI::success( sprintf( 'Form %d, page %d (%s), entry pages linked: %s.', $form_id, $page_id, get_permalink( $page_id ), $entries ? implode( ', ', $entries ) : 'none' ) );
