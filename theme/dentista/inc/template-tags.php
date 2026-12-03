<?php
/**
 * Template helpers.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a theme option, falling back to the bundled demo default.
 *
 * @param string $key Option key.
 * @return string
 */
function dentista_opt( $key ) {
	$default = dentista_defaults( $key );
	$value   = get_theme_mod( 'dentista_' . $key, $default );
	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * URL of a bundled asset.
 *
 * @param string $path Path relative to /assets/.
 * @return string
 */
function dentista_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Phone number in tel: format.
 *
 * @return string
 */
function dentista_tel() {
	return 'tel:+1' . preg_replace( '/\D+/', '', dentista_opt( 'phone' ) );
}

/**
 * Print the site logo (custom logo or the built-in wordmark).
 */
function dentista_logo() {
	if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'home', 'dentista' ); ?>">
		<span class="brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		<span class="brand__place"><?php esc_html_e( 'Austin', 'dentista' ); ?></span>
	</a>
	<?php
}

/**
 * Fallback primary menu (used until a menu is assigned in Appearance > Menus).
 */
function dentista_menu_fallback() {
	$items = array(
		'#visit'  => __( 'Your visit', 'dentista' ),
		'#care'   => __( 'Care', 'dentista' ),
		'#prices' => __( 'Prices', 'dentista' ),
		'#faq'    => __( 'Questions', 'dentista' ),
	);
	$base  = is_front_page() ? '' : home_url( '/' );
	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $hash => $label ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $base . $hash ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Get services: CPT entries when present, otherwise demo defaults.
 *
 * @return array
 */
function dentista_get_services() {
	$defaults = dentista_defaults( 'services' );
	if ( ! function_exists( 'get_posts' ) || ! post_type_exists( 'dentista_service' ) ) {
		return $defaults;
	}
	$posts = get_posts(
		array(
			'post_type'      => 'dentista_service',
			'posts_per_page' => 9,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( ! $posts ) {
		return $defaults;
	}
	$out = array();
	foreach ( $posts as $post ) {
		// Content lines become the "what's included" list; optional custom fields fill the meta columns.
		$lines = array_filter( array_map( 'trim', explode( "\n", wp_strip_all_tags( $post->post_content ) ) ) );
		$out[] = array(
			'title'    => get_the_title( $post ),
			'type'     => (string) get_post_meta( $post->ID, 'dentista_type', true ),
			'duration' => (string) get_post_meta( $post->ID, 'dentista_duration', true ),
			'from'     => (string) get_post_meta( $post->ID, 'dentista_from', true ),
			'text'     => has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( $post->post_content, 22 ),
			'more'     => array_values( $lines ),
		);
	}
	return $out;
}

/**
 * Get testimonials: CPT entries when present, otherwise demo defaults.
 *
 * @return array
 */
function dentista_get_testimonials() {
	$defaults = dentista_defaults( 'testimonials' );
	if ( ! function_exists( 'get_posts' ) || ! post_type_exists( 'dentista_testimonial' ) ) {
		return $defaults;
	}
	$posts = get_posts(
		array(
			'post_type'      => 'dentista_testimonial',
			'posts_per_page' => 8,
		)
	);
	if ( ! $posts ) {
		return $defaults;
	}
	$out = array();
	foreach ( $posts as $post ) {
		$out[] = array(
			'quote' => wp_strip_all_tags( $post->post_content ),
			'name'  => get_the_title( $post ),
			'role'  => get_the_excerpt( $post ),
		);
	}
	return $out;
}

/**
 * Section marker, e.g. "02 — Care", continuing the story's step numbering.
 *
 * @param string $num   Number.
 * @param string $label Label.
 */
function dentista_mark( $num, $label ) {
	printf( '<p class="mark"><span class="mark__num">%s</span><span class="mark__label">%s</span></p>', esc_html( $num ), esc_html( $label ) );
}
