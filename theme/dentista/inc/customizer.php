<?php
/**
 * Customizer settings for practice details and hero copy.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function dentista_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'dentista_practice',
		array(
			'title'    => __( 'Practice details', 'dentista' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'phone'         => array( __( 'Phone number', 'dentista' ), 'sanitize_text_field', 'text' ),
		'email'         => array( __( 'Public email', 'dentista' ), 'sanitize_email', 'text' ),
		'address'       => array( __( 'Street address', 'dentista' ), 'sanitize_text_field', 'text' ),
		'city'          => array( __( 'City, state, ZIP', 'dentista' ), 'sanitize_text_field', 'text' ),
		'hours_week'    => array( __( 'Hours: weekdays', 'dentista' ), 'sanitize_text_field', 'text' ),
		'hours_fri'     => array( __( 'Hours: Friday', 'dentista' ), 'sanitize_text_field', 'text' ),
		'hours_sat'     => array( __( 'Hours: Saturday', 'dentista' ), 'sanitize_text_field', 'text' ),
		'booking_label' => array( __( 'Primary button label', 'dentista' ), 'sanitize_text_field', 'text' ),
		'hero_title'    => array( __( 'Hero headline (use <em> for emphasis)', 'dentista' ), 'dentista_sanitize_headline', 'text' ),
		'hero_text'     => array( __( 'Hero text', 'dentista' ), 'sanitize_textarea_field', 'textarea' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'dentista_' . $key,
			array(
				'default'           => dentista_defaults( $key ),
				'sanitize_callback' => $field[1],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'dentista_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'dentista_practice',
				'type'    => $field[2],
			)
		);
	}

	$wp_customize->add_setting(
		'dentista_form_recipient',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'dentista_form_recipient',
		array(
			'label'       => __( 'Appointment request recipient email', 'dentista' ),
			'description' => __( 'Defaults to the site admin email. Delivery depends on your server mail setup (an SMTP plugin is recommended).', 'dentista' ),
			'section'     => 'dentista_practice',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'dentista_customize_register' );

/**
 * Allow only <em> and <br> in the hero headline.
 *
 * @param string $value Raw value.
 * @return string
 */
function dentista_sanitize_headline( $value ) {
	return wp_kses( $value, array( 'em' => array(), 'br' => array() ) );
}
