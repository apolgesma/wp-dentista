<?php
/**
 * 05 — Case notes: illustrated before/after comparisons.
 *
 * The teeth are drawn in SVG from each case's shade and condition. They are
 * illustrations, not photographs of real patients.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'dentista_shade_guide' ) ) {
	/**
	 * Porcelain shade tabs, lightest to darkest (approximate screen colours).
	 *
	 * @return array Code => hex.
	 */
	function dentista_shade_guide() {
		return array(
			'B1'   => '#F4EEDC',
			'A1'   => '#EFE5CC',
			'B2'   => '#EEE2C2',
			'D2'   => '#E9DEC6',
			'A2'   => '#E8D9B5',
			'C1'   => '#E4DABF',
			'C2'   => '#DDCDA8',
			'D4'   => '#DCC9A2',
			'A3'   => '#DFC99C',
			'D3'   => '#DBC8A4',
			'B3'   => '#E0C891',
			'A3.5' => '#D8BF8A',
			'B4'   => '#D9BE82',
			'C3'   => '#CDB98F',
			'A4'   => '#CCAE7E',
			'C4'   => '#BFA274',
		);
	}
}

if ( ! function_exists( 'dentista_case_svg' ) ) {
	/**
	 * One side of a case comparison: a line drawing of the six upper front teeth
	 * in the given shade, above a shade guide with that shade lifted out.
	 *
	 * @param string $code    Shade code, e.g. "A3.5".
	 * @param string $hex     Fallback colour if the code is not in the guide.
	 * @param bool   $crooked Crowded/rotated teeth.
	 * @param bool   $chipped Chipped incisal edges.
	 * @return string SVG markup.
	 */
	function dentista_case_svg( $code, $hex, $crooked, $chipped ) {
		$paper  = '#F7F3EC';
		$ink    = '#2B2A27';
		$line   = ' stroke="' . $ink . '" stroke-opacity="0.55" stroke-width="2.2" stroke-linejoin="round"';
		$guide  = dentista_shade_guide();
		$shade  = isset( $guide[ $code ] ) ? $guide[ $code ] : $hex;
		$widths = array( 74, 70, 92, 92, 70, 74 );
		$bottom = array( 236, 230, 258, 258, 230, 236 );
		$skew   = array( // Rotation, dx, dy when crowded.
			array( -4, 4, 0 ),
			array( -12, 7, 5 ),
			array( 5, 7, 0 ),
			array( -6, -11, 2 ),
			array( 11, -5, 6 ),
			array( 3, -2, 0 ),
		);
		$x      = 69;
		$teeth  = array();
		$gum    = '';

		foreach ( $widths as $i => $w ) {
			$r  = $x + $w;
			$b  = $bottom[ $i ];
			$cx = $x + $w / 2;

			if ( 0 === $i || 5 === $i ) {
				$d = "M{$x} 40H{$r}C" . ( $r + 3 ) . ' 120 ' . ( $r + 1 ) . ' 180 ' . ( $r - 2 ) . ' ' . ( $b - 30 ) . 'Q' . ( $r - 12 ) . ' ' . ( $b - 4 ) . " {$cx} " . ( $b + 10 ) . 'Q' . ( $x + 12 ) . ' ' . ( $b - 4 ) . ' ' . ( $x + 2 ) . ' ' . ( $b - 30 ) . 'C' . ( $x - 1 ) . ' 180 ' . ( $x - 3 ) . " 120 {$x} 40Z";
			} else {
				$d = "M{$x} 40H{$r}C" . ( $r + 3 ) . ' 120 ' . ( $r + 1 ) . ' 190 ' . ( $r - 1 ) . ' ' . ( $b - 16 ) . 'Q' . ( $r - 3 ) . " {$b} " . ( $r - 16 ) . " {$b}H" . ( $x + 16 ) . 'Q' . ( $x + 3 ) . " {$b} " . ( $x + 1 ) . ' ' . ( $b - 16 ) . 'C' . ( $x - 1 ) . ' 190 ' . ( $x - 3 ) . " 120 {$x} 40Z";
			}

			$g  = '<path d="' . $d . '" fill="' . $shade . '"' . $line . '/>';
			// A soft highlight down each crown.
			$g .= sprintf( '<path d="M%.1f 110C%.1f 150 %.1f 180 %.1f %d" stroke="#fff" stroke-opacity="0.7" stroke-width="5" stroke-linecap="round" fill="none"/>', $x + $w * 0.3, $x + $w * 0.24, $x + $w * 0.26, $x + $w * 0.32, $b - 40 );
			if ( $chipped && 2 === $i ) {
				$g .= '<path d="M' . ( $r - 32 ) . ' ' . ( $b + 4 ) . 'L' . ( $r + 4 ) . ' ' . ( $b + 4 ) . 'L' . ( $r + 4 ) . ' ' . ( $b - 26 ) . 'L' . ( $r - 12 ) . ' ' . ( $b - 14 ) . 'Z" fill="' . $paper . '"/>';
				$g .= '<path d="M' . ( $r - 31 ) . " {$b}L" . ( $r - 12 ) . ' ' . ( $b - 14 ) . 'L' . ( $r - 1 ) . ' ' . ( $b - 24 ) . '" fill="none"' . $line . '/>';
			}
			if ( $chipped && 3 === $i ) {
				$g .= '<path d="M' . ( $x - 4 ) . ' ' . ( $b - 15 ) . 'L' . ( $x - 4 ) . ' ' . ( $b + 4 ) . 'L' . ( $x + 18 ) . ' ' . ( $b + 4 ) . 'Z" fill="' . $paper . '"/>';
				$g .= '<path d="M' . ( $x + 1 ) . ' ' . ( $b - 13 ) . 'L' . ( $x + 17 ) . " {$b}\" fill=\"none\"" . $line . '/>';
			}

			$transform = '';
			if ( $crooked ) {
				list( $rot, $dx, $dy ) = $skew[ $i ];
				$transform = sprintf( ' transform="translate(%d %d) rotate(%d %.1f 70)"', $dx, $dy, $rot, $cx );
			}
			$teeth[ $i ] = '<g' . $transform . '>' . $g . '</g>';

			// Gum line arches over each crown.
			$gum .= "L{$x} 112Q{$cx} 46 {$r} 112";
			$x    = $r + 6;
		}
		$edge = 'M40 28L44 40Q52 66 64 112' . $gum . 'Q588 66 596 40L600 28';

		// Crowded laterals sit behind the centrals.
		$order = $crooked ? array( 1, 4, 0, 5, 3, 2 ) : array( 0, 1, 2, 3, 4, 5 );
		$upper = '';
		foreach ( $order as $i ) {
			$upper .= $teeth[ $i ];
		}

		return '<svg viewBox="-40 -10 720 320" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">'
			. '<rect x="-40" y="-10" width="720" height="320" fill="' . $paper . '"/>'
			. $upper
			. '<path d="' . $edge . 'Z" fill="#E6D8CC"/><path d="' . $edge . '" fill="none" stroke="' . $ink . '" stroke-opacity="0.35" stroke-width="2"/>'
			. '</svg>';
	}
}

