<?php
/**
 * Appointment request form handler.
 *
 * Sends an email with wp_mail() to the configured recipient. Nothing is stored
 * and no calendar/booking system is connected: install a booking or forms
 * plugin if you need that.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle form submission.
 */
function dentista_handle_appointment() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'dentista_sent', $back );

	if ( ! isset( $_POST['dentista_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dentista_nonce'] ) ), 'dentista_appointment' ) ) {
		wp_safe_redirect( add_query_arg( 'dentista_sent', 'error', $back ) . '#contact' );
		exit;
	}

	// Honeypot: real visitors never fill this field.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'dentista_sent', '1', $back ) . '#contact' );
		exit;
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$when    = isset( $_POST['when'] ) ? sanitize_text_field( wp_unslash( $_POST['when'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	// Comfort preferences: only accept the options the form offers.
	$comfort = array();
	if ( isset( $_POST['comfort'] ) && is_array( $_POST['comfort'] ) ) {
		$allowed = (array) dentista_defaults( 'comforts' );
		$picked  = array_map( 'sanitize_text_field', wp_unslash( $_POST['comfort'] ) );
		$comfort = array_values( array_intersect( $allowed, $picked ) );
	}

	if ( '' === $name || ! is_email( $email ) || strlen( preg_replace( '/\D+/', '', $phone ) ) < 10 ) {
		wp_safe_redirect( add_query_arg( 'dentista_sent', 'invalid', $back ) . '#contact' );
		exit;
	}

	$to = get_theme_mod( 'dentista_form_recipient', '' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$subject = sprintf(
		/* translators: %s: patient name */
		__( 'New appointment request from %s', 'dentista' ),
		$name
	);
	$body    = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nService: %s\nPreferred time: %s\nComfort preferences: %s\n\nMessage:\n%s\n",
		$name,
		$email,
		$phone,
		$service,
		$when,
		$comfort ? implode( ', ', $comfort ) : '-',
		$message
	);
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'dentista_sent', $sent ? '1' : 'error', $back ) . '#contact' );
	exit;
}
add_action( 'admin_post_nopriv_dentista_appointment', 'dentista_handle_appointment' );
add_action( 'admin_post_dentista_appointment', 'dentista_handle_appointment' );

/**
 * Status notice shown above the form after redirect.
 *
 * @return array|null Array with 'type' and 'text', or null.
 */
function dentista_form_notice() {
	if ( ! isset( $_GET['dentista_sent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return null;
	}
	$status = sanitize_key( wp_unslash( $_GET['dentista_sent'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( '1' === $status ) {
		return array(
			'type' => 'success',
			'text' => __( 'Thank you! Your request was sent. Our team will contact you within one business day.', 'dentista' ),
		);
	}
	if ( 'invalid' === $status ) {
		return array(
			'type' => 'error',
			'text' => __( 'Please check your name, email and phone number and try again.', 'dentista' ),
		);
	}
	return array(
		'type' => 'error',
		'text' => __( 'Sorry, we could not send your request. Please call us instead.', 'dentista' ),
	);
}
