<?php
/**
 * Interlude between the founder's letter and the promises: the practice, room
 * by room, drawn in the same style as the opening story (illustrations, not
 * photographs; swap in real photography at the same 4:5 ratio if available).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dentista_rooms = array(
	array(
		'name' => __( 'The lounge', 'dentista' ),
		'fact' => __( 'Tea, a window, no waiting-room TV.', 'dentista' ),
		'svg'  => '<svg viewBox="0 0 400 500" aria-hidden="true" focusable="false">
			<rect width="400" height="500" fill="#EEE7DC"/>
			<path d="M40 330V150A95 95 0 0 1 230 150V330Z" fill="#E3E9E2"/>
			<path d="M40 290C90 268 160 262 230 280V330H40Z" fill="#B9C6B3"/>
			<path d="M40 330V150A95 95 0 0 1 230 150V330Z" fill="none" stroke="#F8F4EE" stroke-width="12"/>
			<path d="M135 58V330M40 230H230" stroke="#F8F4EE" stroke-width="6"/>
			<rect x="28" y="326" width="214" height="12" rx="4" fill="#F7F2EA"/>
			<rect y="382" width="400" height="118" fill="#D7C9B5"/>
			<rect y="378" width="400" height="8" fill="#EAE2D6"/>
			<path d="M60 386H230L330 500H130Z" fill="#FFFDF8" opacity=".35"/>
			<path d="M326 300C316 244 326 200 350 178C356 222 350 266 336 300Z" fill="#7F9479"/>
			<path d="M332 302C306 266 286 254 262 252C276 280 300 298 328 306Z" fill="#94A68E"/>
			<path d="M296 296H368L360 384H304Z" fill="#C98763"/>
			<path d="M230 440C230 410 244 400 272 400H352C378 400 386 412 386 432V470H230Z" fill="#C7B297"/>
			<rect x="340" y="300" width="56" height="170" rx="26" fill="#BBA58A"/>
			<rect x="222" y="418" width="178" height="54" rx="22" fill="#D2BFA5"/>
			<path d="M240 470L234 494M380 470L388 494" stroke="#9C7550" stroke-width="6" stroke-linecap="round"/>
			<ellipse cx="150" cy="492" rx="28" ry="5" fill="#9C7550"/>
			<rect x="147" y="410" width="6" height="82" fill="#9C7550"/>
			<ellipse cx="150" cy="408" rx="52" ry="10" fill="#B98E63"/>
			<ellipse cx="140" cy="400" rx="20" ry="4" fill="#F8F5EF"/>
			<path d="M126 376H154V388A14 14 0 0 1 126 388Z" fill="#FBF8F2" stroke="#D9CFC1" stroke-width="1.5"/>
			<path d="M154 379C162 379 162 390 153 390" fill="none" stroke="#D9CFC1" stroke-width="2.5"/>
			<g class="v-steam" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" fill="none"><path d="M136 366C130 358 142 352 136 342"/><path d="M146 364C140 356 152 350 146 338"/></g>
		</svg>',
	),
	array(
		'name' => __( 'Room 2', 'dentista' ),
		'fact' => __( 'A window, a weighted blanket and headphones by the chair.', 'dentista' ),
		'svg'  => '<svg viewBox="0 0 400 500" aria-hidden="true" focusable="false">
			<rect width="400" height="500" fill="#E9E1D4"/>
			<rect x="196" y="70" width="170" height="190" fill="#E3E9E2"/>
			<path d="M196 214C250 196 310 196 366 210V260H196Z" fill="#B9C6B3"/>
			<g fill="#8A9A86" opacity=".6"><ellipse cx="300" cy="150" rx="34" ry="24"/><ellipse cx="330" cy="124" rx="26" ry="18"/><path d="M314 260C312 210 306 180 296 158" stroke="#7B6A55" stroke-width="4" fill="none"/></g>
			<rect x="196" y="70" width="170" height="190" fill="none" stroke="#F8F4EE" stroke-width="10"/>
			<path d="M281 70V260" stroke="#F8F4EE" stroke-width="6"/>
			<rect y="372" width="400" height="128" fill="#D3C4AE"/>
			<rect y="368" width="400" height="8" fill="#E7DED0"/>
			<path d="M60 -10V60L150 128" stroke="#3B3A36" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
			<g transform="rotate(-14 160 138)"><rect x="120" y="126" width="84" height="24" rx="12" fill="#2B2A27"/><rect x="130" y="146" width="64" height="5" rx="2.5" fill="#FFE3B8"/></g>
			<ellipse cx="200" cy="478" rx="130" ry="9" fill="#3A2F22" opacity=".1"/>
			<rect x="182" y="466" width="110" height="10" rx="5" fill="#2B2A27"/>
			<path d="M226 360H248L244 468H230Z" fill="#3B3A36"/>
			<path d="M96 312L196 350H284L350 396" fill="none" stroke="#8D9D89" stroke-width="30" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M96 302L196 340H284" fill="none" stroke="#A3B19F" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
			<ellipse cx="66" cy="296" rx="26" ry="14" transform="rotate(20 66 296)" fill="#7D8D79"/>
			<path d="M214 372H262" stroke="#3B3A36" stroke-width="8" stroke-linecap="round"/>
			<rect x="212" y="318" width="70" height="12" rx="4" fill="#E4C6AE"/>
			<rect x="216" y="306" width="62" height="12" rx="4" fill="#D9B79C"/>
			<path d="M222 312H270" stroke="#C49F84" stroke-width="1.5"/>
			<path d="M50 220V248" stroke="#B98E63" stroke-width="3"/>
			<path d="M36 262A15 15 0 0 1 64 262" fill="none" stroke="#2B2A27" stroke-width="4" stroke-linecap="round"/>
			<rect x="31" y="258" width="10" height="16" rx="4.5" fill="#2B2A27"/><rect x="59" y="258" width="10" height="16" rx="4.5" fill="#2B2A27"/>
		</svg>',
	),
	array(
		'name' => __( 'The scan', 'dentista' ),
		'fact' => __( 'A 3D scan in about four minutes, shown to you on screen.', 'dentista' ),
		'svg'  => '<svg viewBox="0 0 400 500" aria-hidden="true" focusable="false">
			<rect width="400" height="500" fill="#2A2926"/>
			<rect y="390" width="400" height="110" fill="#3A3833"/>
			<rect x="50" y="90" width="300" height="210" rx="10" fill="#1F1E1C" stroke="#4A4740" stroke-width="3"/>
			<g stroke="#FFFFFF" stroke-opacity=".06"><path d="M50 140H350M50 190H350M50 240H350M110 90V300M170 90V300M230 90V300M290 90V300"/></g>
			<path d="M160 150C160 122 180 114 192 124C198 116 210 116 216 124C228 114 248 122 248 150C248 174 242 186 240 198C238 230 232 270 222 270C214 270 214 230 204 218C194 230 194 270 186 270C176 270 170 230 168 198C166 186 160 174 160 150Z" fill="none" stroke="#F2EEE7" stroke-width="2"/>
			<g stroke="#EDE6DB" stroke-opacity=".35" fill="none"><path d="M158 162Q204 170 250 162"/><path d="M160 182Q204 190 248 182"/><path d="M164 202Q204 210 244 202"/><path d="M204 124V218"/></g>
			<rect x="150" y="226" width="110" height="2" fill="#D9895F"/>
			<path d="M240 160H290" stroke="#D9895F" stroke-width="1.2"/><circle cx="240" cy="160" r="3" fill="#D9895F"/>
			<text x="294" y="164" class="v-label v-label--light" style="font-size:9px">MARGIN</text>
			<rect x="70" y="276" width="260" height="3" rx="1.5" fill="#FFFFFF" opacity=".12"/><rect x="70" y="276" width="190" height="3" rx="1.5" fill="#D9895F"/>
			<path d="M190 300H210V370H190Z" fill="#4A4740"/><rect x="150" y="366" width="100" height="10" rx="5" fill="#4A4740"/>
			<path d="M290 420C300 404 330 400 350 408L372 420C380 426 374 434 366 432L300 434C290 434 286 428 290 420Z" fill="#B9B2A6"/>
			<rect x="60" y="410" width="120" height="8" rx="4" fill="#4A4740"/>
		</svg>',
	),
);
?>
<section class="sec place" id="place" aria-labelledby="place-title">
	<div class="container">
		<div class="place__head">
			<h2 class="h-mid" id="place-title"><?php esc_html_e( 'Two treatment rooms, one lounge, no waiting-room TV.', 'dentista' ); ?></h2>
			<p class="place__text"><?php esc_html_e( 'We book fewer patients a day so the rooms stay quiet. Every one of them has a window.', 'dentista' ); ?></p>
		</div>
		<ul class="place__rooms">
			<?php foreach ( $dentista_rooms as $room ) : ?>
				<li class="room">
					<figure class="room__fig">
						<div class="room__art"><?php echo $room['svg']; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed theme markup. ?></div>
						<figcaption><span class="room__name"><?php echo esc_html( $room['name'] ); ?></span> <span class="room__fact"><?php echo esc_html( $room['fact'] ); ?></span></figcaption>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="fine place__fine"><?php esc_html_e( 'Illustrations of the concept practice.', 'dentista' ); ?></p>
	</div>
</section>
