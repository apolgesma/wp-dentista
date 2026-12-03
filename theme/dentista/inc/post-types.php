<?php
/**
 * Custom post types: Services and Testimonials.
 *
 * Front page falls back to bundled demo content when none exist.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types.
 */
function dentista_register_post_types() {
	register_post_type(
		'dentista_service',
		array(
			'labels'        => array(
				'name'          => __( 'Services', 'dentista' ),
				'singular_name' => __( 'Service', 'dentista' ),
				'add_new_item'  => __( 'Add new service', 'dentista' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-heart',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'excerpt', 'page-attributes', 'custom-fields' ),
		)
	);

	register_post_type(
		'dentista_testimonial',
		array(
			'labels'        => array(
				'name'          => __( 'Testimonials', 'dentista' ),
				'singular_name' => __( 'Testimonial', 'dentista' ),
				'add_new_item'  => __( 'Add new testimonial', 'dentista' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 22,
			'supports'      => array( 'title', 'editor', 'excerpt' ),
		)
	);
}
add_action( 'init', 'dentista_register_post_types' );
