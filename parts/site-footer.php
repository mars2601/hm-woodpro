<?php
/**
 * Site footer: "Home" + its links + contact + legal, one column per top-level item of the Footer menu (its
 * sub-items are the links) for the first three, then the others one under the other in the 5th
 * column (FOOTER_COLUMNS: 5 of 20%), and the logo again as a big watermark cut by the bottom edge.
 * Overrides hm-starter's parts/site-footer.php (loaded by its footer.php, which also calls wp_footer()).
 * Minimal (Contact – entry template, Woodpro\minimal_chrome()): the big logo only, on a light background.
 * Left part: Appearance › Footer (ACF options page, inc/options.php). Colours: --footer-* tokens (src/scss/3-components/_footer.scss).
 *
 * The menu is read with wp_get_nav_menu_items(), not wp_nav_menu(): hm-core turns items with
 * sub-items into dropdowns in every wp_nav_menu().
 */

$logo_file = get_theme_file_path( 'assets/images/logo.svg' );
$logo      = is_readable( $logo_file ) ? file_get_contents( $logo_file ) : ''; // phpcs:ignore -- theme file.

$columns   = [];
$locations = get_nav_menu_locations();
$items     = ! empty( $locations['footer'] ) ? (array) wp_get_nav_menu_items( $locations['footer'] ) : [];
foreach ( $items as $item ) {
	if ( ! $item->menu_item_parent ) {
		$columns[ $item->ID ] = [ 'item' => $item, 'links' => [] ];
	} elseif ( isset( $columns[ $item->menu_item_parent ] ) ) {
		$columns[ $item->menu_item_parent ]['links'][] = $item;
	}
}

// First column: "Home" and the links of the Footer – Home menu (Appearance › Menus), else of the Sup
// menus (parts/site-header.php), top-level items only.
$menu_items = fn( string $location ): array => ! empty( $locations[ $location ] )
	? array_filter( (array) wp_get_nav_menu_items( $locations[ $location ] ), fn( $item ) => ! $item->menu_item_parent )
	: [];
$home_links = $menu_items( 'footer_home' ) ?: array_merge( $menu_items( 'top_left' ), $menu_items( 'top_right' ) );

use function Woodpro\footer_option;

// Home + 3 menu columns, then a last column with the other menu items stacked.
const FOOTER_COLUMNS = 5;
$columns = array_values( $columns );
$groups  = array_merge(
	array_map( fn( $column ) => [ $column ], array_slice( $columns, 0, FOOTER_COLUMNS - 2 ) ),
	count( $columns ) > FOOTER_COLUMNS - 2 ? [ array_slice( $columns, FOOTER_COLUMNS - 2 ) ] : []
);

$email       = (string) footer_option( 'footer_email' );
$phone       = (string) footer_option( 'footer_phone' );
$address     = (string) footer_option( 'footer_address' );
$legal_links = array_filter( array_column( (array) footer_option( 'footer_legal_links' ), 'link' ), fn( $link ) => ! empty( $link['url'] ) );
$credit_text = (string) footer_option( 'footer_credit_text' );
$credit_link = (array) footer_option( 'footer_credit_link' );

/** An ACF link field as <a>. */
$acf_link = fn( array $link ): string => sprintf(
	'<a href="%s"%s>%s</a>',
	esc_url( $link['url'] ),
	'_blank' === ( $link['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : '',
	esc_html( ( $link['title'] ?? '' ) ?: $link['url'] )
);

/** A menu item as a link, or as text when its URL is empty or "#". */
$item_link = function ( WP_Post $item, string $class ): string {
	$url = trim( (string) $item->url );
	if ( '' === $url || '#' === $url ) {
		return sprintf( '<span class="%s">%s</span>', esc_attr( $class ), esc_html( $item->title ) );
	}
	return sprintf(
		'<a class="%s" href="%s"%s>%s</a>',
		esc_attr( $class ),
		esc_url( $url ),
		'_blank' === $item->target ? ' target="_blank" rel="noopener"' : '',
		esc_html( $item->title )
	);
};
?>
<?php \Woodpro\cta(); // the call to action of every page (inc/cta.php) ?>
<?php $minimal = \Woodpro\minimal_chrome(); ?>
<footer class="site-footer<?php echo $minimal ? ' site-footer--minimal' : ''; ?>">
	<div class="container">
		<?php if ( ! $minimal ) : ?>
		<div class="site-footer__grid">
			<div class="site-footer__col site-footer__brand">
				<nav class="site-footer__menu" aria-label="<?php esc_attr_e( 'Home', 'woodpro' ); ?>">
					<div class="site-footer__head">
						<a class="site-footer__title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Home', 'footer column title, capitals as the others', 'woodpro' ); ?></a>
					</div>
					<?php if ( $home_links ) : ?>
						<ul class="site-footer__links">
							<?php foreach ( $home_links as $link ) : ?>
								<li><?php echo $item_link( $link, 'site-footer__link' ); // phpcs:ignore -- escaped in $item_link. ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</nav>

				<address class="site-footer__contact">
					<?php if ( $email ) : ?>
						<a class="site-footer__strong" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>
					<?php endif; ?>
					<?php if ( $phone ) : ?>
						<a class="site-footer__strong" href="tel:<?php echo esc_attr( preg_replace( [ '/\(0\)/', '/[^\d+]/' ], '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
					<?php if ( $address ) : ?>
						<p><?php echo nl2br( esc_html( $address ) ); ?></p>
					<?php endif; ?>
				</address>

				<div class="site-footer__legal">
					<?php if ( $legal_links ) : ?>
						<?php foreach ( $legal_links as $link ) : ?>
							<p><?php echo $acf_link( $link ); // phpcs:ignore -- escaped in $acf_link. ?></p>
						<?php endforeach; ?>
					<?php else : ?>
						<?php the_privacy_policy_link( '<p>', '</p>' ); ?>
					<?php endif; ?>
					<?php if ( $credit_text || ! empty( $credit_link['url'] ) ) : ?>
						<p>
							<?php echo esc_html( $credit_text ); ?>
							<?php echo ! empty( $credit_link['url'] ) ? $acf_link( $credit_link ) : ''; // phpcs:ignore -- escaped in $acf_link. ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<?php foreach ( $groups as $group ) : ?>
				<div class="site-footer__col<?php echo count( $group ) > 1 ? ' site-footer__col--stack' : ''; ?>">
					<?php foreach ( $group as $column ) : ?>
						<nav class="site-footer__menu" aria-label="<?php echo esc_attr( $column['item']->title ); ?>">
							<div class="site-footer__head">
								<?php echo $item_link( $column['item'], 'site-footer__title' ); // phpcs:ignore -- escaped in $item_link. ?>
							</div>
							<?php if ( $column['links'] ) : ?>
								<ul class="site-footer__links">
									<?php foreach ( $column['links'] as $link ) : ?>
										<li><?php echo $item_link( $link, 'site-footer__link' ); // phpcs:ignore -- escaped in $item_link. ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</nav>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<?php if ( $logo ) : ?>
			<div class="site-footer__watermark" aria-hidden="true"><?php echo $logo; // phpcs:ignore -- theme file. ?></div>
		<?php endif; ?>
	</div>
</footer>
