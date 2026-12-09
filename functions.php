<?php
/**
 * Woodpro (child of HM Starter, blocks and form fields from hm-core).
 */

defined( 'ABSPATH' ) || exit;

// Translations: languages/fr_FR.po/.mo (labels of inc/config.php, header, Customizer).
add_action( 'after_setup_theme', fn() => load_theme_textdomain( 'woodpro', get_stylesheet_directory() . '/languages' ) );

require_once __DIR__ . '/inc/capitals.php';
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/content.php';
require_once __DIR__ . '/inc/contact-entry.php';
require_once __DIR__ . '/inc/contact-steps.php';
require_once __DIR__ . '/inc/cta.php';
require_once __DIR__ . '/inc/forms.php';
require_once __DIR__ . '/inc/head.php';
require_once __DIR__ . '/inc/intro.php';
require_once __DIR__ . '/inc/news.php';
require_once __DIR__ . '/inc/options.php';
require_once __DIR__ . '/inc/realisations.php';
