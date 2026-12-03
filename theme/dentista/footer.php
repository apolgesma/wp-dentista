<?php
/**
 * Site footer.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__close">
			<p class="site-footer__line"><?php esc_html_e( 'Come and have tea first.', 'dentista' ); ?></p>
			<a class="site-footer__cta" href="<?php echo esc_url( ( is_front_page() ? '' : home_url( '/' ) ) . '#contact' ); ?>"><?php esc_html_e( 'Reserve a first visit', 'dentista' ); ?> <span aria-hidden="true">&rarr;</span></a>
		</div>
		<div class="site-footer__grid">
			<div class="site-footer__brand">
				<?php dentista_logo(); ?>
				<p><?php esc_html_e( 'Calm, unhurried dentistry for adults and families.', 'dentista' ); ?></p>
				<p class="site-footer__small"><?php echo esc_html( dentista_opt( 'address' ) ); ?><br><?php echo esc_html( dentista_opt( 'city' ) ); ?></p>
			</div>

			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Visit', 'dentista' ); ?></h2>
				<ul class="plain-list">
					<li><?php echo esc_html( dentista_opt( 'hours_week' ) ); ?></li>
					<li><?php echo esc_html( dentista_opt( 'hours_fri' ) ); ?></li>
					<li><?php echo esc_html( dentista_opt( 'hours_sat' ) ); ?></li>
				</ul>
			</div>

			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Explore', 'dentista' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'plain-list',
							'depth'          => 1,
						)
					);
				} else {
					$base = is_front_page() ? '' : home_url( '/' );
					?>
					<ul class="plain-list">
						<li><a href="<?php echo esc_url( $base . '#visit' ); ?>"><?php esc_html_e( 'Your first visit', 'dentista' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base . '#care' ); ?>"><?php esc_html_e( 'The care menu', 'dentista' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base . '#prices' ); ?>"><?php esc_html_e( 'Prices & the Smile Plan', 'dentista' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base . '#faq' ); ?>"><?php esc_html_e( 'Questions', 'dentista' ); ?></a></li>
						<li><a href="<?php echo esc_url( $base . '#contact' ); ?>"><?php esc_html_e( 'Reserve a visit', 'dentista' ); ?></a></li>
					</ul>
				<?php } ?>
			</div>

			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Contact', 'dentista' ); ?></h2>
				<ul class="plain-list">
					<li><a href="<?php echo esc_url( dentista_tel() ); ?>"><?php echo esc_html( dentista_opt( 'phone' ) ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( dentista_opt( 'email' ) ); ?>"><?php echo esc_html( dentista_opt( 'email' ) ); ?></a></li>
					<li><?php esc_html_e( 'Emergencies: call us first', 'dentista' ); ?></li>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'dentista' ); ?></p>
			<p class="site-footer__disclaimer"><?php esc_html_e( 'Website concept for demonstration. Practice name, people, reviews, prices and statistics are fictional samples, not real clinical or financial claims.', 'dentista' ); ?></p>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/sticky-cta' ); ?>

<?php wp_footer(); ?>
</body>
</html>
