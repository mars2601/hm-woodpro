import { prefersReducedMotion } from 'hm-starter/js/modules/core';

const EVERY = 6000; // both cards, at the same moment
const WAVE = 1200; // the wave's length (.6s + the stagger), then the class goes

/**
 * Contact – entry page (templates/contact-entry.php): the step circles and team photos of the two
 * cards play a light wave (.is-waving, src/scss/3-components/_contact-entry.scss) on both cards at
 * once every 6 seconds, and on a card alone when it's hovered. Nothing with reduced motion.
 */
export default function contactEntry( root = document ) {
	const cards = [ ...root.querySelectorAll( '.contact-door' ) ];
	if ( ! cards.length || prefersReducedMotion() ) {
		return;
	}

	const wave = ( card ) => {
		card.classList.remove( 'is-waving' );
		void card.offsetWidth; // eslint-disable-line no-void -- restarts the animation
		card.classList.add( 'is-waving' );
		window.clearTimeout( card.waveTimer );
		card.waveTimer = window.setTimeout( () => card.classList.remove( 'is-waving' ), WAVE );
	};

	window.setInterval( () => {
		if ( ! document.hidden ) {
			cards.forEach( wave );
		}
	}, EVERY );
	cards.forEach( ( card ) => card.addEventListener( 'mouseenter', () => wave( card ) ) );
}
