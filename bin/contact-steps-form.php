<?php
/**
 * "Configurer mon projet" form (CF7 + CF7 Conditional Fields) and its page ("Contact – steps"
 * template), linked from the entry page's "Commencer" button. The steps follow the profile chosen
 * first (WOODPRO_Form prototype): Particulier (project, progress, space, wishes, budget & delay),
 * Architecte & professionnel (need, file, place & delay), Menuisier & agenceur (need, service,
 * file, place & delay); then the contact details and a summary for everyone.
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

<div class="form-step" data-title="Vous êtes">
<p class="form-step__kicker">01 — PROFIL</p>
<h2 class="form-step__title">Vous êtes ?</h2>
<p class="form-step__intro">Votre réponse adapte immédiatement la suite du parcours.</p>
<fieldset class="field field--radio field--boxed field--wide">
<legend class="field__label">Profil</legend>
[radio profile use_label_element "Particulier" "Architecte & professionnel" "Menuisier & agenceur"]
<p class="field__help">1 clic : choisir · double clic : choisir et continuer</p>
</fieldset>
</div>

[group particulier]
<div class="form-step" data-title="Votre projet">
<p class="form-step__kicker">02 — PROJET</p>
<h2 class="form-step__title">Quel est votre projet ?</h2>
<p class="form-step__intro">Plusieurs choix possibles.</p>
<fieldset class="field field--checkbox field--boxed">
<legend class="field__label">Type de mobilier</legend>
[checkbox project-types use_label_element "Cuisine" "Dressing & placard" "Chambre" "Meuble TV & foyer" "Séjour" "Salle de bain" "Bureau" "Commerce & Horeca" "Collectivité & Santé" "Signature"]
<p class="field__help">1 clic : choisir · double clic : choisir et continuer</p>
</fieldset>
</div>

<div class="form-step" data-title="Où en êtes-vous ?">
<p class="form-step__kicker">03 — AVANCEMENT</p>
<h2 class="form-step__title">Où en êtes-vous ?</h2>
<p class="form-step__intro">Choisissez ce qui vous correspond.</p>
<fieldset class="field field--radio field--boxed field--wide">
<legend class="field__label">Avancement</legend>
[radio progress use_label_element "J’ai une idée" "J’ai des inspirations" "Mon projet est déjà défini"]
<p class="field__help">1 clic : choisir · double clic : choisir et continuer</p>
</fieldset>
</div>

<div class="form-step" data-title="Votre espace">
<p class="form-step__kicker">04 — ESPACE</p>
<h2 class="form-step__title">Que pouvez-vous nous montrer ?</h2>
<p class="form-step__intro">Ajoutez ce que vous avez.</p>
<div class="field field--file">
<label class="field__label" for="photos">Photos, plans, croquis ou PDF</label>
[file photos id:photos class:field__control limit:10mb filetypes:jpg|jpeg|png|heic|webp|pdf]
<p class="field__help">Photos · Plans · Croquis · PDF</p>
</div>
<div class="field field--text">
<label class="field__label" for="dimensions">Dimensions — facultatif</label>
[text dimensions id:dimensions class:field__control placeholder "Ex. largeur 3,20 m"]
</div>
</div>

<div class="form-step" data-title="Vos attentes">
<p class="form-step__kicker">05 — VOS ATTENTES</p>
<h2 class="form-step__title">Que souhaitez-vous ?</h2>
<p class="form-step__intro">Donnez-nous simplement la direction.</p>
<div class="field field--textarea">
<label class="field__label" for="idea">Votre idée</label>
[textarea idea id:idea class:field__control placeholder "Ex. meuble TV épuré, beaucoup de rangement fermé, bois clair..."]
</div>
<fieldset class="field field--checkbox">
<legend class="field__label">Style</legend>
[checkbox style use_label_element "Épuré" "Chaleureux" "Contemporain" "Je ne sais pas"]
</fieldset>
<fieldset class="field field--checkbox">
<legend class="field__label">Priorité</legend>
[checkbox priority use_label_element "Rangement" "Esthétique" "Fonctionnalité" "À définir ensemble"]
</fieldset>
</div>

<div class="form-step" data-title="Budget & délai">
<p class="form-step__kicker">06 — BUDGET & DÉLAI</p>
<h2 class="form-step__title">Quelques repères.</h2>
<p class="form-step__intro">Facultatif.</p>
<div class="field field--range" data-none="Pas d’idée" data-over="40000" data-over-label="+ de 40 000 €" data-unit=" €">
<label class="field__label" for="budget">Budget envisagé</label>
<p class="field__output" aria-hidden="true">Pas d’idée</p>
[range budget id:budget class:field__control min:0 max:40500 step:500 "0"]
<div class="field__scale" aria-hidden="true"><span>Pas d’idée</span><span>10 000 €</span><span>20 000 €</span><span>30 000 €</span><span>+ 40 000 €</span></div>
</div>
<div class="field field--select" data-select="list">
<label class="field__label" for="delay">Délai souhaité</label>
[select delay id:delay class:field__control "À définir" "Dès que possible" "3–6 mois" "6–12 mois" "Plus tard"]
</div>
</div>
[/group]

[group pro]
<div class="form-step" data-title="Votre besoin">
<p class="form-step__kicker">02 — BESOIN</p>
<h2 class="form-step__title">De quoi avez-vous besoin ?</h2>
<p class="form-step__intro">Que devons-nous prendre en charge ?</p>
<fieldset class="field field--checkbox field--boxed">
<legend class="field__label">Besoin</legend>
[checkbox pro-needs use_label_element "Étude technique" "Fabrication" "Placement"]
<p class="field__help">1 clic : choisir · double clic : choisir et continuer</p>
</fieldset>
</div>
[/group]

[group menuisier]
<div class="form-step" data-title="Votre besoin">
<p class="form-step__kicker">02 — BESOIN</p>
<h2 class="form-step__title">Votre projet est-il déjà défini ?</h2>
<p class="form-step__intro">Choisissez la situation actuelle.</p>
<fieldset class="field field--radio field--boxed field--wide">
<legend class="field__label">Situation</legend>
[radio defined use_label_element "Oui, j’ai mes plans" "Non, le projet doit encore être cadré"]
<p class="field__help">1 clic : choisir · double clic : choisir et continuer</p>
</fieldset>
</div>

<div class="form-step" data-title="Prestation">
<p class="form-step__kicker">03 — PRESTATION</p>
<h2 class="form-step__title">Que souhaitez-vous nous confier ?</h2>
<p class="form-step__intro">Plusieurs choix possibles.</p>
<fieldset class="field field--checkbox field--boxed">
<legend class="field__label">Prestation</legend>
[checkbox service use_label_element "Étude technique" "Fabrication" "Placement" "Éléments usinés" "Prêt à assembler" "Mobilier assemblé"]
<p class="field__help">1 clic : choisir · double clic : choisir et continuer</p>
</fieldset>
</div>
[/group]

[group project-file]
<div class="form-step" data-title="Votre dossier">
<p class="form-step__kicker">DOSSIER</p>
<h2 class="form-step__title">Transmettez vos documents.</h2>
<p class="form-step__intro">Plans, PDF, visuels ou cahier des charges.</p>
<div class="field field--file">
<label class="field__label" for="documents">Vos documents</label>
[file documents id:documents class:field__control limit:10mb filetypes:pdf|jpg|jpeg|png|webp|dwg|dxf|zip]
</div>
</div>

<div class="form-step" data-title="Délai & localisation">
<p class="form-step__kicker">PROJET</p>
<h2 class="form-step__title">Où et quand ?</h2>
<p class="form-step__intro">Pour situer le projet.</p>
<div class="field field--text">
<label class="field__label" for="city">Localité</label>
[text city id:city class:field__control autocomplete:address-level2 placeholder "Ville / chantier"]
</div>
<div class="field field--select" data-select="list">
<label class="field__label" for="delay-project">Délai</label>
[select delay-project id:delay-project class:field__control "À définir" "< 1 mois" "1–3 mois" "3–6 mois" "> 6 mois"]
</div>
</div>
[/group]

<div class="form-step" data-title="Vos coordonnées">
<p class="form-step__kicker">COORDONNÉES</p>
<h2 class="form-step__title">Comment pouvons-nous vous recontacter ?</h2>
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
</div>

<div class="form-step" data-title="Récapitulatif">
<div class="form-summary">
<p class="form-step__kicker">RÉCAPITULATIF</p>
<h2 class="form-step__title">Votre demande est prête.</h2>
<dl class="form-summary__list">
<div><dt>PROFIL</dt><dd data-summary="profile"></dd></div>
<div><dt>PROJET</dt><dd data-summary="project-types,pro-needs,service" data-empty="Informations renseignées"></dd></div>
<div><dt>DOCUMENTS</dt><dd data-summary="photos,documents" data-empty="Aucun fichier"></dd></div>
<div><dt>DÉLAI</dt><dd data-summary="delay,delay-project" data-empty="À définir"></dd></div>
</dl>
<p class="form-summary__note">Envoi direct à notre équipe.</p>
</div>
<div class="field field--checkbox form-summary__consent">
[acceptance consent]J’accepte que WOODPRO utilise ces informations pour répondre à ma demande.[/acceptance]
</div>
</div>

<div class="form-steps__nav">
<button type="button" class="btn btn--transparent" data-step-prev><span class="btn__content"><i data-icon="chevron-left"></i><span class="btn__label">RETOUR</span></span></button>
<button type="button" class="btn btn--primary" data-step-next><span class="btn__content"><span class="btn__label">CONTINUER</span><i data-icon="arrow-right"></i></span></button>
<button type="submit" class="btn btn--primary wpcf7-submit has-spinner"><span class="btn__content"><span class="btn__label">ENVOYER À WOODPRO</span><i data-icon="arrow-right"></i></span></button>
</div>

</div>
CF7;

$body = <<<'MAIL'
<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;color:#111;max-width:640px">
<p style="margin:0 0 4px;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#6f6f6a">Configurer mon projet</p>
<h1 style="margin:0 0 20px;font-size:24px">Nouvelle demande de [first-name] [last-name]</h1>

<table cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse">
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a;width:38%">Profil</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;font-weight:bold">[profile]</td></tr>
[particulier]
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Type de mobilier</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[project-types]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Avancement</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[progress]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Dimensions</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[dimensions]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Son idée</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[idea]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Style</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[style]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Priorité</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[priority]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Budget envisagé</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[budget] € (0 = pas d’idée)</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Délai souhaité</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[delay]</td></tr>
[/particulier]
[pro]
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Besoin</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[pro-needs]</td></tr>
[/pro]
[menuisier]
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Projet défini</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[defined]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Prestation</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[service]</td></tr>
[/menuisier]
[project-file]
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Localité</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[city]</td></tr>
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Délai</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[delay-project]</td></tr>
[/project-file]
<tr><td style="padding:8px 0;border-bottom:1px solid #e4e4e0;color:#6f6f6a">Documents</td><td style="padding:8px 0;border-bottom:1px solid #e4e4e0">[photos][documents] (en pièce jointe)</td></tr>
</table>

<h2 style="margin:28px 0 8px;font-size:17px">Coordonnées</h2>
<p style="margin:0">[first-name] [last-name]<br><a href="mailto:[email]" style="color:#111">[email]</a><br>[phone]</p>

<p style="margin:28px 0 0;font-size:12px;color:#6f6f6a">Répondez directement à cet e-mail pour écrire à [first-name].<br>Envoyé depuis [_site_title] ([_url]).</p>
</div>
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
		'use_html'           => 1,
		'exclude_blank'      => 1, // the rows left empty are dropped
		'attachments'        => "[photos]\n[documents]",
	] ),
] );
$form_id = $form->save();

// The steps of each profile; the file and the place for both kinds of professionals.
$if_profile = fn( string $group, string $profile ) => [ 'then_field' => $group, 'and_rules' => [ [ 'if_field' => 'profile', 'operator' => 'equals', 'if_value' => $profile ] ] ];
\CF7CF::setConditions( $form_id, [
	$if_profile( 'particulier', 'Particulier' ),
	$if_profile( 'pro', 'Architecte & professionnel' ),
	$if_profile( 'menuisier', 'Menuisier & agenceur' ),
	$if_profile( 'project-file', 'Architecte & professionnel' ),
	$if_profile( 'project-file', 'Menuisier & agenceur' ),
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