if ( ! function_exists( 'dentista_shade_strip' ) ) {
	/**
	 * The full shade guide with the case's before and after shades lifted out.
	 *
	 * @param string $from Before shade code.
	 * @param string $to   After shade code.
	 * @return string SVG markup.
	 */
	function dentista_shade_strip( $from, $to ) {
		$ink  = '#2B2A27';
		$out  = '';
		$tx   = 4;
		foreach ( dentista_shade_guide() as $tab => $col ) {
			$on    = ( $tab === $from || $tab === $to );
			$ty    = $on ? 26 : 40;
			$out  .= '<rect x="' . ( $tx + 10 ) . '" y="' . ( $ty + 34 ) . '" width="12" height="16" rx="2" fill="' . ( $on ? $ink : '#B9B0A3' ) . '"/>';
			$out  .= '<path d="M' . $tx . ' ' . ( $ty + 8 ) . 'Q' . $tx . " {$ty} " . ( $tx + 8 ) . " {$ty}H" . ( $tx + 24 ) . 'Q' . ( $tx + 32 ) . " {$ty} " . ( $tx + 32 ) . ' ' . ( $ty + 8 ) . 'V' . ( $ty + 22 ) . 'Q' . ( $tx + 32 ) . ' ' . ( $ty + 36 ) . ' ' . ( $tx + 16 ) . ' ' . ( $ty + 36 ) . 'Q' . $tx . ' ' . ( $ty + 36 ) . " {$tx} " . ( $ty + 22 ) . 'Z" fill="' . $col . '" stroke="' . $ink . '" stroke-opacity="' . ( $on ? '0.9' : '0.25' ) . '" stroke-width="' . ( $on ? '2' : '1' ) . '"/>';
			if ( $on ) {
				$label = ( $from === $to ) ? $tab : ( $tab === $from ? 'Before ' . $tab : 'After ' . $tab );
				$at    = $tx < 40 ? array( $tx, 'start' ) : ( $tx > 560 ? array( $tx + 32, 'end' ) : array( $tx + 16, 'middle' ) );
				$out  .= '<text x="' . $at[0] . '" y="16" text-anchor="' . $at[1] . '" class="shade-code">' . esc_html( $label ) . '</text>';
			}
			$tx += 39;
		}
		return '<svg class="shade-strip" viewBox="0 0 632 92" aria-hidden="true" focusable="false">' . $out . '</svg>';
	}
}

