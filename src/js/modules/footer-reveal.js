import { prefersReducedMotion } from 'hm-starter/js/modules/core';

/**
 * Footer watermark: the big logo rises from the bottom edge into place while scrolling down to it.
 * Progress (--reveal, 0 → 1) runs from the watermark's top entering the window to the end of the
 * page; the CSS turns it into a translate (src/scss/3-components/_footer.scss, .is-reveal).
 * Without JS or with reduced motion, the logo just sits in place.
 */
export default function footerReveal( root = document ) {
	const mark = root.querySelector( '.site-footer__watermark' );
	if ( ! mark || prefersReducedMotion() ) {
		return;
	}
	mark.classList.add( 'is-reveal' );

	let frame = 0;
	const update = () => {
		frame = 0;
		const start = mark.getBoundingClientRect().top + window.scrollY - window.innerHeight;
		const end = document.documentElement.scrollHeight - window.innerHeight;
		// Page too short to scroll to it: show it.
		const progress = end > start ? ( window.scrollY - start ) / ( end - start ) : 1;
		mark.style.setProperty( '--reveal', Math.min( 1, Math.max( 0, progress ) ).toFixed( 4 ) );
	};
	const request = () => {
		frame ||= window.requestAnimationFrame( update );
	};

	window.addEventListener( 'scroll', request, { passive: true } );
	window.addEventListener( 'resize', request );
	update();
}
