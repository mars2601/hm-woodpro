const KEY = 'woodpro-back';

/**
 * Back button of the minimal header (parts/site-header.php, [data-back]): back to the last page
 * visited outside the contact pages (the entry page and its sub-pages, which all have the minimal
 * header), not to a sub-page just left. Every other page remembers itself for the session. Through
 * the history when that page is the one just before (keeps its scroll and state); otherwise the
 * link, set to it (the server's guess: the previous page sent by the browser, or home).
 */
export default function back( root = document ) {
	const links = root.querySelectorAll( '[data-back]' );
	let saved = null;
	try {
		if ( ! document.querySelector( '.site-header--minimal' ) ) {
			window.sessionStorage.setItem( KEY, window.location.href );
			return;
		}
		saved = window.sessionStorage.getItem( KEY );
	} catch {}

	links.forEach( ( link ) => {
		if ( saved ) {
			link.href = saved;
		}
		link.addEventListener( 'click', ( event ) => {
			if (
				document.referrer === link.href &&
				window.history.length > 1
			) {
				event.preventDefault();
				window.history.back();
			}
		} );
	} );
}