$dentista_cases = dentista_defaults( 'cases' );
?>
<section class="sec cases" id="cases" aria-labelledby="cases-title">
	<div class="container">
		<header class="cases__head">
			<div>
				<?php dentista_mark( '05', __( 'Case notes', 'dentista' ) ); ?>
				<h2 class="cases__title" id="cases-title"><?php esc_html_e( 'What changes, and how long it takes.', 'dentista' ); ?></h2>
			</div>
			<div class="cases__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Cases', 'dentista' ); ?>" hidden>
				<?php foreach ( $dentista_cases as $i => $case ) : ?>
					<button class="cases__tab" type="button" role="tab" id="case-tab-<?php echo esc_attr( $i ); ?>" aria-controls="case-<?php echo esc_attr( $i ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>>
						<?php echo esc_html( $case['title'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</header>

		<?php foreach ( $dentista_cases as $i => $case ) : ?>
			<div class="case" id="case-<?php echo esc_attr( $i ); ?>" role="tabpanel" aria-labelledby="case-tab-<?php echo esc_attr( $i ); ?>">
				<div class="case__visual">
				<div class="cases__stage" data-compare>
					<div class="cases__layer"><?php echo dentista_case_svg( $case['to'], $case['after'], false, false ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from fixed numbers and theme defaults. ?></div>
					<div class="cases__layer cases__layer--before"><?php echo dentista_case_svg( $case['from'], $case['before'], $case['crooked'], $case['chipped'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<span class="cases__tag cases__tag--before" aria-hidden="true"><?php esc_html_e( 'Before', 'dentista' ); ?></span>
					<span class="cases__tag cases__tag--after" aria-hidden="true"><?php esc_html_e( 'After', 'dentista' ); ?></span>
					<label class="screen-reader-text" for="case-range-<?php echo esc_attr( $i ); ?>"><?php esc_html_e( 'Drag to compare before and after', 'dentista' ); ?></label>
					<input class="cases__range" id="case-range-<?php echo esc_attr( $i ); ?>" type="range" min="0" max="100" value="50">
					<span class="cases__handle" aria-hidden="true"></span>
				</div>
				<figure class="case__guide"><?php echo dentista_shade_strip( $case['from'], $case['to'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><figcaption class="fine"><?php esc_html_e( 'Shade guide, lightest to darkest', 'dentista' ); ?></figcaption></figure>
				</div>

				<div class="case__notes">
					<h3 class="case__title"><?php echo esc_html( $case['title'] ); ?></h3>
					<p class="case__note"><?php echo esc_html( $case['note'] ); ?></p>
					<dl class="case__facts">
						<div><dt><?php esc_html_e( 'Patient', 'dentista' ); ?></dt><dd><?php echo esc_html( $case['who'] ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Time', 'dentista' ); ?></dt><dd><?php echo esc_html( $case['visits'] ); ?></dd></div>
						<div>
							<dt><?php esc_html_e( 'Shade', 'dentista' ); ?></dt>
							<dd class="case__shade">
								<span class="swatch" style="--c: <?php echo esc_attr( $case['before'] ); ?>"></span><?php echo esc_html( $case['from'] ); ?>
								<span aria-hidden="true">→</span><span class="screen-reader-text"><?php esc_html_e( 'to', 'dentista' ); ?></span>
								<span class="swatch" style="--c: <?php echo esc_attr( $case['after'] ); ?>"></span><?php echo esc_html( $case['to'] ); ?>
							</dd>
						</div>
					</dl>
				</div>
			</div>
		<?php endforeach; ?>

		<p class="fine cases__fine"><?php esc_html_e( 'Illustrations drawn for this concept, not photographs of real patients. Results vary from person to person.', 'dentista' ); ?></p>
	</div>
</section>
