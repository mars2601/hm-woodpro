/**
 * Header while scrolling:
 * - .is-scrolled once the page has left the top (the top bar is then out of view), so the CSS can
 *   make it lower. Two thresholds (on further down than off), so a header that gets lower can't
 *   pull the page back over the line and flicker.
 * - .is-hidden once the footer takes FOOTER_SHARE of the window's height (its visible part): the
 *   header slides away, back as soon as the footer goes down again. Not while the mobile menu is
 *   open.
 * Styles: src/scss/3-components/_header.scss.
 */
const ON = 40;
const OFF = 10;
const FOOTER_SHARE = 0.7;

export default function headerScroll( root = document ) {
	const header = root.querySelector( '.site-header' );
	if ( ! header ) {
		return;
	}
	const footer = root.querySelector( '.site-footer' );

	let frame = 0;
	const update = () => {
		frame = 0;
		const y = window.scrollY;
		if ( y > ON ) {
			header.classList.add( 'is-scrolled' );
		} else if ( y < OFF ) {
			header.classList.remove( 'is-scrolled' );
		}
		const box = footer?.getBoundingClientRect();
		const shown = box
			? Math.min( box.bottom, window.innerHeight ) - Math.max( box.top, 0 )
			: 0;
		header.classList.toggle(
			'is-hidden',
			! header.classList.contains( 'is-open' ) &&
				shown >= window.innerHeight * FOOTER_SHARE
		);
	};
	const request = () => {
		frame ||= window.requestAnimationFrame( update );
	};

	window.addEventListener( 'scroll', request, { passive: true } );
	window.addEventListener( 'resize', request );
	update();
}
