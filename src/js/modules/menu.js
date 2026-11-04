/**
 * Mobile menu: the burger opens/closes the primary navigation (.site-header.is-open).
 * Escape and a click on a link close it.
 *
 * Below 1024px the SubItems of a parent Item are a second page, hidden on the right: tapping the
 * Item (label, arrow or button) slides it in (.is-sub-open), a back arrow slides it out. hm-core's
 * dropdown (hover/click, src/menus) is kept out: its clicks are caught first, its .is-open is
 * ignored by the mobile styles (src/scss/3-components/_header.scss).
 */
const MOBILE = '(max-width: 1023px)';

const CHEVRON =
	'<svg width="8" height="14" viewBox="0 0 8 14" fill="none" aria-hidden="true"><path d="M7 1L1 7l6 6" stroke="currentColor" stroke-width="1.5"/></svg>';

/** Back row on top of each SubItems page: back arrow + the parent's name (a link to its page if it has one). */
function addBackRows( nav ) {
	const label = nav.dataset.backLabel || 'Back';
	nav.querySelectorAll( '.site-nav__list > .has-dropdown > .sub-menu' ).forEach( ( panel ) => {
		const item = panel.parentElement;
		const link = item.querySelector( ':scope > .dropdown .dropdown__link' );
		const name = ( link || item.querySelector( ':scope > .dropdown .dropdown__label' ) )?.textContent.trim() || '';

		const row = document.createElement( 'li' );
		row.className = 'site-nav__back';
		const back = document.createElement( 'button' );
		back.type = 'button';
		back.className = 'site-nav__back-btn';
		back.setAttribute( 'aria-label', label );
		back.innerHTML = CHEVRON;
		row.appendChild( back );

		const title = document.createElement( link ? 'a' : 'span' );
		title.className = 'site-nav__back-title';
		title.textContent = name;
		if ( link ) {
			title.href = link.href;
		}
		row.appendChild( title );
		panel.prepend( row );
	} );
}

export default function menu( root = document ) {
	const header = root.querySelector( '.site-header' );
	const burger = header?.querySelector( '.site-header__burger' );
	const nav = header?.querySelector( '.site-nav' );
	if ( ! burger || ! nav ) {
		return;
	}
	const mobile = window.matchMedia( MOBILE );

	addBackRows( nav );

	/** Open (item) or close (null) the SubItems page. */
	const sub = ( item ) => {
		nav.querySelectorAll( '.is-sub-open' ).forEach( ( open ) => {
			if ( open !== item ) {
				open.classList.remove( 'is-sub-open' );
				open.querySelector( '[data-dropdown-toggle]' )?.setAttribute( 'aria-expanded', 'false' );
			}
		} );
		// The main Items slide out to the left while the page comes in (and back).
		nav.classList.toggle( 'has-sub-open', Boolean( item ) );
		if ( ! item ) {
			nav.style.removeProperty( 'min-height' );
			return;
		}
		const panel = item.querySelector( ':scope > .sub-menu' );
		item.classList.add( 'is-sub-open' );
		item.querySelector( '[data-dropdown-toggle]' )?.setAttribute( 'aria-expanded', 'true' );
		nav.scrollTop = 0;
		// The page is absolute over the menu: the menu grows if the page is the longer one.
		nav.style.minHeight = `${ panel.scrollHeight }px`;
		panel.querySelector( '.site-nav__back-btn' )?.focus( { preventScroll: true } );
	};

	const set = ( open ) => {
		header.classList.toggle( 'is-open', open );
		burger.setAttribute( 'aria-expanded', String( open ) );
		document.documentElement.classList.toggle( 'has-menu-open', open );
		if ( ! open ) {
			sub( null );
		}
	};

	// Capture: before hm-core's own click on the trigger (which would toggle its dropdown).
	nav.addEventListener(
		'click',
		( e ) => {
			if ( ! mobile.matches ) {
				return;
			}
			const back = e.target.closest( '.site-nav__back-btn' );
			if ( back ) {
				const item = back.closest( '.has-dropdown' );
				sub( null );
				item.querySelector( ':scope > .dropdown a, :scope > .dropdown button' )?.focus( { preventScroll: true } );
				return;
			}
			const trigger = e.target.closest( '.site-nav__list > .has-dropdown > .dropdown' );
			if ( trigger ) {
				e.preventDefault();
				e.stopPropagation();
				sub( trigger.parentElement );
			}
		},
		true
	);
	mobile.addEventListener( 'change', () => sub( null ) );

	burger.addEventListener( 'click', () => set( ! header.classList.contains( 'is-open' ) ) );
	nav.addEventListener( 'click', ( e ) => e.target.closest( 'a' ) && ! e.defaultPrevented && set( false ) );
	document.addEventListener( 'keydown', ( e ) => e.key === 'Escape' && set( false ) );
}
