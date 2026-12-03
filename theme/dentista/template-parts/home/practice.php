<?php
/**
 * 03 — A note from the founder, with the practice's numbers in the margin.
 *
 * The founder, letter and figures are fictional samples.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sec practice" id="practice" aria-labelledby="practice-title">
	<div class="container practice__grid">
		<div class="practice__aside">
			<?php dentista_mark( '03', __( 'A note from the founder', 'dentista' ) ); ?>
			<figure class="practice__portrait">
				<svg viewBox="0 0 240 300" role="img" aria-labelledby="portrait-title">
					<title id="portrait-title"><?php esc_html_e( 'Illustrated portrait of Dr. Leah Navarro', 'dentista' ); ?></title>
					<path d="M0 300V112A120 112 0 0 1 240 112V300Z" fill="#E2D5C2"/>
					<path d="M0 300V250C60 232 160 228 240 246V300Z" fill="#CDBFA8"/>
					<path d="M196 300C188 250 194 210 214 190C222 230 220 268 208 300Z" fill="#8A9A86"/>
					<path d="M40 300C44 240 82 218 120 218C158 218 196 240 200 300Z" fill="#F6F2EA"/>
					<path d="M104 219L120 258L136 219Z" fill="#8D9D89"/>
					<path d="M104 219L96 300M136 219L144 300" stroke="#D8CDBD" stroke-width="2"/>
					<rect x="108" y="186" width="24" height="36" rx="6" fill="#B98A68"/>
					<circle cx="120" cy="104" r="20" fill="#2F2520"/>
					<ellipse cx="120" cy="156" rx="33" ry="40" fill="#B98A68"/>
					<path d="M86 160C82 118 100 112 120 112C140 112 158 118 154 160C150 138 136 130 120 130C104 130 90 138 86 160Z" fill="#2F2520"/>
					<g fill="none" stroke="#2B2A27" stroke-width="2"><circle cx="106" cy="160" r="9"/><circle cx="134" cy="160" r="9"/><path d="M115 160H125"/></g>
				</svg>
				<figcaption class="fine"><?php esc_html_e( 'Dr. Leah Navarro, founder', 'dentista' ); ?></figcaption>
			</figure>
			<p class="practice__place"><?php esc_html_e( 'Congress Avenue, Austin', 'dentista' ); ?></p>
		</div>

		<article class="practice__letter">
			<h2 class="practice__title" id="practice-title"><?php esc_html_e( '“I opened this practice for people who dread the dentist.”', 'dentista' ); ?></h2>
			<div class="practice__body">
				<p><?php esc_html_e( 'For years I watched good people put off care because the last visit felt rushed, loud or expensive in ways nobody explained. Most of them didn’t need braver patients. They needed a slower dentist.', 'dentista' ); ?></p>
				<p><?php esc_html_e( 'So we book fewer patients a day than most practices. We explain before we act, we write prices down, and we stop the moment you ask. It isn’t a technique. It is just how we think a visit should feel.', 'dentista' ); ?></p>
				<p><?php esc_html_e( 'If it has been a while, that is fine. Come and have tea first.', 'dentista' ); ?></p>
			</div>
			<footer class="practice__sign">
				<svg class="practice__signature" viewBox="0 0 260 70" aria-hidden="true" focusable="false">
					<path d="M8 48c14-20 26-36 32-34 7 3-14 40-8 42 6 2 18-26 26-26s-6 22 0 22 14-16 20-16-2 14 4 14 10-12 16-12c5 0-1 11 5 11s9-9 14-9 2 9 8 9c9 0 16-14 26-14 7 0 2 12 9 12 10 0 22-10 34-12 12-1 26 4 46 0" />
				</svg>
				<p><span class="practice__name"><?php esc_html_e( 'Dr. Leah Navarro, DDS', 'dentista' ); ?></span> <?php esc_html_e( 'Founder', 'dentista' ); ?></p>
			</footer>
		</article>

		<aside class="practice__margin" aria-label="<?php esc_attr_e( 'The practice in numbers', 'dentista' ); ?>">
			<dl class="tally">
				<?php foreach ( dentista_defaults( 'stats' ) as $stat ) : ?>
					<?php $decimals = isset( $stat['decimals'] ) ? (int) $stat['decimals'] : 0; ?>
					<div class="tally__item">
						<dt><?php echo esc_html( $stat['label'] ); ?></dt>
						<dd><span data-counter="<?php echo esc_attr( $stat['value'] ); ?>" data-decimals="<?php echo esc_attr( $decimals ); ?>"><?php echo esc_html( number_format( $stat['value'], $decimals ) ); ?></span><?php echo esc_html( $stat['suffix'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<p class="fine"><?php esc_html_e( 'Sample figures for this concept.', 'dentista' ); ?></p>
		</aside>
	</div>
</section>
