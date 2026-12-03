<?php
/**
 * Nothing found.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="no-results">
	<h2><?php esc_html_e( 'Nothing found', 'dentista' ); ?></h2>
	<p><?php esc_html_e( 'Try a different search term.', 'dentista' ); ?></p>
	<?php get_search_form(); ?>
</section>
