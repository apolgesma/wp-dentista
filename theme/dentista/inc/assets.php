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
			'gsap'               => array( 'vendor/gsap/gsap.min.js', array(), true ),
			'gsap-scrolltrigger' => array( 'vendor/gsap/ScrollTrigger.min.js', array( 'gsap' ), true ),
			'gsap-splittext'     => array( 'vendor/gsap/SplitText.min.js', array( 'gsap' ), true ),
			'dentista-visit'     => array( 'js/visit.js', array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext' ), true ),
			'dentista-home'      => array( 'js/home.js', array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'dentista-visit' ), true ),
			'dentista-main'      => array( 'js/main.js', array(), false ),
		),
		'preload' => array( 'fonts/newsreader-opsz-normal.woff2', 'fonts/hanken-grotesk-wght-normal.woff2' ),
	);
}
