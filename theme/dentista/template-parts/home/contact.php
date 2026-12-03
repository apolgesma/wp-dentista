<?php
/**
 * 09 — Reserve: request form with comfort preferences, details and map.
 *
 * In the WordPress theme the form emails the practice (inc/forms.php). In the
 * static preview it only validates: nothing is sent or stored.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$dentista_notice = dentista_form_notice();
$dentista_demo   = defined( 'DENTISTA_STATIC' );
$dentista_times  = dentista_defaults( 'times' );
?>
<section class="sec contact" id="contact" aria-labelledby="contact-title">
	<div class="container contact__grid">
		<div class="contact__info">
			<?php dentista_mark( '09', __( 'Reserve', 'dentista' ) ); ?>
			<h2 class="h-display" id="contact-title" data-split><?php esc_html_e( 'Reserve a first visit.', 'dentista' ); ?></h2>
			<p class="contact__text"><?php esc_html_e( 'Tell us when suits you and how you like to be looked after. The front desk replies within one business day with two or three times to choose from.', 'dentista' ); ?></p>

			<dl class="facts">
				<div>
					<dt><?php esc_html_e( 'Call', 'dentista' ); ?></dt>
					<dd><a href="<?php echo esc_url( dentista_tel() ); ?>"><?php echo esc_html( dentista_opt( 'phone' ) ); ?></a><br><a href="mailto:<?php echo esc_attr( dentista_opt( 'email' ) ); ?>"><?php echo esc_html( dentista_opt( 'email' ) ); ?></a></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Find us', 'dentista' ); ?></dt>
					<dd><?php echo esc_html( dentista_opt( 'address' ) ); ?><br><?php echo esc_html( dentista_opt( 'city' ) ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Hours', 'dentista' ); ?></dt>
					<dd><?php echo esc_html( dentista_opt( 'hours_week' ) ); ?><br><?php echo esc_html( dentista_opt( 'hours_fri' ) ); ?><br><?php echo esc_html( dentista_opt( 'hours_sat' ) ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'In pain?', 'dentista' ); ?></dt>
					<dd><?php esc_html_e( 'Please call rather than writing. Same-day slots are kept free every morning.', 'dentista' ); ?></dd>
				</div>
			</dl>

			<figure class="map">
				<svg viewBox="0 0 600 360" preserveAspectRatio="xMidYMid slice" role="img" aria-labelledby="map-title">
					<title id="map-title"><?php esc_html_e( 'Map: the practice is on Congress Avenue, a few blocks north of Lady Bird Lake, with a parking garage under the building.', 'dentista' ); ?></title>
					<rect width="600" height="360" fill="#E7DFD2"/>
					<rect x="232" y="0" width="136" height="44" fill="#C9CEBD"/>
					<g stroke="#FBF9F5" stroke-width="8">
						<path d="M60 0V360M140 0V360M220 0V360M380 0V360M460 0V360M540 0V360"/>
						<path d="M0 54H600M0 114H600M0 174H600M0 234H600M0 286H600"/>
					</g>
					<path d="M300 0V360" stroke="#FBF9F5" stroke-width="16"/>
					<path d="M0 312C110 296 220 330 330 314S520 292 600 308V360H0Z" fill="#A9B6A6"/>
					<g class="map__labels">
						<text x="300" y="27" text-anchor="middle"><?php esc_html_e( 'Capitol', 'dentista' ); ?></text>
						<text x="296" y="230" transform="rotate(-90 296 230)" class="map__street"><?php esc_html_e( 'CONGRESS AVE', 'dentista' ); ?></text>
						<text x="150" y="106" class="map__street"><?php esc_html_e( '11TH ST', 'dentista' ); ?></text>
						<text x="388" y="166" class="map__street"><?php esc_html_e( '10TH ST', 'dentista' ); ?></text>
						<text x="128" y="344" class="map__water"><?php esc_html_e( 'Lady Bird Lake', 'dentista' ); ?></text>
					</g>
					<g transform="translate(336 152)">
						<rect x="-9" y="-9" width="18" height="18" rx="3" fill="#FBF9F5" stroke="#8C857A"/>
						<text y="4.5" text-anchor="middle" class="map__p">P</text>
					</g>
					<circle class="map__ring" cx="314" cy="134" r="18" fill="none" stroke="#1F1E1C" stroke-opacity="0.35"/>
					<circle cx="314" cy="134" r="7" fill="#1F1E1C"/>
					<g transform="translate(322 82)">
						<rect width="156" height="32" rx="3" fill="#1F1E1C"/>
						<text x="14" y="21" class="map__pin"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> · <?php esc_html_e( 'Suite 210', 'dentista' ); ?></text>
					</g>
				</svg>
				<figcaption class="fine"><?php esc_html_e( 'Garage under the building validates for two hours. Buses 1 and 801 stop outside.', 'dentista' ); ?></figcaption>
			</figure>
		</div>

		<form
			class="request"
			id="appointment-form"
			method="post"
			<?php if ( $dentista_demo ) : ?>
			action="#contact"
			data-demo="true"
			<?php else : ?>
			action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
			<?php endif; ?>
			novalidate
			aria-labelledby="request-title"
		>
			<div class="request__top">
				<h3 class="request__title" id="request-title"><?php esc_html_e( 'Request a visit', 'dentista' ); ?></h3>
				<p class="request__req"><span aria-hidden="true">*</span> <?php esc_html_e( 'required', 'dentista' ); ?></p>
			</div>

			<div class="form__status" role="status" aria-live="polite" data-form-status<?php echo $dentista_notice ? ' data-type="' . esc_attr( $dentista_notice['type'] ) . '"' : ' hidden'; ?>><?php echo $dentista_notice ? esc_html( $dentista_notice['text'] ) : ''; ?></div>

			<?php if ( ! $dentista_demo ) : ?>
				<input type="hidden" name="action" value="dentista_appointment">
				<?php wp_nonce_field( 'dentista_appointment', 'dentista_nonce' ); ?>
			<?php endif; ?>

			<div class="request__grid">
				<div class="field field--wide">
					<label for="f-name"><?php esc_html_e( 'Your name', 'dentista' ); ?> <span aria-hidden="true">*</span></label>
					<input id="f-name" name="name" type="text" autocomplete="name" required>
					<p class="field__error" data-error hidden></p>
				</div>
				<div class="field">
					<label for="f-phone"><?php esc_html_e( 'Phone', 'dentista' ); ?> <span aria-hidden="true">*</span></label>
					<input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="(512) 555-0100" required>
					<p class="field__error" data-error hidden></p>
				</div>
				<div class="field">
					<label for="f-email"><?php esc_html_e( 'Email', 'dentista' ); ?> <span aria-hidden="true">*</span></label>
					<input id="f-email" name="email" type="email" autocomplete="email" required>
					<p class="field__error" data-error hidden></p>
				</div>
				<div class="field field--wide">
					<label for="f-service"><?php esc_html_e( 'What brings you in?', 'dentista' ); ?></label>
					<select id="f-service" name="service">
						<option><?php esc_html_e( 'A first checkup', 'dentista' ); ?></option>
						<?php foreach ( dentista_get_services() as $service ) : ?>
							<option><?php echo esc_html( $service['title'] ); ?></option>
						<?php endforeach; ?>
						<option><?php esc_html_e( 'Not sure yet', 'dentista' ); ?></option>
					</select>
				</div>

				<fieldset class="field field--wide chips--row">
					<legend><?php esc_html_e( 'When suits you?', 'dentista' ); ?></legend>
					<div class="chips chips__scroll">
						<?php foreach ( $dentista_times as $i => $time ) : ?>
							<label class="chip"><input type="radio" name="when" value="<?php echo esc_attr( $time ); ?>"<?php echo 3 === $i ? ' checked' : ''; ?>><span><?php echo esc_html( $time ); ?></span></label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<details class="field field--wide request__more" data-request-more>
					<summary><?php esc_html_e( 'Add comfort preferences', 'dentista' ); ?> <span class="field__hint"><?php esc_html_e( 'Optional', 'dentista' ); ?></span><span class="plus" aria-hidden="true"></span></summary>
					<div class="request__more-body">
						<fieldset class="field chips chips--check">
							<legend><?php esc_html_e( 'What would help you feel comfortable?', 'dentista' ); ?> <span class="field__hint"><?php esc_html_e( 'Choose any.', 'dentista' ); ?></span></legend>
							<?php foreach ( dentista_defaults( 'comforts' ) as $comfort ) : ?>
								<label class="chip"><input type="checkbox" name="comfort[]" value="<?php echo esc_attr( $comfort ); ?>"><span><?php echo esc_html( $comfort ); ?></span></label>
							<?php endforeach; ?>
						</fieldset>
						<div class="field">
							<label for="f-message"><?php esc_html_e( 'Anything else we should know?', 'dentista' ); ?></label>
							<textarea id="f-message" name="message" rows="3"></textarea>
						</div>
					</div>
				</details>
				<div class="field field--hp" aria-hidden="true">
					<label for="f-website">Website</label>
					<input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off">
				</div>
			</div>

			<button class="btn btn--clay request__submit" type="submit"><?php esc_html_e( 'Send request', 'dentista' ); ?> <span aria-hidden="true">→</span></button>
			<p class="request__note">
				<?php if ( $dentista_demo ) : ?>
					<?php esc_html_e( 'Demo preview: this form checks what you type but does not send or store anything, and no booking system is connected.', 'dentista' ); ?>
				<?php else : ?>
					<?php esc_html_e( 'This is a request, not a confirmed booking. Please don’t include sensitive medical details.', 'dentista' ); ?>
				<?php endif; ?>
			</p>
		</form>
	</div>
</section>
