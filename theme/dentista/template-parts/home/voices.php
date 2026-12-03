<?php
/**
 * 06 — In their words: one large quote at a time.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$dentista_voices = dentista_get_testimonials();
$dentista_total  = count( $dentista_voices );
?>
<section class="sec voices" id="voices" aria-labelledby="voices-title">
	<div class="container">
		<div class="voices__top">
			<?php dentista_mark( '06', __( 'In their words', 'dentista' ) ); ?>
			<h2 class="screen-reader-text" id="voices-title"><?php esc_html_e( 'What patients say', 'dentista' ); ?></h2>
		</div>

		<div class="voices__stage" data-voices aria-live="polite">
			<?php foreach ( $dentista_voices as $i => $voice ) : ?>
				<figure class="voice<?php echo 0 === $i ? ' is-active' : ''; ?>">
					<blockquote class="voice__quote"><p><?php echo esc_html( '“' . $voice['quote'] . '”' ); ?></p></blockquote>
					<figcaption class="voice__by">
						<span class="voice__name"><?php echo esc_html( $voice['name'] ); ?></span>
						<?php if ( $voice['role'] ) : ?>
							<span class="voice__role"><?php echo esc_html( $voice['role'] ); ?></span>
						<?php endif; ?>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>

		<div class="voices__foot">
			<?php if ( $dentista_total > 1 ) : ?>
				<div class="voices__controls" data-voices-controls hidden>
					<button class="voices__btn" type="button" data-voices-prev aria-label="<?php esc_attr_e( 'Previous review', 'dentista' ); ?>"><span aria-hidden="true">←</span></button>
					<p class="voices__count"><span data-voices-current>01</span> <span aria-hidden="true">/</span><span class="screen-reader-text"><?php esc_html_e( 'of', 'dentista' ); ?></span> <?php echo esc_html( sprintf( '%02d', $dentista_total ) ); ?></p>
					<button class="voices__btn" type="button" data-voices-next aria-label="<?php esc_attr_e( 'Next review', 'dentista' ); ?>"><span aria-hidden="true">→</span></button>
					<span class="voices__bar" aria-hidden="true"><i data-voices-bar></i></span>
				</div>
			<?php endif; ?>
			<p class="fine"><?php esc_html_e( 'Sample reviews written for this concept.', 'dentista' ); ?></p>
		</div>
	</div>
</section>
