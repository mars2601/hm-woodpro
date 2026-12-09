<?php
/**
 * Template Name: Furniture types
 * Template Post Type: page
 *
 * Every furniture type as a card (the réalisation card, inc/realisations.php type_card()) to its
 * réalisations: page header (the page title as upper title), the page content if any, the cards.
 * A type's image: Réalisations › Furniture types › the type, "Image".
 */

get_header();
$types = get_terms( [ 'taxonomy' => 'type-mobilier', 'hide_empty' => false ] );
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--realisations' ] ); ?>>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<header class="realisations-header">
			<div class="container container--small">
				<div class="intro" data-animate="fade-up">
					<p class="intro__kicker"><?php echo esc_html( mb_strtoupper( get_the_title() ) ); // the page's title, in capitals (inc/capitals.php) ?></p>
					<h1 class="realisations-header__title"><?php esc_html_e( 'Every space. Made to measure.', 'woodpro' ); ?></h1>
					<p class="realisations-header__text"><?php esc_html_e( 'Pick the type of furniture you are interested in.', 'woodpro' ); ?></p>
					<span class="intro__divider" aria-hidden="true"></span>
				</div>
			</div>
		</header>

		<?php the_content(); ?>
	<?php endwhile; ?>

	<div class="realisations realisations--types">
		<div class="container">
			<ul class="realisations__grid">
				<?php
				foreach ( is_wp_error( $types ) ? [] : $types as $type ) {
					Woodpro\type_card( $type );
				}
				?>
			</ul>
		</div>
	</div>
</main>

<?php
get_footer();
