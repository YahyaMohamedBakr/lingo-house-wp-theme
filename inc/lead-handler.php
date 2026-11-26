<?php
/**
 * Secure Lead Capture Handler (AJAX + REST API)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared validation, rate limiting, persistence, and mail dispatch for lead forms.
 *
 * @param array $raw Raw input parameters (already unslashed).
 * @return array|WP_Error
 */
function lingohouse_process_lead_submission( $raw ) {
	// 1. Honeypot anti-spam check (no external reCAPTCHA tracking!)
	if ( ! empty( $raw['website_url'] ) ) {
		return new WP_Error( 'spam_detected', lh_option( 'msg_error_fields', 'Ungültige Anfrage.' ), array( 'status' => 400 ) );
	}

	// 2. IP-based transient rate limit (privacy-friendly salted hash)
	$remote_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$ip_hash   = hash_hmac( 'sha256', $remote_ip, wp_salt( 'auth' ) );
	$rate_key  = 'lh_rate_' . substr( $ip_hash, 0, 20 );
	$attempts  = (int) get_transient( $rate_key );
	if ( $attempts >= 12 ) {
		return new WP_Error( 'rate_limited', 'Zu viele Anfragen in kurzer Zeit. Bitte warten Sie einen Moment.', array( 'status' => 429 ) );
	}
	set_transient( $rate_key, $attempts + 1, 10 * MINUTE_IN_SECONDS );

	// 3. Normalize inputs
	$source   = isset( $raw['source'] ) ? sanitize_key( $raw['source'] ) : 'booking_form';
	if ( ! in_array( $source, array( 'hero_email', 'booking_form' ), true ) ) {
		$source = 'booking_form';
	}

	$email    = isset( $raw['email'] ) ? sanitize_email( $raw['email'] ) : '';
	$name     = isset( $raw['name'] ) ? sanitize_text_field( $raw['name'] ) : '';
	$company  = isset( $raw['company'] ) ? sanitize_text_field( $raw['company'] ) : '';
	$contact  = isset( $raw['contact'] ) ? sanitize_text_field( $raw['contact'] ) : '';
	$roi_ftes = isset( $raw['roi_ftes'] ) ? absint( $raw['roi_ftes'] ) : 0;
	$roi_mode = isset( $raw['roi_mode'] ) ? sanitize_text_field( $raw['roi_mode'] ) : '';
	$consent  = ! empty( $raw['privacy_consent'] );

	if ( $roi_ftes > 100 ) {
		$roi_ftes = 100;
	}

	// 4. Semantic validation per form type
	if ( 'hero_email' === $source ) {
		if ( ! is_email( $email ) ) {
			return new WP_Error(
				'invalid_email',
				lh_option( 'msg_error_email', 'Bitte geben Sie eine gültige geschäftliche E-Mail-Adresse ein.' ),
				array( 'status' => 422 )
			);
		}
		$post_title = 'Hero Lead: ' . $email;
		$consent_ts = 'Vormerkung über Hero-Formular (' . current_time( 'mysql' ) . ')';
	} else {
		if ( empty( $name ) || empty( $company ) || empty( $contact ) || ! $consent ) {
			return new WP_Error(
				'missing_fields',
				lh_option( 'msg_error_fields', 'Bitte füllen Sie alle Pflichtfelder aus und bestätigen Sie die Datenschutzerklärung.' ),
				array( 'status' => 422 )
			);
		}
		$post_title = $company . ' — ' . $name;
		$consent_ts = 'Zustimmung erteilt am ' . current_time( 'mysql' );
	}

	// 5. Persist in WordPress CPT
	$lead_id = wp_insert_post( array(
		'post_type'   => 'lh_lead',
		'post_title'  => $post_title,
		'post_status' => 'publish',
	), true );

	if ( is_wp_error( $lead_id ) ) {
		return new WP_Error( 'db_error', lh_option( 'msg_error_network', 'Fehler beim Speichern Ihrer Anfrage.' ), array( 'status' => 500 ) );
	}

	update_post_meta( $lead_id, '_lh_status', 'new' );
	update_post_meta( $lead_id, '_lh_source', $source );
	update_post_meta( $lead_id, '_lh_email', $email );
	update_post_meta( $lead_id, '_lh_name', $name );
	update_post_meta( $lead_id, '_lh_company', $company );
	update_post_meta( $lead_id, '_lh_contact', $contact );
	update_post_meta( $lead_id, '_lh_roi_ftes', $roi_ftes ? (string) $roi_ftes : '' );
	update_post_meta( $lead_id, '_lh_roi_mode', $roi_mode );
	update_post_meta( $lead_id, '_lh_consent_time', $consent_ts );
	update_post_meta( $lead_id, '_lh_ip_hash', $ip_hash );

	// 6. Send notification email (non-blocking fallback if local server lacks SMTP)
	$recipient = lh_option( 'lead_recipient_email', get_option( 'admin_email' ) );
	$subject   = ( 'hero_email' === $source )
		? '[Lingo House] Neue E-Mail-Vormerkung (Hero): ' . $email
		: '[Lingo House] Neue Terminanfrage: ' . $company . ' (' . $name . ')';

	$lines = array(
		'Neue Anfrage über die Lingo House Website:',
		'----------------------------------------',
		'Quelle: ' . ( 'hero_email' === $source ? 'Hero E-Mail CTA' : 'Terminbuchung Formular-Alternative' ),
	);
	if ( $name ) {
		$lines[] = 'Name: ' . $name;
	}
	if ( $company ) {
		$lines[] = 'Unternehmen: ' . $company;
	}
	if ( $contact ) {
		$lines[] = 'Telefon / E-Mail: ' . $contact;
	}
	if ( $email ) {
		$lines[] = 'E-Mail: ' . $email;
	}
	if ( $roi_ftes ) {
		$lines[] = 'ROI-Rechner FTEs: ' . $roi_ftes;
	}
	if ( $roi_mode ) {
		$lines[] = 'ROI-Rechner Betriebszeit: ' . $roi_mode;
	}
	$lines[] = 'Eingegangen am: ' . current_time( 'mysql' );

	$sent = false;
	if ( is_email( $recipient ) ) {
		$sent = (bool) @wp_mail( $recipient, $subject, implode( "\n", $lines ) );
	}
	update_post_meta( $lead_id, '_lh_mail_sent', $sent ? '1' : '0' );

	$message = ( 'hero_email' === $source )
		? lh_option( 'msg_hero_success', 'Ihre E-Mail wurde vorgemerkt. Berechnen Sie jetzt Ihr Einsparpotenzial:' )
		: lh_option( 'msg_booking_success', 'Vielen Dank! Ihre Terminanfrage wurde erfolgreich übermittelt.' );

	return array(
		'lead_id' => $lead_id,
		'source'  => $source,
		'message' => $message,
	);
}

