import gsap from 'gsap';
import { hm, onReady } from 'hm-starter/js/modules/core';

/**
 * First-load intro (inc/intro.php): on html.is-intro only, i.e. the first page of a session.
 *   1. white screen
 *   2. the logo: grey letters fade in, the "d" and the "p" are drawn, each as one thick line
 *   3. the logo leaves upwards while the white screen shrinks to the top, uncovering
 *      the page (the hero image) from the bottom up; the header logo comes up 20px, the top bar fades in
 * Entrance animations (hm-starter motion) wait for it: hm.hold() during evaluation.
 */
const root = document.documentElement;

/*
 * The "d" and the "p" (assets/images/logo.svg, found by their fill) drawn as one thick line each:
 * the centre line of the bar (viewBox units, measured on the logo: bowls of radius 6.8, bars 3.65
 * thick), stroked with round ends; the real filled letter replaces it once drawn.
 *   d: down the stem from its top, then once round the bowl from its right side
 *   p: up the stem from its bottom, then once round the bowl from its left side
 */
const BAR = 3.65;
const STROKES = {
	'#F96C03': 'M87.47 1.84V15.06A6.78 6.78 0 1 1 73.91 15.06A6.78 6.78 0 1 1 87.47 15.06',
	'#7E0607': 'M93.26 28.27V15.05A6.8 6.8 0 1 1 106.86 15.05A6.8 6.8 0 1 1 93.26 15.05',
};

function play( resolve ) {
	const loader = document.querySelector( '.intro-loader' );
	const logo = loader?.querySelector( '.intro-loader__logo' );
	const svg = logo?.querySelector( 'svg' );
	if ( ! svg ) {
		root.classList.remove( 'is-intro' );
		resolve();
		return;
	}
	hm.lenis?.stop();

	const paths = [ ...svg.querySelectorAll( 'path' ) ];
	const fill = ( p ) => ( p.getAttribute( 'fill' ) || '' ).toUpperCase();
	const shapes = paths.filter( ( p ) => STROKES[ fill( p ) ] ); // the real "d" and "p"
	const letters = paths.filter( ( p ) => ! shapes.includes( p ) );

	// One line per letter, next to its shape (same clip group), drawn with the dash offset.
	const lines = shapes.map( ( shape ) => {
		const line = document.createElementNS( 'http://www.w3.org/2000/svg', 'path' );
		line.setAttribute( 'd', STROKES[ fill( shape ) ] );
		line.setAttribute( 'fill', 'none' );
		line.setAttribute( 'stroke', shape.getAttribute( 'fill' ) );
		line.setAttribute( 'stroke-width', BAR );
		line.setAttribute( 'stroke-linecap', 'round' );
		shape.after( line );
		const length = line.getTotalLength();
		gsap.set( line, { strokeDasharray: length, strokeDashoffset: length } );
		return line;
	} );
	gsap.set( shapes, { opacity: 0 } );
	gsap.set( letters, { opacity: 0, y: 4 } );

	const brand = document.querySelector( '.site-header__brand' );
	// The top bar waits at 20% and fades in with the header logo.
	const topbar = document.querySelector( '.site-topbar' );
	if ( topbar ) {
		gsap.set( topbar, { opacity: 0.2 } );
	}
	const hero = document.querySelector( '.hero-media__media, .flexi_content--hero-media img, .hero img' );
	const heroNext = document.querySelector( '.hero-media__next' ); // the next image's preview

	const end = () => {
		root.classList.remove( 'is-intro' );
		// Inline styles cleared after the class (whose CSS hides them): no flash.
		gsap.set( [ brand, topbar ].filter( Boolean ), { clearProps: 'transform,opacity' } );
		loader.remove();
		hm.lenis?.start();
		try {
			window.sessionStorage.setItem( loader.dataset.introKey, '1' );
		} catch ( e ) {}
		resolve();
	};

	const tl = gsap.timeline( { delay: 0.2, onComplete: end } );
	tl.to( letters, { opacity: 1, y: 0, duration: 0.6, stagger: 0.06, ease: 'power2.out' } )
		.to( lines, { strokeDashoffset: 0, duration: 1.1, stagger: 0.15, ease: 'power2.inOut' }, '<' ) // with the grey letters
		// Drawn: the exact letter shapes take over from the lines (same place, same colour).
		.set( shapes, { opacity: 1 } )
		.set( lines, { opacity: 0 } )
		.addLabel( 'reveal', '+=0.1' ) // short pause after the drawing
		// The intro logo leaves upwards…
		.to( logo, { y: '-=50', opacity: 0, duration: 0.6, ease: 'power2.in' }, 'reveal' )
		.fromTo(
			loader.querySelector( '.intro-loader__bg' ),
			{ clipPath: 'inset(0% 0% 0% 0%)' },
			{ clipPath: 'inset(0% 0% 100% 0%)', duration: 1, ease: 'power3.inOut' },
			'reveal'
		);
	if ( hero ) {
		tl.fromTo( hero, { scale: 1.12 }, { scale: 1, duration: 1.6, ease: 'power3.out', clearProps: 'transform' }, 'reveal' );
	}
	// The next image's preview: its own reveal from the bottom up, 0.2s after the hero's
	// (hidden until then: fromTo renders its start state right away).
	if ( heroNext ) {
		tl.fromTo(
			heroNext,
			{ clipPath: 'inset(100% 0% 0% 0%)' },
			{ clipPath: 'inset(0% 0% 0% 0%)', duration: 1, ease: 'power3.inOut', clearProps: 'clipPath' },
			'reveal+=0.2'
		);
	}
	// …and the header logo comes up from below once the white has cleared the top.
	if ( brand ) {
		tl.fromTo(
			brand,
			{ y: 20, opacity: 0 },
			{ y: 0, opacity: 1, duration: 0.8, ease: 'power3.out' },
			'reveal+=0.8'
		);
	}
	// The top bar fades in (from 20%) at the same time.
	if ( topbar ) {
		tl.to( topbar, { opacity: 1, duration: 0.8, ease: 'power1.out' }, 'reveal+=0.8' );
	}
}

if ( root.classList.contains( 'is-intro' ) ) {
	hm.hold( new Promise( ( resolve ) => onReady( () => play( resolve ) ) ) );
}
