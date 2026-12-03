<?php
/**
 * 08 — Questions.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sec faq" id="faq" aria-labelledby="faq-title">
	<div class="container faq__grid">
		<header class="faq__head">
			<?php dentista_mark( '08', __( 'Questions', 'dentista' ) ); ?>
			<h2 class="faq__title" id="faq-title"><?php esc_html_e( 'What people ask us on the phone.', 'dentista' ); ?></h2>
			<p class="faq__text">
				<?php esc_html_e( 'Something else on your mind? Call the front desk on', 'dentista' ); ?>
				<a href="<?php echo esc_url( dentista_tel() ); ?>"><?php echo esc_html( dentista_opt( 'phone' ) ); ?></a>.
			</p>
		</header>

		<div class="faq__list" data-faq>
			<?php foreach ( dentista_defaults( 'faqs' ) as $i => $faq ) : ?>
				<details class="qa"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary class="qa__q"><?php echo esc_html( $faq['q'] ); ?><span class="plus" aria-hidden="true"></span></summary>
					<p class="qa__a"><?php echo esc_html( $faq['a'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
