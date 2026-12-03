<?php
/**
 * Search form.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$dentista_uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $dentista_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'dentista' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $dentista_uid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'dentista' ); ?>">
	<button type="submit" class="btn btn--line btn--sm"><?php esc_html_e( 'Search', 'dentista' ); ?></button>
</form>
