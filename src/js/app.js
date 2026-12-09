/**
 * Woodpro front-end: hm-starter base (view transitions, Lenis, GSAP entrances, carousels,
 * read more) + the site's own modules. Form fields come from hm-core (loaded with forms).
 */
import 'hm-starter/js/app';
import '../scss/app.scss';

import { onReady } from 'hm-starter/js/modules/core';
import './modules/intro'; // first-load intro: holds the entrance animations while it plays
import menu from './modules/menu';
import footerReveal from './modules/footer-reveal';
import headerScroll from './modules/header-scroll';
import back from './modules/back';
import lists from './modules/list';
import contactEntry from './modules/contact-entry';

onReady( () => {
	menu();
	headerScroll();
	footerReveal();
	back();
	lists();
	contactEntry();
} );
