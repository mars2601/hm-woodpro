import { prefersReducedMotion } from 'hm-starter/js/modules/core';

/**
 * Footer watermark: the big logo rises from the bottom edge into place once half of it is in view,
 * and goes back down when it leaves (.is-shown; the motion and its pace are in
 * src/scss/3-components/_footer.scss, .is-reveal). Without JS, IntersectionObserver or with reduced
 * motion, the logo just sits in place.
 */
export default function footerReveal( root = document ) {
	const mark = root.querySelector( '.site-footer__watermark' );
	if ( ! mark || prefersReducedMotion() || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	mark.classList.add( 'is-reveal' );

	new window.IntersectionObserver(
		( [ entry ] ) => mark.classList.toggle( 'is-shown', entry.isIntersecting ),
		{ threshold: 0.5 }
	).observe( mark );
}
