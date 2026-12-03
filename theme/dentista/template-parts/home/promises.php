<?php
/**
 * 04 — Six promises, shown as the printed back of a treatment plan.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sec promises" id="promises" aria-labelledby="promises-title">
	<div class="container">
		<header class="promises__head">
			<?php dentista_mark( '04', __( 'Six promises', 'dentista' ) ); ?>
			<h2 class="promises__title" id="promises-title"><?php esc_html_e( 'Six things we put in writing.', 'dentista' ); ?></h2>
			<p class="promises__text"><?php esc_html_e( 'They’re printed on the back of every treatment plan we hand you. Hold us to them.', 'dentista' ); ?></p>
		</header>

		<div class="plan-back">
			<div class="plan-back__top" aria-hidden="true">
				<span><?php esc_html_e( 'Treatment plan', 'dentista' ); ?></span>
				<span><?php esc_html_e( 'Reverse side', 'dentista' ); ?></span>
			</div>
			<ol class="promises__list">
				<?php foreach ( dentista_defaults( 'promises' ) as $i => $promise ) : ?>
					<li class="promise">
						<span class="promise__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<h3 class="promise__title"><?php echo esc_html( $promise['title'] ); ?></h3>
						<p class="promise__text"><?php echo esc_html( $promise['text'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="plan-back__foot">
				<p><?php esc_html_e( 'Signed for the practice, Dr. Leah Navarro, DDS', 'dentista' ); ?></p>
			</div>
		</div>
	</div>
</section>
