<?php
/**
 * AFEX Hub theme functions.
 *
 * @package AFEXHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

if ( ! defined( 'AFEXHUB_VERSION' ) ) {
	define( 'AFEXHUB_VERSION', '1.0.0' );
}

/**
 * Theme setup.
 */
function afexhub_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'afexhub' ),
		)
	);
}
add_action( 'after_setup_theme', 'afexhub_setup' );

/**
 * Enqueue styles and scripts.
 */
function afexhub_assets() {
	wp_enqueue_style(
		'afexhub-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'afexhub-style', get_stylesheet_uri(), array(), AFEXHUB_VERSION );

	wp_enqueue_script(
		'afexhub-script',
		get_template_directory_uri() . '/js/afex.js',
		array(),
		AFEXHUB_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'afexhub_assets' );

/**
 * Force the designed document title on the front page.
 *
 * @param array $parts Title parts.
 * @return array
 */
function afexhub_front_title( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = 'AFEX Hub — University Admissions & SAT Prep in Kenya';
		$parts['tagline'] = '';
		unset( $parts['site'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'afexhub_front_title' );

/**
 * Default (fallback) primary menu when no menu is assigned in Appearance → Menus.
 * Used for the desktop nav.
 */
function afexhub_primary_fallback() {
	echo '<ul class="afx-links">';
	foreach ( afexhub_default_links() as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Default (fallback) primary menu for the mobile panel.
 */
function afexhub_mobile_fallback() {
	echo '<ul>';
	foreach ( afexhub_default_links() as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * The default nav links used by both fallbacks.
 *
 * @return array
 */
function afexhub_default_links() {
	return array(
		'Students' => home_url( '/students/' ),
		'Parents'  => home_url( '/parents/' ),
		'About'    => home_url( '/about/' ),
		'Apply'    => home_url( '/apply/' ),
		'Contact'  => home_url( '/contact/' ),
	);
}

/**
 * Convenience: URL for the "Book a Consultation" CTA.
 * Filterable so you can repoint it without editing templates.
 *
 * @return string
 */
function afexhub_consultation_url() {
	return apply_filters( 'afexhub_consultation_url', home_url( '/consultation/' ) );
}
