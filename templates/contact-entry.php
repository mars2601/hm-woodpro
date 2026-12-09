<?php
/**
 * Template Name: Contact – entry
 * Template Post Type: page
 *
 * Start of the contact form: the page title, then two ways in, side by side (stacked on mobile):
 * "Configure my project" (steps) and "Meet Woodpro" (team), the same width, each with a photo on the
 * left and its content on the right. Fields and minimal header/footer:
 * inc/contact-entry.php. Blocks added in the editor come after the two cards.
 */

use function HM\Core\button;
use function Woodpro\contact_entry_field as field;

/**
 * The whole card as a link to its button's URL: an empty link over the card, under the button
 * (_contact-entry.scss). Hidden from screen readers and the keyboard: the button is the link.
 */
$cover = function ( mixed $link ): void {
	if ( empty( $link['url'] ) ) {
		return;
	}
	printf(
		'<a class="contact-door__cover" href="%s"%s tabindex="-1" aria-hidden="true"></a>',
		esc_url( $link['url'] ),
		'_blank' === ( $link['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : ''
	);
};

/** The card's button (ACF link field), with the arrow. */
$cta = function ( mixed $link ): void {
	if ( empty( $link['url'] ) ) {
		return;
	}
	button( [
		'label'  => ( $link['title'] ?? '' ) ?: __( 'Continue', 'woodpro' ),
		'href'   => $link['url'],
		'target' => $link['target'] ?? '',
		'icon'   => 'arrow-right',
		'pulse'  => true, // a light turning around the button
	] );
};

$steps = max( 0, min( 9, (int) field( 'entry_config_steps' ) ) );
$config_image = (int) field( 'entry_config_image' );
$image        = (int) field( 'entry_meet_image' );
$team  = array_slice( array_filter( array_map( 'intval', (array) field( 'entry_meet_team' ) ) ), 0, 4 );

get_header();
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--contact-entry' ] ); ?>>
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="contact-entry">
			<div class="container">
				<?php // Hyphenated words kept whole ("souhaitez-vous"): the balanced lines would break them. ?>
				<h1 class="h2 contact-entry__title" data-animate="fade-up"><?php echo preg_replace( '/[^\s<>]+-[^\s<>]+/u', '<span class="u-nowrap">$0</span>', wp_kses_post( get_the_title() ) ); // phpcs:ignore -- escaped. ?></h1>

				<div class="contact-entry__doors">
					<section class="contact-door contact-door--config<?php echo $config_image ? ' has-image' : ''; ?>" data-animate="fade-up">
						<?php if ( $config_image ) : ?>
							<div class="contact-door__image">
								<?php echo wp_get_attachment_image( $config_image, 'bp-xlarge_horizontal', false, [ 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 992px) 25vw, 100vw' ] ); ?>
							</div>
						<?php endif; ?>
						<div class="contact-door__body">
							<?php if ( $steps ) : ?>
								<ol class="contact-door__steps" aria-hidden="true">
									<?php for ( $i = 1; $i <= $steps; $i++ ) : ?>
										<li style="--step: <?php echo esc_attr( $i / $steps ); ?>; --i: <?php echo (int) $i - 1; ?>"><?php echo esc_html( $i ); ?></li>
									<?php endfor; ?>
									<li class="is-done" style="--i: <?php echo (int) $steps; ?>"><?php echo HM\Core\icon( 'check' ) ?: '✓'; // phpcs:ignore -- inline SVG. ?></li>
								</ol>
							<?php endif; ?>
							<h2 class="contact-door__title"><?php echo esc_html( field( 'entry_config_title' ) ); ?></h2>
							<div class="contact-door__text"><?php echo wp_kses_post( field( 'entry_config_text' ) ); ?></div>
							<div class="contact-door__actions"><?php $cta( field( 'entry_config_link' ) ); ?></div>
							<?php $cover( field( 'entry_config_link' ) ); ?>
						</div>
					</section>

					<section class="contact-door contact-door--meet<?php echo $image ? ' has-image' : ''; ?>" data-animate="fade-up">
						<?php if ( $image ) : ?>
							<div class="contact-door__image">
								<?php echo wp_get_attachment_image( $image, 'bp-xlarge_horizontal', false, [ 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 992px) 25vw, 100vw' ] ); ?>
							</div>
						<?php endif; ?>
						<div class="contact-door__body">
							<?php if ( $team ) : ?>
								<ul class="contact-door__team">
									<?php foreach ( $team as $i => $id ) : ?>
										<li style="--i: <?php echo (int) $i; ?>"><?php echo wp_get_attachment_image( $id, 'bp-medium_cropped_square', false, [ 'loading' => 'lazy', 'sizes' => '5.6rem' ] ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<h2 class="contact-door__title"><?php echo esc_html( field( 'entry_meet_title' ) ); ?></h2>
							<div class="contact-door__text"><?php echo wp_kses_post( field( 'entry_meet_text' ) ); ?></div>
							<div class="contact-door__actions"><?php $cta( field( 'entry_meet_link' ) ); ?></div>
							<?php $cover( field( 'entry_meet_link' ) ); ?>
						</div>
					</section>
				</div>
			</div>
		</div>

		<?php the_content(); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
