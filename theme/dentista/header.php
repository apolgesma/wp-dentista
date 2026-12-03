<?php
/**
 * Site header.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'dentista' ); ?></a>

<header class="site-header" id="top">
	<div class="container site-header__inner">
		<?php dentista_logo(); ?>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'dentista' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'dentista_menu_fallback',
				)
			);
			?>
			<div class="primary-nav__actions">
				<a class="nav-phone" href="<?php echo esc_url( dentista_tel() ); ?>">
					<?php dentista_icon( 'phone' ); ?>
					<span><?php echo esc_html( dentista_opt( 'phone' ) ); ?></span>
				</a>
				<a class="btn btn--clay btn--sm" href="<?php echo esc_url( ( is_front_page() ? '' : home_url( '/' ) ) . '#contact' ); ?>"><?php echo esc_html( dentista_opt( 'booking_label' ) ); ?></a>
			</div>
		</nav>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
			<span><?php esc_html_e( 'Menu', 'dentista' ); ?></span>
			<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
		</button>
	</div>
</header>

<main id="main" class="site-main">
