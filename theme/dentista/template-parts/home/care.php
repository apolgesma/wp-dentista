<?php
/**
 * 02 — The care menu: services as an index of expandable rows.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$dentista_services = dentista_get_services();
?>
<section class="sec care" id="care" aria-labelledby="care-title">
	<div class="container">
		<header class="care__head">
			<?php dentista_mark( '02', __( 'The care menu', 'dentista' ) ); ?>
			<h2 class="h-display" id="care-title" data-split><?php esc_html_e( 'Seven treatments. Every price on this page.', 'dentista' ); ?></h2>
			<p class="care__intro"><?php esc_html_e( 'Each line shows how long it takes and what it usually costs. Open one for what’s included.', 'dentista' ); ?></p>
		</header>

		<ol class="care__list">
			<?php
			foreach ( $dentista_services as $i => $service ) :
				$panel = 'care-panel-' . ( $i + 1 );
				?>
				<li class="care__item">
					<h3 class="care__name">
						<button class="care__toggle" type="button" aria-expanded="true" aria-controls="<?php echo esc_attr( $panel ); ?>">
							<span class="care__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="care__label"><?php echo esc_html( $service['title'] ); ?></span>
							<span class="care__metas">
								<?php if ( $service['type'] ) : ?>
									<span class="care__meta care__type"><?php echo esc_html( $service['type'] ); ?></span>
								<?php endif; ?>
								<?php if ( $service['duration'] ) : ?>
									<span class="care__meta care__dur"><?php echo esc_html( $service['duration'] ); ?></span>
								<?php endif; ?>
								<?php if ( $service['from'] ) : ?>
									<span class="care__meta care__from"><?php echo esc_html( $service['from'] ); ?></span>
								<?php endif; ?>
							</span>
							<span class="plus" aria-hidden="true"></span>
						</button>
					</h3>
					<div class="care__panel" id="<?php echo esc_attr( $panel ); ?>">
						<div class="care__clip">
							<div class="care__detail">
								<p class="care__text"><?php echo esc_html( $service['text'] ); ?></p>
								<?php if ( ! empty( $service['more'] ) ) : ?>
									<ul class="care__more">
										<?php foreach ( $service['more'] as $line ) : ?>
											<li><?php echo esc_html( $line ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<a class="care__ask" href="#contact" data-service="<?php echo esc_attr( $service['title'] ); ?>">
									<?php esc_html_e( 'Ask about this', 'dentista' ); ?> <span aria-hidden="true">→</span>
								</a>
							</div>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
