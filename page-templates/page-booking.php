<?php
/**
 * Template Name: Erstgespräch buchen / Kontakt (9 Ordered Form Fields + Direct Contact)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$intro         = lh_field( 'booking_intro' );
$form_title    = lh_field( 'booking_form_title' );
$lbl_name      = lh_field( 'book_label_name', 'Name' );
$lbl_company   = lh_field( 'book_label_company', 'Unternehmen' );
$lbl_branch    = lh_field( 'book_label_branch', 'Branche' );
$branches      = lh_field( 'book_branches', array() );
$lbl_tickets   = lh_field( 'book_label_tickets', 'Tickets pro Monat (ca.)' );
$lbl_languages = lh_field( 'book_label_languages', 'Gewünschte Sprachen' );
$lbl_channels  = lh_field( 'book_label_channels', 'Kanäle (z. B. Telefon, E-Mail, Chat)' );
$lbl_helpdesk  = lh_field( 'book_label_helpdesk', 'Helpdesk-System (falls vorhanden)' );
$lbl_email     = lh_field( 'book_label_email', 'E-Mail *' );
$lbl_phone     = lh_field( 'book_label_phone', 'Telefon' );
$submit_text   = lh_field( 'book_submit_text', 'Erstgespräch anfragen' );
$direct_title  = lh_field( 'book_direct_title', 'Direkter Kontakt' );
$show_calendly = (bool) lh_field( 'book_show_calendly', true );

$privacy_label = lh_option( 'privacy_notice_form_text' );
$privacy_url   = lh_page_url( 'datenschutzerklaerung' );

$contact_email = lh_option( 'contact_email', '' );
$contact_phone = lh_option( 'contact_phone', '' );
$wa_number     = lh_option( 'whatsapp_number', '' );
$wa_label      = lh_option( 'whatsapp_label', 'WhatsApp Business' );
$wa_note       = lh_option( 'whatsapp_note', '' );

$cal_url       = lh_option( 'booking_calendly_url', '' );
$cal_embed     = lh_option( 'booking_custom_embed', '' );
$gate_title    = lh_option( 'booking_gate_title', '' );
$gate_text     = lh_option( 'booking_gate_text', '' );
$gate_btn      = lh_option( 'booking_gate_btn_label', 'Terminkalender laden' );
$has_calendar  = $show_calendly && ( ! empty( $cal_url ) || ! empty( $cal_embed ) );
?>
<!-- 1. Page Hero (#FFFFFF) -->
<section class="page-hero section--white">
	<div class="container">
		<div class="section-header" style="margin-bottom: 0;">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php if ( $intro ) : ?>
				<p class="section-lead"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- 2. 9-Field Booking Form & Direct Contact (#F4F7FB) -->
<section class="section section--surface">
	<div class="container">
		<div class="<?php echo $has_calendar ? 'booking-layout' : 'container--narrow'; ?>" style="<?php echo $has_calendar ? '' : 'margin-inline: auto;'; ?>">
			<div class="booking-form-card">
				<?php if ( $form_title ) : ?>
					<h2 class="card-title" style="font-size: 1.45rem; margin-bottom: 1.35rem;"><?php echo esc_html( $form_title ); ?></h2>
				<?php endif; ?>

				<form id="lh-booking-form" class="booking-form booking-form--grid" novalidate>
					<input type="hidden" id="lh-form-calc-context" name="calc_context" value="">

					<!-- 1. Name -->
					<div class="form-field">
						<label for="lh-lead-name" class="form-label"><?php echo esc_html( $lbl_name ); ?> *</label>
						<input type="text" id="lh-lead-name" name="name" class="form-input" autocomplete="name" required>
					</div>

					<!-- 2. Unternehmen -->
					<div class="form-field">
						<label for="lh-lead-company" class="form-label"><?php echo esc_html( $lbl_company ); ?> *</label>
						<input type="text" id="lh-lead-company" name="company" class="form-input" autocomplete="organization" required>
					</div>

					<!-- 3. Branche (Dropdown) -->
					<div class="form-field">
						<label for="lh-lead-branch" class="form-label"><?php echo esc_html( $lbl_branch ); ?></label>
						<select id="lh-lead-branch" name="branch" class="form-input">
							<?php if ( ! empty( $branches ) && is_array( $branches ) ) : ?>
								<?php foreach ( $branches as $b ) :
									$bl = ! empty( $b['branch_label'] ) ? $b['branch_label'] : '';
									if ( ! $bl ) {
										continue;
									}
									?>
									<option value="<?php echo esc_attr( $bl ); ?>"><?php echo esc_html( $bl ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>

					<!-- 4. Tickets pro Monat (ca.) -->
					<div class="form-field">
						<label for="lh-lead-tickets" class="form-label"><?php echo esc_html( $lbl_tickets ); ?></label>
						<input type="text" id="lh-lead-tickets" name="tickets" class="form-input" inputmode="numeric">
					</div>

					<!-- 5. Gewünschte Sprachen -->
					<div class="form-field">
						<label for="lh-lead-languages" class="form-label"><?php echo esc_html( $lbl_languages ); ?></label>
						<input type="text" id="lh-lead-languages" name="languages" class="form-input">
					</div>

					<!-- 6. Kanäle -->
					<div class="form-field">
						<label for="lh-lead-channels" class="form-label"><?php echo esc_html( $lbl_channels ); ?></label>
						<input type="text" id="lh-lead-channels" name="channels" class="form-input">
					</div>

					<!-- 7. Helpdesk-System (falls vorhanden) -->
					<div class="form-field form-field--full">
						<label for="lh-lead-helpdesk" class="form-label"><?php echo esc_html( $lbl_helpdesk ); ?></label>
						<input type="text" id="lh-lead-helpdesk" name="helpdesk" class="form-input">
					</div>

					<!-- 8. E-Mail* -->
					<div class="form-field">
						<label for="lh-lead-email" class="form-label"><?php echo esc_html( $lbl_email ); ?></label>
						<input type="email" id="lh-lead-email" name="email" class="form-input" autocomplete="email" required>
					</div>

					<!-- 9. Telefon -->
					<div class="form-field">
						<label for="lh-lead-phone" class="form-label"><?php echo esc_html( $lbl_phone ); ?></label>
						<input type="tel" id="lh-lead-phone" name="phone" class="form-input" autocomplete="tel">
					</div>

					<div class="lh-hp-wrap" aria-hidden="true">
						<label for="lh-booking-hp">Website</label>
						<input type="text" id="lh-booking-hp" name="website_url" tabindex="-1" autocomplete="off">
					</div>

					<div class="form-field form-field--full">
						<label class="consent-label">
							<input type="checkbox" id="lh-lead-consent" name="privacy_consent" value="1" required>
							<span>
								<?php echo esc_html( $privacy_label ); ?>
								(<a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer">Datenschutzerklärung</a>)
							</span>
						</label>
					</div>

					<div class="form-field form-field--full">
						<button type="submit" class="btn btn--primary btn--block">
							<span class="btn-label"><?php echo esc_html( $submit_text ); ?></span>
							<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</div>

					<div id="lh-booking-feedback" class="form-feedback form-field--full" role="status" aria-live="polite" hidden></div>
				</form>

				<!-- Direct Contact below form (Email, Phone, WhatsApp Business inbound only) -->
				<div class="direct-contact-block">
					<?php if ( $direct_title ) : ?>
						<h3 class="card-title"><?php echo esc_html( $direct_title ); ?></h3>
					<?php endif; ?>

					<div class="direct-contact-grid">
						<?php if ( $contact_email ) : ?>
							<div class="contact-item-card">
								<span class="contact-item-label">E-Mail</span>
								<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="contact-item-link">
									<?php echo esc_html( $contact_email ); ?>
								</a>
							</div>
						<?php endif; ?>

						<?php if ( $contact_phone ) : ?>
							<div class="contact-item-card">
								<span class="contact-item-label">Telefon</span>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $contact_phone ) ); ?>" class="contact-item-link">
									<?php echo esc_html( $contact_phone ); ?>
								</a>
							</div>
						<?php endif; ?>

						<?php if ( $wa_number ) : ?>
							<div class="contact-item-card">
								<span class="contact-item-label"><?php echo esc_html( $wa_label ); ?></span>
								<a href="<?php echo esc_url( lh_whatsapp_url( $wa_number ) ); ?>" target="_blank" rel="noopener noreferrer" class="contact-item-link">
									<?php echo esc_html( $wa_number ); ?>
								</a>
								<?php if ( $wa_note ) : ?>
									<span class="contact-item-note"><?php echo esc_html( $wa_note ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<?php if ( $has_calendar ) : ?>
				<div class="booking-sidebar-card">
					<div class="booking-widget-inner" id="lh-booking-widget-slot">
						<div class="booking-gate" id="lh-booking-gate">
							<div class="card-icon" style="margin-inline: auto;"><?php echo lh_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<?php if ( $gate_title ) : ?>
								<h3 class="card-title"><?php echo esc_html( $gate_title ); ?></h3>
							<?php endif; ?>
							<?php if ( $gate_text ) : ?>
								<p class="card-text" style="margin-bottom: 1.25rem;"><?php echo esc_html( $gate_text ); ?></p>
							<?php endif; ?>
							<button type="button" id="lh-load-calendly-btn" class="btn btn--primary">
								<?php echo esc_html( $gate_btn ); ?>
							</button>
						</div>
						<?php if ( ! empty( $cal_embed ) ) : ?>
							<template id="lh-custom-booking-tpl"><?php echo $cal_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></template>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
