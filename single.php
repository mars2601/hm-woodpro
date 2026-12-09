<?php
/**
 * One news post (inc/news.php; one with an external link has no page): its date and title on the
 * news page's grey band, then its blocks (any hm block, as on a page).
 */

get_header();
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--post' ] ); ?>>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="realisations-header">
			<div class="container container--small" data-animate="fade-up">
				<p class="realisations-header__kicker intro__kicker"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( mb_strtoupper( get_the_date() ) ); // in capitals, as the kickers (inc/capitals.php) ?></time></p>
				<h1 class="realisations-header__title"><?php the_title(); ?></h1>
			</div>
		</header>
		<?php
		the_content();
	endwhile;
	?>
</main>

<?php
get_footer();
