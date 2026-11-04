<?php
/**
 * Demo "Configurer mon projet" form (CF7 + CF7 Conditional Fields) and its page ("Contact – steps"
 * template), linked from the entry page's "Commencer" button. Every field type: boxed choices with
 * icons, radio, checkbox, select (list, search), one date, a period, several dates, text…
 *
 *   wp @woodpro eval-file wp-content/themes/hm-woodpro/bin/contact-steps-form.php
 *
 * Layout: .form-steps--side (steps on the left, with their titles); remove the class for the row of
 * circles over the card.
 *
 * Run again to reset the form template, its mail and conditions (same form, same page: found by
 * their titles / slug). Edit the questions in Contact › Configurer mon projet afterwards.
 */

namespace Woodpro\Bin;

if ( ! class_exists( 'WPCF7_ContactForm' ) || ! class_exists( 'CF7CF' ) ) {
	\WP_CLI::error( 'Contact Form 7 and CF7 Conditional Fields must be active.' );
}

const FORM_TITLE = 'Configurer mon projet';
const PAGE_SLUG  = 'configurer-mon-projet';

$template = <<<'CF7'
<div class="form-steps form-steps--side" data-status="Étape %1$s sur %2$s" data-end="Demande envoyée" data-keep-prev>

<div class="form-step" data-title="Votre projet">
<h2 class="form-step__title">Votre projet</h2>
<p class="form-step__intro">Quel type d’espace souhaitez-vous aménager ?</p>

<fieldset class="field field--radio field--boxed" data-icons="office,shop,horeca,home">
<legend class="field__label">Type d’espace</legend>
[radio project-type use_label_element "Bureaux" "Commerce" "Horeca" "Résidentiel"]
</fieldset>

<div class="fields-row">
<div class="field field--select" data-select="list">
<label class="field__label" for="surface">Surface approximative</label>
[select* surface id:surface class:field__control first_as_label "Choisir…" "Moins de 50 m²" "50 à 150 m²" "150 à 500 m²" "Plus de 500 m²"]
</div>
<div class="field field--number">
<label class="field__label" for="workstations">Nombre de postes de travail</label>
[number workstations id:workstations class:field__control min:0 placeholder "Ex. 12"]
</div>
</div>
</div>

<div class="form-step" data-title="Vos besoins">
<h2 class="form-step__title">Vos besoins</h2>
<p class="form-step__intro">Plusieurs choix possibles.</p>

<fieldset class="field field--checkbox field--boxed" data-icons="chair,layout,kitchen,storage">
<legend class="field__label">Que devons-nous réaliser ?</legend>
[checkbox* needs use_label_element "Mobilier sur mesure" "Agencement complet" "Cuisine" "Rangements"]
</fieldset>

<fieldset class="field field--checkbox">
<legend class="field__label">Services souhaités</legend>
[checkbox services use_label_element "Conception 3D" "Livraison" "Montage et pose" "Démontage de l’existant"]
</fieldset>

<div class="field field--textarea">
<label class="field__label" for="description">Décrivez votre projet</label>
[textarea description id:description class:field__control placeholder "Style, matériaux, contraintes…"]
</div>
</div>

<div class="form-step" data-title="Planning">
<h2 class="form-step__title">Planning</h2>
<p class="form-step__intro">Pour quand souhaitez-vous que le projet soit réalisé ?</p>

<fieldset class="field field--radio">
<legend class="field__label">Avez-vous une échéance ?</legend>
[radio timing use_label_element "Une date précise" "Une période" "Pas encore"]
</fieldset>

[group timing-date]
<div class="field field--date" data-min="today" data-days="1-5">
<label class="field__label" for="start-date">Date souhaitée</label>
[date* start-date id:start-date class:field__control]
<p class="field__help">Du lundi au vendredi.</p>
</div>
[/group]

[group timing-period]
<div class="field field--date" data-mode="range" data-months="2" data-min="today">
<label class="field__label" for="period">Période souhaitée</label>
[text* period id:period class:field__control placeholder "Choisir les dates"]
</div>
[/group]

<div class="field field--select" data-select="list">
<label class="field__label" for="budget">Budget indicatif</label>
[select budget id:budget class:field__control first_as_label "Choisir…" "Moins de 10 000 €" "10 000 à 50 000 €" "50 000 à 150 000 €" "Plus de 150 000 €" "Je ne sais pas encore"]
</div>

<div class="field field--date" data-mode="multiple" data-min="today" data-days="1-5">
<label class="field__label" for="visit-dates">Vos disponibilités pour une première rencontre</label>
[text visit-dates id:visit-dates class:field__control]
<p class="field__help">Choisissez un ou plusieurs jours.</p>
</div>
</div>

<div class="form-step" data-title="Lieu du projet">
<h2 class="form-step__title">Lieu du projet</h2>

<div class="field field--text">
<label class="field__label" for="address">Adresse</label>
[text address id:address class:field__control autocomplete:street-address]
</div>

<div class="fields-row">
<div class="field field--text">
<label class="field__label" for="postcode">Code postal</label>
[text* postcode id:postcode class:field__control autocomplete:postal-code]
</div>
<div class="field field--text">
<label class="field__label" for="city">Localité</label>
[text* city id:city class:field__control autocomplete:address-level2]
</div>
</div>

<div class="field field--select" data-select="search">
<label class="field__label" for="country">Pays</label>
[select* country id:country class:field__control "Belgique" "France" "Luxembourg" "Pays-Bas" "Allemagne" "Suisse" "Autre"]
</div>
</div>

