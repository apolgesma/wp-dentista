<?php
/**
 * 07 — What it costs: price list, estimator sheet and the Smile Plan.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$dentista_treatments = dentista_defaults( 'calc_treatments' );
$dentista_first      = reset( $dentista_treatments );
$dentista_plan       = dentista_defaults( 'plan' );
$dentista_money      = function ( $n ) {
	return '$' . number_format( round( $n ) );
};
?>
<section class="sec prices" id="prices" aria-labelledby="prices-title">
	<div class="container">
		<header class="prices__head">
			<?php dentista_mark( '07', __( 'What it costs', 'dentista' ) ); ?>
			<h2 class="h-mid" id="prices-title" data-split><?php esc_html_e( '$99 for your first visit. Scan included.', 'dentista' ); ?></h2>
			<p class="prices__intro"><?php esc_html_e( 'Our typical fees without insurance. Your written plan always carries the exact figure for your mouth.', 'dentista' ); ?></p>
		</header>

		<div class="prices__grid">
			<div>
				<dl class="tariff">
					<?php foreach ( dentista_defaults( 'price_list' ) as $row ) : ?>
						<div class="tariff__row">
							<dt class="tariff__name"><?php echo esc_html( $row[0] ); ?></dt>
							<dd class="tariff__price"><?php echo esc_html( $row[2] ); ?></dd>
							<dd class="tariff__detail"><?php echo esc_html( $row[1] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
				<p class="fine"><?php esc_html_e( 'Sample prices for this concept, not a quote.', 'dentista' ); ?></p>
			</div>

			<form class="sheet" data-calc aria-labelledby="calc-title">
				<div class="sheet__top">
					<span><?php esc_html_e( 'Estimate', 'dentista' ); ?></span>
					<span><?php esc_html_e( 'Rough guide · not a quote', 'dentista' ); ?></span>
				</div>
				<h3 class="sheet__title" id="calc-title"><?php esc_html_e( 'What would I pay?', 'dentista' ); ?></h3>

				<div class="sheet__field">
					<label class="sheet__label" for="calc-treatment"><?php esc_html_e( 'Treatment', 'dentista' ); ?></label>
					<select class="sheet__select" id="calc-treatment" name="treatment">
						<?php foreach ( $dentista_treatments as $key => $t ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" data-price="<?php echo esc_attr( $t['price'] ); ?>" data-coverage="<?php echo esc_attr( $t['coverage'] ); ?>"><?php echo esc_html( $t['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<fieldset class="sheet__field seg">
					<legend class="sheet__label"><?php esc_html_e( 'How are you covered?', 'dentista' ); ?></legend>
					<label class="seg__opt"><input type="radio" name="coverage" value="ppo" checked><span><?php esc_html_e( 'PPO insurance', 'dentista' ); ?></span></label>
					<label class="seg__opt"><input type="radio" name="coverage" value="plan"><span><?php esc_html_e( 'Smile Plan', 'dentista' ); ?></span></label>
					<label class="seg__opt"><input type="radio" name="coverage" value="none"><span><?php esc_html_e( 'Neither', 'dentista' ); ?></span></label>
				</fieldset>

				<div class="sheet__lines">
					<p class="sheet__line"><span><?php esc_html_e( 'Typical fee', 'dentista' ); ?></span><span data-calc-fee><?php echo esc_html( $dentista_money( $dentista_first['price'] ) ); ?></span></p>
					<p class="sheet__line"><span data-calc-less-label><?php esc_html_e( 'Insurance pays about', 'dentista' ); ?></span><span data-calc-less>−<?php echo esc_html( $dentista_money( $dentista_first['price'] * $dentista_first['coverage'] ) ); ?></span></p>
					<p class="sheet__line sheet__line--total"><span><?php esc_html_e( 'You pay about', 'dentista' ); ?></span><output data-calc-amount for="calc-treatment"><?php echo esc_html( $dentista_money( $dentista_first['price'] * ( 1 - $dentista_first['coverage'] ) ) ); ?></output></p>
				</div>
				<p class="sheet__note" data-calc-detail aria-live="polite"><?php esc_html_e( 'Assumes typical PPO coverage. We check your actual benefits before any visit.', 'dentista' ); ?></p>
				<a class="sheet__cta" href="#contact" data-calc-cta><?php esc_html_e( 'Ask for an exact quote', 'dentista' ); ?> <span aria-hidden="true">→</span></a>
			</form>
		</div>

		<div class="plan">
			<div class="plan__name">
				<p class="plan__kicker"><?php esc_html_e( 'No insurance?', 'dentista' ); ?></p>
				<h3 class="plan__title"><?php echo esc_html( $dentista_plan['name'] ); ?></h3>
			</div>
			<p class="plan__price"><span class="plan__amount"><?php echo esc_html( $dentista_plan['price'] ); ?></span> <?php echo esc_html( $dentista_plan['per'] ); ?></p>
			<ul class="plan__features">
				<?php foreach ( $dentista_plan['features'] as $feature ) : ?>
					<li><?php echo esc_html( $feature ); ?></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--line btn--sm plan__cta" href="#contact" data-message="<?php echo esc_attr( sprintf( /* translators: %s: plan name */ __( 'I’d like to join %s.', 'dentista' ), $dentista_plan['name'] ) ); ?>"><?php esc_html_e( 'Join at your first visit', 'dentista' ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</div>
</section>
