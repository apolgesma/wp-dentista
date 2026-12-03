<?php
/**
 * Homepage template.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// 01 is the pinned "first visit" story; 02–09 continue its numbering.
$dentista_parts = array( 'visit', 'care', 'practice', 'place', 'promises', 'cases', 'voices', 'prices', 'faq', 'contact' );
foreach ( $dentista_parts as $dentista_part ) {
	get_template_part( 'template-parts/home/' . $dentista_part );
}

get_footer();
