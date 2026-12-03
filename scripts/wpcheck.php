<?php
/**
 * Dev check against the local WordPress install (needs MySQL running).
 *
 * Temporarily activates the Dentista theme, renders "/" and "/?s=test" and a
 * 404 through the real WordPress template loader, then restores the previously
 * active theme.
 *
 * Usage: php scripts/wpcheck.php
 */
$php  = PHP_BINARY;
$self = __FILE__;

if ( isset( $argv[1] ) ) {
	$_SERVER['HTTP_HOST']      = 'localhost';
	$_SERVER['REQUEST_SCHEME'] = 'http';
	$_SERVER['SERVER_NAME']    = 'localhost';
	$_SERVER['REQUEST_METHOD'] = 'GET';

	if ( 'switch' === $argv[1] ) {
		define( 'WP_USE_THEMES', false );
		require dirname( __DIR__, 2 ) . '/wp-load.php';
		echo get_stylesheet(), "\n";
		switch_theme( $argv[2] );
		exit;
	}

	// 'render': run the real front controller for a given URI.
	$_SERVER['REQUEST_URI'] = $argv[2];
	$_GET                   = array();
	if ( false !== strpos( $argv[2], '?s=' ) ) {
		$_GET['s'] = 'test';
	}
	define( 'WP_USE_THEMES', true );
	require dirname( __DIR__, 2 ) . '/wp-blog-header.php';
	exit;
}

function run( $php, $self, array $args ) {
	return shell_exec( escapeshellarg( $php ) . ' ' . escapeshellarg( $self ) . ' ' . implode( ' ', array_map( 'escapeshellarg', $args ) ) . ' 2>&1' );
}

// The switch step prints the previously active stylesheet (ignoring PHP warnings).
$lines    = array_values( array_filter( explode( "\n", trim( run( $php, $self, array( 'switch', 'dentista' ) ) ) ), fn( $l ) => preg_match( '/^[a-z0-9_-]+$/i', trim( $l ) ) ) );
$previous = $lines[0] ?? 'twentytwentyfive';
echo "Previously active theme: $previous\n";

$pages = array(
	'/'              => array( 'skip-link', 'site-header', 'visit__hero-title', 'care__list', 'practice__letter', 'promises__list', 'cases__stage', 'voices__stage', 'tariff__row', 'data-calc', 'qa__q', 'name="comfort[]"', 'dentista_nonce', 'assets/css/home.css', 'assets/js/home.js', 'SplitText.min.js', 'data-visit', 'id="v-scan-circle"', 'Leave with a plan and a price.', 'id="contact"', 'sticky-cta', 'assets/css/base.css', 'assets/css/visit.css', 'vendor/gsap/gsap.min.js', 'vendor/gsap/ScrollTrigger.min.js', 'assets/js/visit.js', 'newsreader-opsz-normal.woff2', 'visit__start', 'place__rooms', 'practice__portrait', 'plan-back', 'shade-strip', 'data-request-more', 'site-footer__line' ),
	'/?s=test'       => array( 'search', 'site-footer' ),
	'/no-such-page/' => array( 'This page has gone missing' ),
);
$failed = 0;
foreach ( $pages as $uri => $needles ) {
	$html = run( $php, $self, array( 'render', $uri ) );
	echo "GET $uri (" . strlen( $html ) . " bytes)\n";
	foreach ( $needles as $n ) {
		$ok = false !== stripos( $html, $n );
		$failed += $ok ? 0 : 1;
		printf( "  %s %s\n", $ok ? 'PASS' : 'FAIL', $n );
	}
	$bad = preg_match_all( '/(Warning|Notice|Fatal error|Deprecated):/', preg_replace( '/^.*(REQUEST_SCHEME|HTTP_HOST).*$/m', '', $html ) );
	if ( $bad ) {
		++$failed;
		echo "  FAIL $bad PHP message(s) in output\n";
	}
}

run( $php, $self, array( 'switch', $previous ) );
echo "Restored theme: $previous\n";
exit( $failed ? 1 : 0 );
