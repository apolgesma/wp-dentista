<?php
/**
 * Signature chapter: "Your first visit, minute by minute".
 *
 * A pinned, scroll-scrubbed scene (GSAP ScrollTrigger, assets/js/visit.js).
 * Without JS, or with reduced motion, it becomes a readable vertical story
 * with a sticky illustration that switches state per step (no animation).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$visit_steps = dentista_defaults( 'visit_steps' );
$visit_base  = is_front_page() ? '' : home_url( '/' );
?>
<section class="visit" id="visit" data-visit data-gsap="<?php echo esc_attr( dentista_lazy_scripts() ); ?>" aria-labelledby="visit-title">
	<?php // Pin spacer rendered up front: ScrollTrigger uses it instead of wrapping (moving) the pinned scene. ?>
	<div class="visit__spacer"><div class="visit__pin">

		<?php
		// Quick start, written as a sentence: two answers that carry over to the
		// request form (#contact). It never submits or books anything. Keys match
		// the form's service options and "when" values.
		$visit_reasons = array(
			'A first checkup' => __( 'a checkup and clean', 'dentista' ),
			'Emergencies'     => __( 'help, something hurts', 'dentista' ),
			'Whitening'       => __( 'whiter teeth', 'dentista' ),
			'Clear aligners'  => __( 'straighter teeth', 'dentista' ),
			'Not sure yet'    => __( 'to talk it through', 'dentista' ),
		);
		$visit_when    = array(
			'Weekday morning'   => __( 'on a weekday morning', 'dentista' ),
			'Weekday afternoon' => __( 'on a weekday afternoon', 'dentista' ),
			'Saturday'          => __( 'on a Saturday', 'dentista' ),
			'Any time'          => __( 'whenever suits', 'dentista' ),
		);
		?>
		<!-- Opening: the arrival scene seen through an arched window. Scrolling opens the window into the story. -->
		<header class="visit__hero">
			<div class="hero__window" aria-hidden="true"></div>
			<div class="hero__copy">
				<p class="kicker"><?php esc_html_e( 'Dentista · Downtown Austin', 'dentista' ); ?></p>
				<h1 id="visit-title" class="visit__hero-title"><?php echo wp_kses( dentista_opt( 'hero_title' ), array( 'em' => array(), 'br' => array() ) ); ?></h1>
				<p class="visit__hero-text"><?php echo esc_html( dentista_opt( 'hero_text' ) ); ?></p>

				<div class="visit__start" id="visit-start" role="group" aria-label="<?php esc_attr_e( 'Start a request', 'dentista' ); ?>">
					<p class="start__sentence">
						<label for="start-reason"><?php esc_html_e( 'I’d like', 'dentista' ); ?></label>
						<select id="start-reason" data-start-reason>
							<?php foreach ( $visit_reasons as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select><span class="start__comma" data-start-when-wrap>,
						<label class="screen-reader-text" for="start-when"><?php esc_html_e( 'When suits you?', 'dentista' ); ?></label>
						<select id="start-when" data-start-when>
							<?php foreach ( $visit_when as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>"<?php echo 'Any time' === $value ? ' selected' : ''; ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select></span>.
					</p>
					<div class="start__go" data-start-routine>
						<a class="btn btn--clay" href="<?php echo esc_url( $visit_base . '#contact' ); ?>" data-start-go><?php esc_html_e( 'Find a time', 'dentista' ); ?> <span aria-hidden="true">&rarr;</span></a>
						<a class="visit__hero-phone" href="<?php echo esc_url( dentista_tel() ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'or call %s', 'dentista' ), dentista_opt( 'phone' ) ) ); ?></a>
					</div>
					<div class="start__go" data-start-urgent hidden>
						<a class="btn btn--clay" href="<?php echo esc_url( dentista_tel() ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'Call %s', 'dentista' ), dentista_opt( 'phone' ) ) ); ?></a>
						<p class="start__note"><?php esc_html_e( 'Please call rather than writing: same-day slots are kept free every morning.', 'dentista' ); ?></p>
					</div>
				</div>
			</div>
			<div class="hero__foot">
				<ul class="visit__proof">
					<li><?php esc_html_e( 'New patients seen this week', 'dentista' ); ?></li>
					<li><?php esc_html_e( 'Most PPO plans, or our in-house plan', 'dentista' ); ?></li>
					<li><?php esc_html_e( 'Open six days, early and late', 'dentista' ); ?></li>
				</ul>
				<p class="visit__cue" aria-hidden="true"><span></span><?php esc_html_e( 'Scroll — your first visit, minute by minute', 'dentista' ); ?></p>
			</div>
		</header>

		<div class="visit__frame">

			<figure class="visit__visual" data-state="1" aria-hidden="true">
				<svg class="visit__svg" viewBox="0 0 720 800" preserveAspectRatio="xMidYMid slice" focusable="false">
					<defs>
						<linearGradient id="v-sky-g" x1="0" y1="0" x2="0" y2="1">
							<stop offset="0" stop-color="#E3E9E2"/>
							<stop offset=".7" stop-color="#F3ECDF"/>
							<stop offset="1" stop-color="#F7E6CF"/>
						</linearGradient>
						<linearGradient id="v-beam-g" x1="0" y1="0" x2="0" y2="1">
							<stop offset="0" stop-color="#FFFDF8" stop-opacity=".85"/>
							<stop offset="1" stop-color="#FFFDF8" stop-opacity="0"/>
						</linearGradient>
						<linearGradient id="v-glow-g" x1="0" y1="0" x2="0" y2="1">
							<stop offset="0" stop-color="#FFE3B8" stop-opacity=".85"/>
							<stop offset="1" stop-color="#FFE3B8" stop-opacity="0"/>
						</linearGradient>
						<linearGradient id="v-scanline-g" x1="0" y1="0" x2="0" y2="1">
							<stop offset="0" stop-color="#D9895F" stop-opacity="0"/>
							<stop offset="1" stop-color="#D9895F" stop-opacity=".35"/>
						</linearGradient>
						<filter id="v-soft" x="-20%" y="-20%" width="140%" height="150%">
							<feDropShadow dx="0" dy="14" stdDeviation="16" flood-color="#3A2F22" flood-opacity=".18"/>
						</filter>
						<clipPath id="v-scan-clip"><circle id="v-scan-circle" cx="200" cy="500" r="0"/></clipPath>
						<clipPath id="v-tooth-clip"><path d="M250 300C250 230 300 210 330 235C345 215 375 215 390 235C420 210 470 230 470 300C470 360 455 390 450 420C445 500 430 600 405 600C385 600 385 500 360 470C335 500 335 600 315 600C290 600 275 500 270 420C265 390 250 360 250 300Z"/></clipPath>
					</defs>

					<!-- ROOM (always present) -->
					<g id="v-room">
						<rect width="720" height="800" fill="#EEE7DC"/>
						<path d="M318 120L470 96V430L318 470Z" fill="#FFFFFF" opacity=".22"/>
						<g stroke="#FFFFFF" stroke-opacity=".45" stroke-width="1.5">
							<path d="M340 118H720M0 640"/>
							<path d="M360 262H720"/>
							<path d="M340 404H720"/>
							<path d="M520 118V262M610 262V404M430 404V552"/>
						</g>
						<!-- window -->
						<path d="M80 470V200A115 115 0 0 1 310 200V470Z" fill="url(#v-sky-g)"/>
						<path d="M80 420C130 392 200 384 310 404V470H80Z" fill="#B9C6B3" opacity=".55"/>
						<g id="v-tree" fill="#8A9A86" opacity=".55">
							<path d="M262 470C258 400 248 330 226 270" stroke="#7B6A55" stroke-width="5" fill="none"/>
							<path d="M246 340C222 326 210 300 214 280" stroke="#7B6A55" stroke-width="3" fill="none"/>
							<ellipse cx="214" cy="262" rx="34" ry="22"/>
							<ellipse cx="248" cy="236" rx="28" ry="20"/>
							<ellipse cx="200" cy="300" rx="24" ry="16"/>
							<ellipse cx="270" cy="290" rx="22" ry="15"/>
						</g>
						<path d="M80 470V200A115 115 0 0 1 310 200V470Z" fill="none" stroke="#F8F4EE" stroke-width="14"/>
						<path d="M195 92V470M80 330H310" stroke="#F8F4EE" stroke-width="7"/>
						<rect x="64" y="464" width="262" height="14" rx="4" fill="#F7F2EA"/>
						<!-- wall art -->
						<path d="M462 330V222A58 58 0 0 1 578 222V330Z" fill="#E2D5C2" stroke="#F8F4EE" stroke-width="7"/>
						<circle id="v-sun" cx="520" cy="248" r="20" fill="#B4673F" opacity=".85"/>
						<path d="M466 296C496 282 540 280 574 292V326H466Z" fill="#C9B79E"/>
						<!-- floor -->
						<rect y="552" width="720" height="248" fill="#D7C9B5"/>
						<rect y="548" width="720" height="10" fill="#EAE2D6"/>
						<g stroke="#BFAE96" stroke-opacity=".45" stroke-width="1.5">
							<path d="M0 604H720M0 664H720M0 738H720"/>
						</g>
						<!-- sunlight from the window, drifts as time passes -->
						<path id="v-beam" d="M92 558H300L468 800H176Z" fill="url(#v-beam-g)"/>
						<!-- plant -->
						<g id="v-plant">
							<path d="M640 548C626 470 640 410 672 380C680 440 672 500 654 548Z" fill="#7F9479"/>
							<path d="M646 552C610 500 580 484 548 482C566 520 600 546 640 556Z" fill="#94A68E"/>
							<path d="M652 552C668 500 690 480 716 474C708 512 684 540 656 556Z" fill="#6E8368"/>
							<path d="M612 552H690L680 640H622Z" fill="#C98763"/>
						</g>
						<rect id="v-warm" width="720" height="800" fill="#F4C99A" opacity="0" style="mix-blend-mode:multiply"/>
					</g>

					<!-- 00:00 ARRIVE -->
					<g id="v-arrive" data-layer="arrive">
						<ellipse cx="520" cy="742" rx="150" ry="12" fill="#3A2F22" opacity=".08"/>
						<!-- lounge chair -->
						<path d="M440 640C440 604 456 592 490 592H600C630 592 640 606 640 630V676H440Z" fill="#C7B297"/>
						<rect x="586" y="470" width="66" height="206" rx="30" fill="#BBA58A"/>
						<rect x="430" y="612" width="236" height="64" rx="26" fill="#D2BFA5"/>
						<path d="M452 676L444 740M640 676L650 740" stroke="#9C7550" stroke-width="7" stroke-linecap="round"/>
						<!-- side table + tea -->
						<ellipse cx="340" cy="708" rx="36" ry="7" fill="#9C7550"/>
						<rect x="336" y="604" width="8" height="104" fill="#9C7550"/>
						<ellipse cx="340" cy="602" rx="66" ry="12" fill="#B98E63"/>
						<ellipse cx="324" cy="592" rx="26" ry="5" fill="#F8F5EF"/>
						<path d="M306 562H342V576A18 18 0 0 1 306 576Z" fill="#FBF8F2" stroke="#D9CFC1" stroke-width="1.5"/>
						<path d="M342 566C352 566 352 580 341 580" fill="none" stroke="#D9CFC1" stroke-width="3"/>
						<ellipse cx="324" cy="563" rx="17" ry="3" fill="#B98E63"/>
						<g class="v-steam" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" fill="none" opacity=".9">
							<path d="M318 550C310 540 326 532 318 520"/>
							<path d="M330 548C322 538 338 530 330 516"/>
						</g>
						<!-- "forms done" card -->
						<g transform="rotate(-6 384 584)">
							<rect x="356" y="570" width="58" height="30" rx="3" fill="#FFFFFF"/>
							<path d="M366 586l5 5 9-10" stroke="#8A9A86" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M386 582H404M386 590H400" stroke="#D8CDBD" stroke-width="2"/>
						</g>
					</g>

					<!-- TREATMENT CHAIR (05:00 onward) -->
					<g id="v-chair" data-layer="chair">
						<ellipse cx="450" cy="752" rx="210" ry="14" fill="#3A2F22" opacity=".1"/>
						<!-- base + column -->
						<rect x="390" y="736" width="150" height="14" rx="7" fill="#2B2A27"/>
						<path d="M452 612H480L476 740H456Z" fill="#3B3A36"/>
						<rect x="430" y="604" width="72" height="16" rx="6" fill="#2B2A27"/>
						<!-- one continuous reclined upholstery form: headrest, back, seat, leg rest -->
						<path d="M168 494C166 478 180 468 198 470L242 474C258 476 266 488 262 500L270 504L420 548C450 556 500 556 548 558L664 600C682 606 688 626 674 636C668 640 660 640 652 638L548 610C500 610 452 610 418 604L262 556C250 554 240 546 238 534L204 528C184 526 170 512 168 494Z" fill="#8D9D89"/>
						<path d="M176 492C182 480 196 476 214 478" stroke="#B5C2B1" stroke-width="2" fill="none" stroke-linecap="round" opacity=".7"/>
						<path d="M280 518L416 558M432 564L540 568M560 572L652 608" stroke="#B5C2B1" stroke-width="2" stroke-dasharray="3 7" stroke-linecap="round" opacity=".75"/>
						<!-- oak armrest -->
						<rect x="404" y="530" width="132" height="12" rx="6" fill="#B98E63"/>
						<rect x="458" y="540" width="9" height="18" rx="3" fill="#9C7550"/>
						<!-- the patient, reclined: head on the headrest (body is under the blanket) -->
						<g id="v-person">
							<circle cx="212" cy="452" r="23" fill="#4A3B30"/>
							<ellipse cx="226" cy="460" rx="19" ry="20" fill="#C9A07F"/>
							<path d="M243 452C248 452 250 458 245 462" fill="#C9A07F"/>
							<path d="M238 476C246 482 256 486 268 488L262 500C248 498 238 492 232 484Z" fill="#C9A07F"/>
						</g>
					</g>

					<!-- COMFORT: blanket, headphones, pause signal -->
					<g id="v-comfort" data-layer="comfort">
						<!-- weighted blanket draped over the body: chest, bent knees, feet -->
						<g id="v-blanket">
							<path d="M258 490C286 472 338 470 382 490C430 510 480 520 518 520C540 502 574 504 590 528C606 550 630 554 648 550C664 546 680 566 674 592L668 642C640 642 602 630 560 624C504 616 454 612 418 606L262 562C248 556 244 536 248 518C250 504 252 496 258 490Z" fill="#E4C6AE"/>
							<path d="M330 482C336 512 336 540 328 568M450 514C456 546 456 584 448 610M552 512C566 548 566 588 556 622" stroke="#CDA68A" stroke-width="2" fill="none" stroke-linecap="round"/>
							<path d="M262 562L418 606C454 612 504 616 560 624C602 630 640 642 668 642" stroke="#C99F82" stroke-width="2.5" fill="none"/>
						</g>
						<!-- noise-cancelling headphones, on the patient's head -->
						<g id="v-phones">
							<path d="M196 446A26 26 0 0 1 246 440" fill="none" stroke="#2B2A27" stroke-width="5" stroke-linecap="round"/>
							<rect x="214" y="452" width="15" height="22" rx="6.5" fill="#2B2A27"/>
						</g>
					</g>
					<!-- the patient raises a hand: we pause -->
					<g id="v-pause" data-layer="pause">
						<path d="M286 492C296 470 302 448 308 424" stroke="#A8937A" stroke-width="15" stroke-linecap="round" fill="none"/>
						<path d="M302 428C298 418 300 404 304 396C306 390 312 390 312 396V388C312 382 319 382 320 388V384C321 378 328 378 328 385V392C330 387 336 388 336 394V412C336 424 328 432 318 432H312C307 432 304 430 302 428Z" fill="#C9A07F"/>
						<circle class="v-pulse" cx="318" cy="408" r="34" fill="none" stroke="#2B2A27" stroke-width="1.5"/>
						<rect x="222" y="334" width="192" height="28" rx="14" fill="#FBF9F5" filter="url(#v-soft)"/>
						<text x="318" y="352" text-anchor="middle" class="v-label">RAISE A HAND = PAUSE</text>
					</g>

					<!-- CLEAN: overhead lamp + tray -->
					<g id="v-lamp" data-layer="lamp">
						<path id="v-glow" d="M316 252L396 240L360 540L150 540Z" fill="url(#v-glow-g)"/>
						<path d="M612 -10V96L420 214" stroke="#3B3A36" stroke-width="9" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
						<circle cx="612" cy="96" r="9" fill="#2B2A27"/>
						<g transform="rotate(-12 360 232)">
							<rect x="304" y="214" width="120" height="34" rx="17" fill="#2B2A27"/>
							<rect x="318" y="242" width="92" height="7" rx="3.5" fill="#FFE3B8"/>
						</g>
					</g>

					<!-- 15:00 SCAN (revealed by an expanding circle) -->
					<g id="v-scan" data-layer="scan" clip-path="url(#v-scan-clip)">
						<rect width="720" height="800" fill="#1F1E1C"/>
						<g stroke="#FFFFFF" stroke-opacity=".05">
							<path d="M0 120H720M0 200H720M0 280H720M0 360H720M0 440H720M0 520H720M0 600H720M0 680H720"/>
							<path d="M120 0V800M200 0V800M280 0V800M360 0V800M440 0V800M520 0V800M600 0V800"/>
						</g>
						<g stroke="#F2EEE7" stroke-width="2" fill="none" opacity=".7">
							<path d="M160 190V160H190M560 190V160H530M160 650V680H190M560 650V680H530"/>
						</g>
						<text x="160" y="140" class="v-label v-label--light">3D SCAN · LOWER RIGHT 46</text>
						<text id="v-scan-pct" x="560" y="140" text-anchor="end" class="v-label v-label--light">0%</text>
						<g clip-path="url(#v-tooth-clip)">
							<g id="v-contours" stroke="#EDE6DB" stroke-width="1.2" fill="none" opacity=".4">
								<path d="M230 250Q360 268 490 250"/><path d="M230 274Q360 292 490 274"/><path d="M230 298Q360 316 490 298"/>
								<path d="M230 322Q360 340 490 322"/><path d="M230 346Q360 364 490 346"/><path d="M230 370Q360 388 490 370"/>
								<path d="M230 394Q360 412 490 394"/><path d="M230 418Q360 436 490 418"/><path d="M230 442Q360 460 490 442"/>
								<path d="M230 466Q360 484 490 466"/><path d="M230 490Q360 508 490 490"/><path d="M230 514Q360 532 490 514"/>
								<path d="M230 538Q360 556 490 538"/><path d="M230 562Q360 580 490 562"/><path d="M230 586Q360 604 490 586"/>
								<path d="M300 220Q290 420 312 610"/><path d="M360 220V610"/><path d="M420 220Q430 420 408 610"/>
							</g>
						</g>
						<path id="v-tooth" pathLength="1" d="M250 300C250 230 300 210 330 235C345 215 375 215 390 235C420 210 470 230 470 300C470 360 455 390 450 420C445 500 430 600 405 600C385 600 385 500 360 470C335 500 335 600 315 600C290 600 275 500 270 420C265 390 250 360 250 300Z" fill="none" stroke="#F2EEE7" stroke-width="2.5" stroke-linejoin="round"/>
						<g id="v-scanline">
							<rect x="190" y="150" width="340" height="60" fill="url(#v-scanline-g)"/>
							<rect x="190" y="208" width="340" height="2.5" fill="#D9895F"/>
						</g>
						<g class="v-callout">
							<path d="M262 300H182" stroke="#D9895F" stroke-width="1.5"/><circle cx="262" cy="300" r="4" fill="#D9895F"/>
							<text x="178" y="296" text-anchor="end" class="v-label v-label--light">ENAMEL</text>
							<text x="178" y="314" text-anchor="end" class="v-label v-label--muted">1.8 MM</text>
						</g>
						<g class="v-callout">
							<path d="M458 360H540" stroke="#D9895F" stroke-width="1.5"/><circle cx="458" cy="360" r="4" fill="#D9895F"/>
							<text x="546" y="356" class="v-label v-label--light">MARGIN</text>
							<text x="546" y="374" class="v-label v-label--muted">HEALTHY</text>
						</g>
						<g class="v-callout">
							<path d="M432 520H540" stroke="#D9895F" stroke-width="1.5"/><circle cx="432" cy="520" r="4" fill="#D9895F"/>
							<text x="546" y="516" class="v-label v-label--light">BITE MAP</text>
							<text x="546" y="534" class="v-label v-label--muted">42 POINTS</text>
						</g>
						<rect x="160" y="708" width="400" height="3" rx="1.5" fill="#FFFFFF" opacity=".12"/>
						<rect id="v-scan-bar" x="160" y="708" width="400" height="3" rx="1.5" fill="#D9895F"/>
					</g>

					<!-- 50:00 PLAN -->
					<rect id="v-dim" data-layer="plan" width="720" height="800" fill="#1F1E1C" opacity=".22"/>
					<g id="v-sheet" data-layer="plan">
						<g filter="url(#v-soft)">
							<rect x="170" y="140" width="380" height="520" rx="10" fill="#FBF9F5"/>
						</g>
						<text x="210" y="196" class="v-label">CARE PLAN · SAMPLE</text>
						<text x="210" y="238" class="v-title">Your first visit</text>
						<text x="210" y="264" class="v-small">Prices after typical PPO coverage</text>
						<path d="M210 288H510" stroke="#D8CDBD" stroke-width="1.5"/>
						<g class="v-item">
							<circle cx="218" cy="326" r="8" fill="#E5EBE3"/><path d="M214 326l3 3 5-6" stroke="#6E8368" stroke-width="2" fill="none" stroke-linecap="round"/>
							<text x="236" y="331" class="v-body">Exam &amp; 3D scan</text>
							<text x="510" y="331" text-anchor="end" class="v-body v-muted">Covered</text>
						</g>
						<g class="v-item">
							<circle cx="218" cy="374" r="8" fill="#E5EBE3"/><path d="M214 374l3 3 5-6" stroke="#6E8368" stroke-width="2" fill="none" stroke-linecap="round"/>
							<text x="236" y="379" class="v-body">Cleaning</text>
							<text x="510" y="379" text-anchor="end" class="v-body v-muted">Covered</text>
						</g>
						<g class="v-item">
							<circle cx="218" cy="422" r="8" fill="#E8E1D6"/><circle cx="218" cy="422" r="3" fill="#2B2A27"/>
							<text x="236" y="427" class="v-body">Small filling, lower right</text>
							<text x="510" y="427" text-anchor="end" class="v-body">$48</text>
						</g>
						<g class="v-item">
							<circle cx="218" cy="470" r="8" fill="none" stroke="#D8CDBD" stroke-width="1.5"/>
							<text x="236" y="475" class="v-body v-muted">Whitening (optional)</text>
							<text x="510" y="475" text-anchor="end" class="v-body v-muted">Whenever</text>
						</g>
						<path d="M210 506H510" stroke="#D8CDBD" stroke-width="1.5"/>
						<text x="210" y="548" class="v-small">Your estimate today</text>
						<text id="v-total" x="510" y="556" text-anchor="end" class="v-total">$48</text>
						<path id="v-sign" pathLength="1" d="M212 612C226 590 236 590 238 606C240 622 250 596 262 594C274 592 266 616 280 612C292 608 300 596 312 600C322 604 318 614 332 610" stroke="#2B2A27" stroke-width="2" fill="none" stroke-linecap="round"/>
						<text x="510" y="616" text-anchor="end" class="v-small">Dr. Leah Navarro, DDS</text>
					</g>
				</svg>
				<p class="visit__caption"><span data-visit-caption><?php echo esc_html( $visit_steps[1]['caption'] ); ?></span></p>
			</figure>

			<div class="visit__copy">
				<div class="visit__clock" aria-hidden="true">
					<p class="visit__time" data-visit-time>00:00</p>
					<div class="visit__clock-meta">
						<svg class="visit__dial" viewBox="0 0 64 64" width="64" height="64" focusable="false">
							<circle cx="32" cy="32" r="28" fill="none" stroke="currentColor" stroke-opacity=".16" stroke-width="3"/>
							<circle class="visit__dial-arc" cx="32" cy="32" r="28" fill="none" stroke="currentColor" stroke-width="3.5" pathLength="60" stroke-dasharray="60" stroke-dashoffset="60" transform="rotate(-90 32 32)"/>
						</svg>
						<span><?php esc_html_e( 'of a 60-minute first visit', 'dentista' ); ?></span>
					</div>
				</div>

				<ol class="visit__steps">
					<?php foreach ( $visit_steps as $i => $step ) : ?>
						<li class="visit__step" data-step="<?php echo esc_attr( $i ); ?>" data-minute="<?php echo esc_attr( $step['minute'] ); ?>" data-caption="<?php echo esc_attr( $step['caption'] ); ?>">
							<p class="visit__kicker"><span><?php echo esc_html( sprintf( '%02d:00', $step['minute'] ) ); ?></span> <?php echo esc_html( $step['label'] ); ?></p>
							<h3 class="visit__title"><?php echo esc_html( $step['title'] ); ?></h3>
							<p class="visit__text"><?php echo esc_html( $step['text'] ); ?></p>
							<ul class="visit__notes">
								<?php foreach ( $step['notes'] as $note ) : ?>
									<li><?php echo esc_html( $note ); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php if ( count( $visit_steps ) - 1 === $i ) : ?>
								<a class="btn btn--clay visit__cta" href="<?php echo esc_url( $visit_base . '#contact' ); ?>"><?php echo esc_html( dentista_opt( 'booking_label' ) ); ?> <span aria-hidden="true">&rarr;</span></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>

				<nav class="visit__rail" aria-label="<?php esc_attr_e( 'Steps of your first visit', 'dentista' ); ?>">
					<?php foreach ( $visit_steps as $i => $step ) : ?>
						<button type="button" data-goto="<?php echo esc_attr( $i ); ?>"><span><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span> <?php echo esc_html( $step['label'] ); ?></button>
					<?php endforeach; ?>
				</nav>
			</div>

		</div>
	</div></div>
</section>
