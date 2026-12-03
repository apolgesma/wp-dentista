<?php
/**
 * Renders the theme's templates into static HTML for the Netlify preview.
 *
 * The real theme templates are executed with tiny stand-ins for the handful of
 * WordPress functions they call, so the static preview can never drift from
 * the theme markup.
 *
 * Usage: php scripts/render-static.php
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'DENTISTA_STATIC', true );

$theme = dirname( __DIR__ ) . '/theme/dentista';
$out   = dirname( __DIR__ ) . '/static-preview';

$GLOBALS['dentista_is_front'] = true;

/* ---------- WordPress stand-ins ---------- */
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function __( $s ) { return $s; }
function esc_html__( $s ) { return esc_html( $s ); }
function esc_attr__( $s ) { return esc_attr( $s ); }
function esc_html_e( $s ) { echo esc_html( $s ); }
function esc_attr_e( $s ) { echo esc_attr( $s ); }
function wp_kses( $s ) { return $s; }
function add_action() {}
function home_url( $p = '' ) { return $p; }
function admin_url( $p = '' ) { return '#'; }
function get_template_directory_uri() { return '.'; }
function get_theme_mod( $k, $d = '' ) { return $d; }
function post_type_exists() { return false; }
function has_custom_logo() { return false; }
function has_nav_menu() { return false; }
function is_front_page() { return $GLOBALS['dentista_is_front']; }
function get_bloginfo( $k = '' ) { return 'name' === $k ? 'Dentista' : ( 'charset' === $k ? 'UTF-8' : '' ); }
function bloginfo( $k ) { echo esc_html( get_bloginfo( $k ) ); }
function language_attributes() { echo 'lang="en-US"'; }
function body_class( $c = '' ) { echo 'class="' . ( is_front_page() ? 'is-home' : 'page' ) . '"'; }
function wp_body_open() {}
function gmdate_year() { return gmdate( 'Y' ); }
function wp_nonce_field() {}
function get_search_form() {}
function wp_nav_menu( $args ) { if ( ! empty( $args['fallback_cb'] ) ) { call_user_func( $args['fallback_cb'] ); } }

function wp_head() {
	$title = $GLOBALS['dentista_title'];
	$desc  = 'Dentista is a modern family and cosmetic dental practice concept in Austin, TX: gentle care, transparent pricing and same-week appointments. Demo website with fictional details.';
	echo '<title>' . esc_html( $title ) . "</title>\n";
	echo '<meta name="description" content="' . esc_attr( $desc ) . "\">\n";
	echo '<meta name="theme-color" content="#082f36">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . "\">\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . "\">\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<link rel="icon" href="./assets/img/favicon.svg" type="image/svg+xml">' . "\n";
	echo "<script>document.documentElement.classList.add('js');</script>\n";
	$assets = dentista_assets();
	foreach ( $assets['preload'] as $font ) {
		echo '<link rel="preload" href="./assets/' . esc_attr( $font ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	foreach ( $assets['styles'] as $style ) {
		if ( $style[2] && ! is_front_page() ) {
			continue;
		}
		echo '<link rel="stylesheet" href="./assets/' . esc_attr( $style[0] ) . '">' . "\n";
	}
}
function wp_footer() {
	foreach ( dentista_assets()['scripts'] as $script ) {
		if ( $script[2] && ! is_front_page() ) {
			continue;
		}
		echo '<script src="./assets/' . esc_attr( $script[0] ) . '" defer></script>' . "\n";
	}
}

function get_header() { global $theme; include $theme . '/header.php'; }
function get_footer() { global $theme; include $theme . '/footer.php'; }
function get_template_part( $slug ) { global $theme; include $theme . '/' . $slug . '.php'; }

/* ---------- Theme code ---------- */
require $theme . '/inc/assets.php';
require $theme . '/inc/defaults.php';
require $theme . '/inc/icons.php';
require $theme . '/inc/template-tags.php';
require $theme . '/inc/forms.php';

function render_template( $file, $title, $front ) {
	global $theme;
	$GLOBALS['dentista_title']    = $title;
	$GLOBALS['dentista_is_front'] = $front;
	ob_start();
	include $theme . '/' . $file;
	return ob_get_clean();
}

$home = render_template( 'front-page.php', 'Dentista — Family & Cosmetic Dentistry in Austin, TX (Demo)', true );
file_put_contents( $out . '/index.html', $home );

$nf = render_template( '404.php', 'Page not found — Dentista', false );
file_put_contents( $out . '/404.html', $nf );

echo 'Rendered index.html (' . strlen( $home ) . " bytes) and 404.html\n";
