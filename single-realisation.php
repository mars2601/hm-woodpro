<?php
/**
 * One réalisation: hero (featured image, title over it), characteristics (inc/realisations.php),
 * the content (hm blocks: Text + text, Image + image, Gallery, Text & image…), other réalisations
 * (the list's cards, archive-realisation.php).
 */

get_header();
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--realisation' ] ); ?>>
	<?php
	while ( have_posts() ) :
		the_post();
		$specs = Woodpro\realisation_specs();
		?>
		<header class="realisation-hero">
			<?php // The image as wide as the home hero (.container--full); the title at the content's edges. ?>
			<div class="realisation-hero__media container--full" data-animate="fade">
				<?php the_post_thumbnail( 'full', [ 'sizes' => '100vw', 'fetchpriority' => 'high', 'loading' => 'eager' ] ); ?>
				<div class="realisation-hero__inner container">
					<p class="realisation-hero__kicker intro__kicker"><?php echo esc_html_x( 'Project', 'kicker above the title, in capitals', 'woodpro' ); ?></p>
					<h1 class="realisation-hero__title"><?php the_title(); ?></h1>
				</div>
			</div>

			<?php if ( $specs ) : ?>
				<div class="container">
					<dl class="realisation-specs" data-animate="fade-up">
						<?php foreach ( $specs as $label => $value ) : ?>
							<div class="realisation-specs__item">
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd><?php echo esc_html( $value ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</div>
			<?php endif; ?>
		</header>

		<div class="realisation-content">
			<?php the_content(); ?>
		</div>

		<?php $related = Woodpro\realisation_related(); ?>
		<?php if ( $related ) : ?>
			<section class="related-realisations" aria-labelledby="related-realisations-title">
				<div class="container">
					<h2 class="related-realisations__title" id="related-realisations-title" data-animate="fade-up"><?php esc_html_e( 'Other projects you may like', 'woodpro' ); ?></h2>
					<ul class="realisations__grid">
						<?php
						foreach ( $related as $related_id ) {
							Woodpro\realisation_card( $related_id );
						}
						?>
					</ul>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
