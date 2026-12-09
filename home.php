<?php
/**
 * News (the posts page, inc/news.php): its title (unless its blocks start with a hero), its blocks,
 * then the posts as cards, "load more" (src/js/modules/list.js).
 */

get_header();

$news_page = get_post( (int) get_option( 'page_for_posts' ) );
?>

<main<?php HM\Starter\main_attributes( [ 'class' => 'main main--news' ] ); ?>>
	<?php if ( $news_page ) : ?>
		<?php if ( ! Woodpro\news_has_hero( $news_page ) ) : ?>
			<header class="realisations-header">
				<div class="container container--small">
					<h1 class="realisations-header__title" data-animate="fade-up"><?php echo esc_html( get_the_title( $news_page ) ); ?></h1>
				</div>
			</header>
		<?php endif; ?>

		<?php
		// The page's blocks, as on any page (hm-core wraps loose core blocks by the post type).
		$GLOBALS['post'] = $news_page; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- reset below.
		setup_postdata( $news_page );
		the_content();
		wp_reset_postdata();
		?>
	<?php endif; ?>

	<div class="news flexi_content flexi_content--cards flexi_content--boxed flexi_content--align-left theme--none" data-list>
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="cards__grid">
					<div class="grid" data-list-grid>
						<?php
						while ( have_posts() ) :
							the_post();
							Woodpro\news_card();
						endwhile;
						?>
					</div>
				</div>
			<?php else : ?>
				<p class="news__empty"><?php esc_html_e( 'No news yet.', 'woodpro' ); ?></p>
			<?php endif; ?>

			<div class="news__more" data-list-more>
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
