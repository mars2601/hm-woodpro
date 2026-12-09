/**
 * Lists of cards: réalisations (archive-realisation.php) and news (home.php). The filters and
 * "load more" are links to real pages; here they are loaded in place.
 * Markup: [data-list] around the filters ([data-filter] links), [data-list-grid] (its children are
 * the cards) and [data-list-more] (the [data-load-more] link).
 * A filter replaces the cards and updates the URL (back / forward follow); "load more" adds the
 * next page's cards.
 * Other links to the list or a type (the menu's types, data-paths) load in place too: the page
 * header and its entrance animation stay as they are.
 * Cards: the shown ones fade out, the new ones come in as on page load (hm-starter motion).
 */
import gsap from 'gsap';
import { prefersReducedMotion } from 'hm-starter/js/modules/core';

// As hm-starter's motion.js (data-animate="fade-up"), visible cards one after another.
const cardsIn = ( cards ) => {
	cards.forEach( ( card ) => card.classList.add( 'is-animated' ) );
	if ( cards.length && ! prefersReducedMotion() ) {
		gsap.from( cards, { autoAlpha: 0, y: 20, duration: 0.35, ease: 'power2.out', stagger: 0.1, clearProps: 'transform,opacity,visibility' } );
	}
};
const cardsOut = ( cards ) =>
	cards.length && ! prefersReducedMotion()
		? gsap.to( cards, { autoAlpha: 0, y: -10, duration: 0.2, ease: 'power1.in' } ).then()
		: Promise.resolve();

export default function lists( root = document ) {
	const list = root.querySelector( '[data-list]' );
	if ( ! list ) {
		return;
	}
	const parse = async ( url ) => {
		const response = await fetch( url, { headers: { 'X-Requested-With': 'fetch' } } );
		if ( ! response.ok ) {
			throw new Error( response.status );
		}
		return new DOMParser().parseFromString( await response.text(), 'text/html' ).querySelector( '[data-list]' );
	};
	const busy = ( on ) => list.setAttribute( 'aria-busy', on ? 'true' : 'false' );

	// A filter: the whole list (filters, cards, button) from that page.
	async function show( url, push ) {
		busy( true );
		try {
			const [ next ] = await Promise.all( [ parse( url ), cardsOut( [ ...list.querySelectorAll( '[data-list-grid] > *' ) ] ) ] );
			list.replaceChildren( ...next.children ); // filters, cards and "load more"
			cardsIn( [ ...list.querySelectorAll( '[data-list-grid] > *' ) ] );
			if ( push ) {
				window.history.pushState( { list: true }, '', url );
			}
			// The menu's current item follows.
			document.querySelectorAll( '.current-menu-item' ).forEach( ( li ) => li.classList.remove( 'current-menu-item' ) );
			document.querySelectorAll( 'nav li > a[href]' ).forEach( ( a ) => a.href === url && a.parentElement.classList.add( 'current-menu-item' ) );
			document.title = next.ownerDocument.title;
		} catch {
			window.location.href = url; // the page itself
		}
		busy( false );
	}

	// "Load more": the next page's cards after these.
	async function more( link ) {
		busy( true );
		link.classList.add( 'btn--disabled' );
		try {
			const next = await parse( link.href );
			const cards = [ ...next.querySelectorAll( '[data-list-grid] > *' ) ];
			list.querySelector( '[data-list-grid]' ).append( ...cards );
			cardsIn( cards );
			list.querySelector( '[data-list-more]' ).replaceWith( next.querySelector( '[data-list-more]' ) );
			cards[ 0 ]?.querySelector( 'a' ).focus( { preventScroll: true } );
		} catch {
			window.location.href = link.href;
		}
		busy( false );
	}

	list.addEventListener( 'click', ( e ) => {
		const link = e.target.closest( '[data-filter], [data-load-more]' );
		if ( ! link || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0 ) {
			return;
		}
		e.preventDefault();
		if ( link.matches( '[data-load-more]' ) ) {
			more( link );
		} else if ( ! link.classList.contains( 'is-active' ) ) {
			show( link.href, true );
		}
	} );

	// The menu's types: on the document, after the menu's own handler (it closes on a click).
	const paths = ( list.dataset.paths || '' ).split( ' ' ).filter( Boolean );
	const isList = ( url ) =>
		url.origin === window.location.origin && paths.some( ( path ) => url.pathname === path || ( path !== paths[ 0 ] && url.pathname.startsWith( path ) ) );
	document.addEventListener( 'click', ( e ) => {
		const link = e.target.closest( 'a[href]' );
		if ( ! link || list.contains( link ) || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0 || link.target === '_blank' ) {
			return;
		}
		const url = new URL( link.href );
		if ( ! isList( url ) ) {
			return;
		}
		e.preventDefault();
		link.blur();
		if ( url.href !== window.location.href ) {
			show( url.href, true );
		}
		// Back up to the filters when they are above the screen (under the sticky header).
		const offset = parseFloat( getComputedStyle( list ).scrollMarginTop ) || 0;
		if ( list.getBoundingClientRect().top < offset ) {
			if ( window.hm?.lenis ) {
				window.hm.lenis.scrollTo( list, { offset: -offset } );
			} else {
				list.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
		}
	} );

	window.addEventListener( 'popstate', () => show( window.location.href, false ) );
}
