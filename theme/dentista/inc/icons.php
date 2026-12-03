<?php
/**
 * Inline SVG icons (24x24, stroke based).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the inner SVG markup for an icon.
 *
 * @param string $name Icon name.
 * @return string
 */
function dentista_icon_paths( $name ) {
	$icons = array(
		'shield'  => '<path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
		'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z"/><path d="M19 16l.7 2 2 .7-2 .7-.7 2-.7-2-2-.7 2-.7.7-2z"/>',
		'smile'   => '<circle cx="12" cy="12" r="9"/><path d="M8 14c1 1.5 2.4 2.2 4 2.2s3-.7 4-2.2"/><path d="M9 9.5h.01M15 9.5h.01"/>',
		'align'   => '<path d="M4 8h16M4 16h16"/><path d="M7 5v6M12 5v6M17 5v6M7 13v6M12 13v6M17 13v6" opacity=".55"/>',
		'tooth'   => '<path d="M7.5 3.5c-2.3 0-4 1.8-4 4.3 0 2 .8 3.2 1.4 5 .6 1.9.6 4.4 1.6 6.6.5 1.1 1.7 1.1 2.1 0 .6-1.8.8-4 2.4-4s1.8 2.2 2.4 4c.4 1.1 1.6 1.1 2.1 0 1-2.2 1-4.7 1.6-6.6.6-1.8 1.4-3 1.4-5 0-2.5-1.7-4.3-4-4.3-1.5 0-2.4.8-4.5.8s-3-.8-4.5-.8z" transform="translate(.75 0) scale(.94)"/>',
		'heart'   => '<path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.3a4.3 4.3 0 0 1 7.5 2.5C19.5 15.4 12 20 12 20z"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/>',
		'card'    => '<rect x="3" y="5.5" width="18" height="13" rx="2.5"/><path d="M3 10h18M7 15h3"/>',
		'scan'    => '<path d="M4 8V6a2 2 0 0 1 2-2h2M16 4h2a2 2 0 0 1 2 2v2M20 16v2a2 2 0 0 1-2 2h-2M8 20H6a2 2 0 0 1-2-2v-2"/><path d="M4 12h16"/>',
		'users'   => '<circle cx="9" cy="8.5" r="3.2"/><path d="M3.5 19c.5-3.2 2.8-5 5.5-5s5 1.8 5.5 5"/><path d="M16 5.6a3 3 0 0 1 0 5.8M17.5 14.3c1.8.6 3 2.3 3.3 4.7"/>',
		'phone'   => '<path d="M5 4h3.5l1.6 4-2.2 1.4a11 11 0 0 0 5.7 5.7L15 12.900l4 1.600V18a2 2 0 0 1-2 2A14 14 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'pin'     => '<path d="M12 21s7-6 7-11.200A7 7 0 0 0 5 9.800C5 15 12 21 12 21z"/><circle cx="12" cy="10" r="2.500"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2.500"/><path d="M3.500 7l8.500 6 8.500-6"/>',
		'calendar' => '<rect x="3.500" y="5" width="17" height="15" rx="2.500"/><path d="M3.500 10h17M8 3v4M16 3v4"/>',
		'check'   => '<path d="M5 12.500l4.500 4.500L19 7.500"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'star'    => '<path d="M12 3.500l2.600 5.400 5.900.8-4.300 4.100 1 5.800-5.200-2.800-5.200 2.800 1-5.800L3.500 9.700l5.900-.8L12 3.500z"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
		'chev'    => '<path d="M6 9l6 6 6-6"/>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Print an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS class.
 */
function dentista_icon( $name, $class = '' ) {
	$paths = dentista_icon_paths( $name );
	if ( '' === $paths ) {
		return;
	}
	printf(
		'<svg class="icon %s" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( $class ),
		$paths // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static trusted markup.
	);
}
