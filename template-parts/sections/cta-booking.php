<?php
/**
 * Section 9: Final Call to Action & Terminbuchung
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title            = lh_field( 'cta_title' );
$subtext          = lh_field( 'cta_subtext' );
$form_alt_heading = lh_field( 'form_alt_heading', 'Formular-Alternative' );
$label_name       = lh_field( 'form_label_name', 'Name' );
$label_company    = lh_field( 'form_label_company', 'Unternehmen' );
$label_contact    = lh_field( 'form_label_contact', 'Telefon / E-Mail' );
$btn_text         = lh_field( 'form_btn_text', 'Gesprächstermin anfragen' );

// Theme Options for Booking & Privacy
$cal_url          = lh_option( 'booking_calendly_url', '' );
$cal_embed        = lh_option( 'booking_custom_embed', '' );
$gate_title       = lh_option( 'booking_gate_title', 'Direkte Online-Terminbuchung (DSGVO-geschützt)' );
$gate_text        = lh_option( 'booking_gate_text', 'Zum Schutz Ihrer Daten wird das externe Buchungswidget erst nach Ihrer Zustimmung geladen.' );
$gate_btn         = lh_option( 'booking_gate_btn_label', 'Terminkalender laden' );
$placeholder_note = lh_option( 'booking_placeholder_note', '[CALENDLY / BOOKING EMBED WIDGET HERE]' );
$privacy_label    = lh_option( 'privacy_notice_form_text', 'Ich stimme der Verarbeitung meiner Angaben gemäß Datenschutzerklärung zu.' );

$privacy_page     = get_page_by_path( 'datenschutzerklaerung' );
$privacy_url      = $privacy_page ? get_permalink( $privacy_page ) : home_url( '/datenschutzerklaerung/' );
?>
<section id="termin" class="section section--surface">
	<div class="container">
		<div class="section-header">
			<?php if ( $title ) : ?>
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $subtext ) : ?>
				<p class="section-lead"><?php echo esc_html( $subtext ); ?></p>
			<?php endif; ?>
		</div>

		<div class="booking-grid">
			<!-- Primary: Calendly / Booking Widget (2-Click DSGVO Gate) -->
			<div class="booking-widget-card">
				<div class="booking-widget-inner" id="lh-booking-widget-slot">
					<?php if ( ! empty( $cal_url ) || ! empty( $cal_embed ) ) : ?>
						<div class="booking-gate" id="lh-booking-gate">
							<div class="booking-gate-icon">
								<?php echo lh_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<h3 class="booking-gate-title"><?php echo esc_html( $gate_title ); ?></h3>
							<p class="booking-gate-text"><?php echo esc_html( $gate_text ); ?></p>
							<button type="button" id="lh-load-calendly-btn" class="btn btn--secondary">
								<?php echo esc_html( $gate_btn ); ?>
							</button>
						</div>
						<?php if ( ! empty( $cal_embed ) ) : ?>
							<template id="lh-custom-booking-tpl"><?php echo $cal_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Admin-only trusted embed field ?></template>
						<?php endif; ?>
					<?php else : ?>
						<div class="booking-placeholder">
							<div class="booking-gate-icon">
								<?php echo lh_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<p class="booking-placeholder-code"><?php echo esc_html( $placeholder_note ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- Alternative: Direct Lead Inquiry Form -->
			<div class="booking-form-card">
				<?php if ( $form_alt_heading ) : ?>
					<h3 class="booking-form-title"><?php echo esc_html( $form_alt_heading ); ?></h3>
				<?php endif; ?>

				<div id="lh-roi-context-pill" class="roi-context-pill" hidden>
					<span class="roi-context-dot" aria-hidden="true"></span>
					<span id="lh-roi-context-text"></span>
				</div>

				<form id="lh-booking-form" class="booking-form" novalidate>
					<input type="hidden" id="lh-form-roi-ftes" name="roi_ftes" value="">
					<input type="hidden" id="lh-form-roi-mode" name="roi_mode" value="">

					<div class="form-field">
						<label for="lh-lead-name" class="form-label"><?php echo esc_html( $label_name ); ?> *</label>
						<input type="text" id="lh-lead-name" name="name" class="form-input" autocomplete="name" required>
					</div>

					<div class="form-field">
						<label for="lh-lead-company" class="form-label"><?php echo esc_html( $label_company ); ?> *</label>
						<input type="text" id="lh-lead-company" name="company" class="form-input" autocomplete="organization" required>
					</div>

					<div class="form-field">
						<label for="lh-lead-contact" class="form-label"><?php echo esc_html( $label_contact ); ?> *</label>
						<input type="text" id="lh-lead-contact" name="contact" class="form-input" autocomplete="email" required>
					</div>

					<div class="lh-hp-wrap" aria-hidden="true">
						<label for="lh-booking-hp">Website</label>
						<input type="text" id="lh-booking-hp" name="website_url" tabindex="-1" autocomplete="off">
					</div>

					<div class="form-consent">
						<label class="consent-label">
							<input type="checkbox" id="lh-lead-consent" name="privacy_consent" value="1" required>
							<span>
								<?php echo esc_html( $privacy_label ); ?>
								(<a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer">Datenschutzerklärung</a>)
							</span>
						</label>
					</div>

					<button type="submit" class="btn btn--primary btn--block booking-submit-btn">
						<span class="btn-label"><?php echo esc_html( $btn_text ); ?></span>
						<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>

					<div id="lh-booking-feedback" class="form-feedback" role="status" aria-live="polite" hidden></div>
				</form>
			</div>
		</div>
	</div>
</section>
