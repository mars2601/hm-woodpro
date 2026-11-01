/**
 * Vertical header: the middle menu Item (the 3rd of 5) sits at the centre, under the logo. The
 * Items are spread edge to edge (space-between), so with labels of different widths that Item is
 * off-centre; the last Item (the button) takes the difference: a margin before it (--nav-last-offset,
 * src/scss/3-components/_header.scss) changes the space it claims, and with it every gap, while it
 * stays on the right edge. Desktop only, where the menu is inline. Re-measured whenever the menu's
 * size changes (resize, fonts loading).
 */
export default function headerAlign( root = document ) {
	const list = root.querySelector( '.site-header--vertical .site-nav__list' );
	if ( ! list || ! ( 'ResizeObserver' in window ) ) {
		return;
	}
	const desktop = window.matchMedia( '(min-width: 1024px)' );

	const update = () => {
		const items = [ ...list.children ].filter( ( li ) => li.classList.contains( 'menu-item' ) );
		const middle = items[ Math.floor( ( items.length - 1 ) / 2 ) ];
		const last = items[ items.length - 1 ];
		if ( ! desktop.matches || items.length < 3 ) {
			last?.style.removeProperty( '--nav-last-offset' );
			return;
		}
		// space-between with n - 1 gaps: a margin e before the last Item shrinks each gap by e / (n - 1),
		// so the Item at index i moves by -i * e / (n - 1) (the middle of 5: -e / 2).
		const gaps = items.length - 1;
		const i = items.indexOf( middle );
		const offset = parseFloat( last.style.getPropertyValue( '--nav-last-offset' ) ) || 0;
		const l = list.getBoundingClientRect();
		const m = middle.getBoundingClientRect();
		const centre = m.left + m.width / 2 + ( i * offset ) / gaps; // where it would be without the margin
		const next = ( ( centre - ( l.left + l.width / 2 ) ) * gaps ) / i;
		last.style.setProperty( '--nav-last-offset', `${ Math.round( next ) }px` );
	};

	new window.ResizeObserver( update ).observe( list );
	desktop.addEventListener( 'change', update );
	update();
}
