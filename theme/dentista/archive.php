<?php
/**
 * Archive template (categories, tags, dates, authors).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Reuses index.php markup, which already handles archive headings.
require get_template_directory() . '/index.php';
