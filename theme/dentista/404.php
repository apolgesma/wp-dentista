<?php
/**
 * 404 template.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page page--center">
	<p class="eyebrow">404</p>
	<h1 class="page__title"><?php esc_html_e( 'This page has gone missing', 'dentista' ); ?></h1>
	<p><?php esc_html_e( 'The page you’re looking for doesn’t exist or has moved. Let’s get you back on track.', 'dentista' ); ?></p>
	<p><a class="btn btn--clay" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'dentista' ); ?></a></p>
	<?php get_search_form(); ?>
</div>
<?php
get_footer();
