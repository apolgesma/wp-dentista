<?php
/**
 * Single list of front-end assets, used by the theme's enqueue and by the
 * static preview renderer so both load exactly the same files.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset manifest.
 *
 * Each entry: handle => array( path relative to /assets/, deps, front page only ).
 *
 * @return array
 */
function dentista_assets() {
	return array(
		'styles'  => array(
			'dentista-base'  => array( 'css/base.css', array(), false ),
			'dentista-visit' => array( 'css/visit.css', array( 'dentista-base' ), true ),
			'dentista-home'  => array( 'css/home.css', array( 'dentista-base' ), true ),
		),
		'scripts' => array(
			'dentista-visit' => array( 'js/visit.js', array(), true ),
			'dentista-home'  => array( 'js/home.js', array( 'dentista-visit' ), true ),
			'dentista-main'  => array( 'js/main.js', array(), false ),
		),
		// Not enqueued: visit.js loads these (in this order) on the first intent to scroll,
		// after prefetching them once the page has loaded. See dentista_lazy_scripts().
		'lazy'    => array( 'vendor/gsap/gsap.min.js', 'vendor/gsap/ScrollTrigger.min.js', 'vendor/gsap/SplitText.min.js' ),
		// All three faces are used in the opening screen (the italic in the headline and the
		// "I'd like …" sentence): preloading them lets them arrive before the first layout,
		// instead of each one re-laying out the page when it swaps in.
		'preload' => array( 'fonts/newsreader-opsz-normal.woff2', 'fonts/newsreader-opsz-italic.woff2', 'fonts/hanken-grotesk-wght-normal.woff2' ),
	);
}

/**
 * Inline script printed at the top of <head>, before any stylesheet, so it runs
 * before the first paint without waiting for CSS.
 *
 * - "js" on <html>: reveal styles only hide content when JavaScript runs.
 * - "visit-boot" on <html> when motion is allowed: the homepage story is laid out
 *   in its pinned form from the first paint (assets/css/visit.css), instead of the
 *   vertical fallback being laid out first and then swapped. visit.js takes over and
 *   removes it; if visit.js never runs, it is removed on load and the fallback shows.
 *
 * @return string
 */
function dentista_boot_script() {
	return "<script>(function(d){d.classList.add('js');if(window.matchMedia&&matchMedia('(prefers-reduced-motion: no-preference)').matches){d.classList.add('visit-boot');addEventListener('load',function(){d.classList.remove('visit-boot');});}})(document.documentElement);</script>\n";
}

/**
 * URLs of the scripts visit.js loads on demand (GSAP and its plugins), space-separated
 * for the story's data-gsap attribute. In WordPress they carry the theme version, like
 * enqueued scripts, so a theme update busts the cache.
 *
 * @return string
 */
function dentista_lazy_scripts() {
	$urls = array();
	foreach ( dentista_assets()['lazy'] as $path ) {
		$urls[] = dentista_asset( $path ) . ( defined( 'DENTISTA_VERSION' ) ? '?ver=' . DENTISTA_VERSION : '' );
	}
	return implode( ' ', $urls );
}
