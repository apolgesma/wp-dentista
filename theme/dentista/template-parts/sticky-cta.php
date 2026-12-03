<?php
/**
 * Sticky contact CTA (floating button on desktop, bar on mobile).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cta_base = is_front_page() ? '' : home_url( '/' );
?>
<div class="sticky-cta" data-sticky-cta aria-label="<?php esc_attr_e( 'Quick contact', 'dentista' ); ?>">
	<a class="sticky-cta__call" href="<?php echo esc_url( dentista_tel() ); ?>">
		<?php dentista_icon( 'phone' ); ?>
		<span><?php esc_html_e( 'Call', 'dentista' ); ?><span class="sticky-cta__hide-sm"> <?php echo esc_html( dentista_opt( 'phone' ) ); ?></span></span>
	</a>
	<a class="sticky-cta__book" href="<?php echo esc_url( $cta_base . '#contact' ); ?>">
		<?php dentista_icon( 'calendar' ); ?>
		<span><?php echo esc_html( dentista_opt( 'booking_label' ) ); ?></span>
	</a>
</div>
