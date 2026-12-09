<?php
/**
 * Réalisations: all (/realisations/) or one type (/type-de-mobilier/{slug}/, inc/realisations.php).
 * The Réalisations page's title and excerpt (unless its blocks start with a hero) and blocks, else a set title
 * and text; type filters, cards (9 per page), "load more" (src/js/modules/list.js).
 */

get_header();

$realisations_page = Woodpro\realisations_page();
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--realisations' ] ); ?>>
	<?php if ( $realisations_page ) : ?>
		<?php if ( ! Woodpro\news_has_hero( $realisations_page ) ) : ?>
			<header class="realisations-header">
				<div class="container container--small">
					<h1 class="realisations-header__title" data-animate="fade-up"><?php echo esc_html( get_the_title( $realisations_page ) ); ?></h1>
					<?php if ( has_excerpt( $realisations_page ) ) : ?>
						<p class="realisations-header__text" data-animate="fade-up"><?php echo esc_html( get_the_excerpt( $realisations_page ) ); ?></p>
					<?php endif; ?>
				</div>
			</header>
		<?php endif; ?>

		<?php
		// The page's blocks, as on any page (as home.php).
		$GLOBALS['post'] = $realisations_page; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- reset below.
		setup_postdata( $realisations_page );
		the_content();
		wp_reset_postdata();
		?>
	<?php else : ?>
		<header class="realisations-header">
			<div class="container container--small">
				<h1 class="realisations-header__title" data-animate="fade-up"><?php esc_html_e( 'Our completed projects.', 'woodpro' ); ?></h1>
				<p class="realisations-header__text" data-animate="fade-up"><?php esc_html_e( 'Browse WOODPRO projects by furniture type and by use.', 'woodpro' ); ?></p>
			</div>
		</header>
	<?php endif; ?>

	<?php
	// Links to these (filters, the menu's types) load the list in place: realisations.js.
	$paths = [ wp_parse_url( get_post_type_archive_link( 'realisation' ), PHP_URL_PATH ), '/' . get_taxonomy( 'type-mobilier' )->rewrite['slug'] . '/' ];
	?>
	<div class="realisations" data-list data-paths="<?php echo esc_attr( implode( ' ', $paths ) ); ?>">
		<div class="container container--small">
			<?php Woodpro\realisation_filters(); ?>
		</div>
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<ul class="realisations__grid" data-list-grid>
					<?php
					while ( have_posts() ) :
						the_post();
						Woodpro\realisation_card();
					endwhile;
					?>
				</ul>
			<?php else : ?>
				<p class="realisations__empty"><?php esc_html_e( 'No projects in this category yet.', 'woodpro' ); ?></p>
			<?php endif; ?>

			<div class="realisations__more" data-list-more>
				<?php if ( get_next_posts_link() ) : ?>
					<a class="btn btn--primary" href="<?php echo esc_url( get_next_posts_page_link() ); ?>" data-load-more>
						<span class="btn__content"><span class="btn__label"><?php esc_html_e( 'Load more', 'woodpro' ); ?></span></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
