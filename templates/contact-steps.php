<?php
/**
 * Template Name: Contact – steps
 * Template Post Type: page
 *
 * The contact form in steps ("Configure my project › Start" on the entry page): the page title,
 * then the page content, a CF7 form built with .form-steps (hm-core src/fields/steps.js).
 * Forms and pages: bin/contact-steps-form.php (in steps), bin/meet-form.php (one card). Minimal header and footer: inc/contact-steps.php.
 */

// The form is the whole content: not wrapped in a Paragraph block (hm-core, loose blocks).
remove_filter( 'the_content', [ HM\Core\Blocks::class, 'wrap_loose_blocks' ], 8 );

// Team photos above the title (inc/contact-steps.php), as on the entry page's card.
$team = function_exists( 'get_field' ) ? array_slice( array_filter( array_map( 'intval', (array) get_field( 'steps_team' ) ) ), 0, 4 ) : [];

get_header();
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--contact-steps' ] ); ?>>
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="contact-steps">
			<div class="container container--small">
				<?php if ( $team ) : ?>
					<ul class="contact-door__team contact-steps__team" data-animate="fade-up">
						<?php foreach ( $team as $id ) : ?>
							<li><?php echo wp_get_attachment_image( $id, 'bp-medium_cropped_square', false, [ 'loading' => 'lazy', 'sizes' => '5.2rem' ] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<h1 class="h2 contact-steps__title" data-animate="fade-up"><?php the_title(); ?></h1>
				<div class="contact-steps__form" data-animate="fade-up">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