/**
 * AJAX Endpoint (public + logged-in).
 */
function lingohouse_ajax_submit_lead() {
	check_ajax_referer( 'lingohouse_lead_nonce', 'nonce' );

	$raw = wp_unslash( $_POST );
	$res = lingohouse_process_lead_submission( $raw );

	if ( is_wp_error( $res ) ) {
		wp_send_json_error( array( 'message' => $res->get_error_message() ), 400 );
	}

	wp_send_json_success( $res );
}
add_action( 'wp_ajax_lingohouse_submit_lead', 'lingohouse_ajax_submit_lead' );
add_action( 'wp_ajax_nopriv_lingohouse_submit_lead', 'lingohouse_ajax_submit_lead' );

/**
 * REST API Endpoint: POST /wp-json/lingohouse/v1/leads
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'lingohouse/v1', '/leads', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $request ) {
			$nonce = $request->get_header( 'X-LH-Nonce' );
			if ( ! $nonce ) {
				$nonce = $request->get_param( 'nonce' );
			}
			if ( ! wp_verify_nonce( (string) $nonce, 'lingohouse_lead_nonce' ) ) {
				return new WP_Error( 'invalid_nonce', 'Sicherheitsprüfung fehlgeschlagen. Bitte laden Sie die Seite neu.', array( 'status' => 403 ) );
			}

			$res = lingohouse_process_lead_submission( $request->get_params() );
			if ( is_wp_error( $res ) ) {
				return $res;
			}
			return rest_ensure_response( array( 'success' => true, 'data' => $res ) );
		},
	) );
} );