<div class="form-step" data-title="Vos coordonnées">
<h2 class="form-step__title">Vos coordonnées</h2>
<p class="form-step__intro">Nous revenons vers vous sous 48 heures ouvrables.</p>

<div class="fields-row">
<div class="field field--text">
<label class="field__label" for="first-name">Prénom</label>
[text* first-name id:first-name class:field__control autocomplete:given-name]
</div>
<div class="field field--text">
<label class="field__label" for="last-name">Nom</label>
[text* last-name id:last-name class:field__control autocomplete:family-name]
</div>
</div>

<div class="field field--text">
<label class="field__label" for="company">Société</label>
[text company id:company class:field__control autocomplete:organization]
</div>

<div class="fields-row">
<div class="field field--email">
<label class="field__label" for="email">E-mail</label>
[email* email id:email class:field__control autocomplete:email]
</div>
<div class="field field--tel">
<label class="field__label" for="phone">Téléphone</label>
[tel phone id:phone class:field__control autocomplete:tel]
</div>
</div>

<div class="field field--checkbox">
[acceptance consent]J’accepte que WOODPRO utilise ces informations pour répondre à ma demande.[/acceptance]
</div>
</div>

<div class="form-steps__nav">
<button type="button" class="btn btn--transparent" data-step-prev><span class="btn__content"><i data-icon="chevron-left"></i><span class="btn__label">Retour</span></span></button>
<button type="button" class="btn btn--primary" data-step-next><span class="btn__content"><span class="btn__label">Continuer</span><i data-icon="arrow-right"></i></span></button>
<button type="submit" class="btn btn--primary wpcf7-submit has-spinner"><span class="btn__content"><span class="btn__label">Envoyer ma demande</span><i data-icon="arrow-right"></i></span></button>
</div>

</div>
CF7;

$body = <<<'MAIL'
Type d’espace : [project-type]
Surface : [surface]
Postes de travail : [workstations]

Besoins : [needs]
Services : [services]
Description :
[description]

Échéance : [timing]
[timing-date]Date souhaitée : [start-date][/timing-date]
[timing-period]Période souhaitée : [period][/timing-period]
Budget : [budget]
Disponibilités : [visit-dates]

Adresse : [address], [postcode] [city], [country]

[first-name] [last-name] – [company]
[email] – [phone]

--
Formulaire « Configurer mon projet » envoyé depuis [_site_title] ([_url]).
MAIL;

// The form: found by its title, created from CF7's French template (messages) otherwise.
$existing = get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => FORM_TITLE, 'numberposts' => 1, 'fields' => 'ids' ] );
$form     = $existing ? \WPCF7_ContactForm::get_instance( $existing[0] ) : \WPCF7_ContactForm::get_template( [ 'locale' => 'fr_FR', 'title' => FORM_TITLE ] );
$mail     = $form->prop( 'mail' );
$form->set_properties( [
	'form' => $template,
	'mail' => array_merge( $mail, [
		'subject'            => '[_site_title] Configurer mon projet – [first-name] [last-name]',
		'body'               => $body,
		'recipient'          => '[_site_admin_email]',
		'additional_headers' => 'Reply-To: [email]',
		'use_html'           => 0,
		'exclude_blank'      => 1,
	] ),
] );
$form_id = $form->save();

\CF7CF::setConditions( $form_id, [
	[ 'then_field' => 'timing-date', 'and_rules' => [ [ 'if_field' => 'timing', 'operator' => 'equals', 'if_value' => 'Une date précise' ] ] ],
	[ 'then_field' => 'timing-period', 'and_rules' => [ [ 'if_field' => 'timing', 'operator' => 'equals', 'if_value' => 'Une période' ] ] ],
] );

// The page: found by its slug, wherever it is (its parent, set in the admin, is kept).
$page    = get_posts( [ 'post_type' => 'page', 'name' => PAGE_SLUG, 'post_status' => 'any', 'numberposts' => 1 ] )[0] ?? null;
$page_id = wp_insert_post( [
	'ID'            => $page ? $page->ID : 0,
	'post_parent'   => $page ? $page->post_parent : 0,
	'post_type'     => 'page',
	'post_status'   => 'publish',
	'post_title'    => FORM_TITLE,
	'post_name'     => PAGE_SLUG,
	'post_content'  => sprintf( '<!-- wp:shortcode -->[contact-form-7 id="%d" title="%s"]<!-- /wp:shortcode -->', $form_id, FORM_TITLE ),
	'page_template' => \Woodpro\CONTACT_STEPS_TEMPLATE,
], true );
if ( is_wp_error( $page_id ) ) {
	\WP_CLI::error( $page_id );
}

// "Commencer" on the entry page(s) → this page.
$entries = get_posts( [ 'post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => \Woodpro\CONTACT_ENTRY_TEMPLATE, 'numberposts' => -1, 'fields' => 'ids' ] );
foreach ( $entries as $entry ) {
	$link = \Woodpro\contact_entry_field( 'entry_config_link', $entry );
	update_field( 'field_woodpro_entry_config_link', [ 'url' => get_permalink( $page_id ), 'title' => $link['title'] ?? 'Commencer', 'target' => '' ], $entry );
}

\WP_CLI::success( sprintf( 'Form %d, page %d (%s), entry pages linked: %s.', $form_id, $page_id, get_permalink( $page_id ), $entries ? implode( ', ', $entries ) : 'none' ) );
