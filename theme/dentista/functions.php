<?php
/**
 * Dentista theme bootstrap.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DENTISTA_VERSION', '2.0.0' );

require_once get_template_directory() . '/inc/assets.php';
require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/forms.php';

/**
 * Theme setup: supports, menus, image sizes.
 */
function dentista_setup() {
	load_theme_textdomain( 'dentista', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'dentista' ),
			'footer'  => __( 'Footer menu', 'dentista' ),
		)
	);

	add_image_size( 'dentista-card', 640, 480, true );
}
add_action( 'after_setup_theme', 'dentista_setup' );

/**
 * Enqueue styles and scripts.
 */
function dentista_enqueue() {
	$assets = dentista_assets();
	$front  = is_front_page();

	foreach ( $assets['styles'] as $handle => $style ) {
		if ( $style[2] && ! $front ) {
			continue;
		}
		wp_enqueue_style( $handle, dentista_asset( $style[0] ), $style[1], DENTISTA_VERSION );
	}
	foreach ( $assets['scripts'] as $handle => $script ) {
		if ( $script[2] && ! $front ) {
			continue;
		}
		wp_enqueue_script(
			$handle,
			dentista_asset( $script[0] ),
			$script[1],
			DENTISTA_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'dentista_enqueue' );

/**
 * Preload the two primary font files.
 */
function dentista_preload_fonts() {
	foreach ( dentista_assets()['preload'] as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( dentista_asset( $font ) ) );
	}
}
add_action( 'wp_head', 'dentista_preload_fonts', 2 );

/**
 * Add a "js" class early so reveal animations only hide content when JS runs.
 */
function dentista_js_class() {
	echo "<script>document.documentElement.classList.add('js');</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'dentista_js_class', 1 );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function dentista_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-home';
	}
	return $classes;
}
add_filter( 'body_class', 'dentista_body_class' );
