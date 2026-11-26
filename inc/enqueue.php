<?php
/**
 * Frontend & Admin Asset Enqueuing (100% Self-Hosted)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deterministic cache-busting helper based on filemtime.
 *
 * @param string $relative_path Relative path inside active/parent theme.
 * @return string
 */
function lingohouse_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );
	if ( file_exists( $path ) ) {
		return (string) filemtime( $path );
	}
	return LINGOHOUSE_VERSION;
}

/**
 * Enqueue public frontend styles and scripts cleanly.
 */
function lingohouse_enqueue_assets() {
	wp_enqueue_style(
		'lingohouse-fonts',
		get_theme_file_uri( 'assets/css/fonts.css' ),
		array(),
		lingohouse_asset_version( 'assets/css/fonts.css' )
	);

	wp_enqueue_style(
		'lingohouse-main',
		get_theme_file_uri( 'assets/css/main.css' ),
		array( 'lingohouse-fonts' ),
		lingohouse_asset_version( 'assets/css/main.css' )
	);

	// Dequeue unused WordPress block library CSS on custom classic templates for clean Core Web Vitals.
	if ( is_front_page() || is_page_template( 'page-templates/page-legal.php' ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}

	wp_enqueue_script(
		'lingohouse-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		lingohouse_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	$front_id      = (int) get_option( 'page_on_front' );
	$cal_url       = lh_option( 'booking_calendly_url', '' );
	$cal_embed     = lh_option( 'booking_custom_embed', '' );
	$consent_label = lh_option( 'booking_gate_btn_label', 'Terminkalender DSGVO-konform laden' );

	$config = array(
		'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
		'restUrl'       => esc_url_raw( rest_url( 'lingohouse/v1/leads' ) ),
		'nonce'         => wp_create_nonce( 'lingohouse_lead_nonce' ),
		'calendlyUrl'   => esc_url_raw( $cal_url ),
		'hasEmbedHtml'  => ! empty( $cal_embed ),
		'gateBtnLabel'  => $consent_label,
		'i18n'          => array(
			'emailRequired'   => lh_option( 'msg_error_email', 'Bitte geben Sie eine gültige geschäftliche E-Mail-Adresse ein.' ),
			'fieldsRequired'  => lh_option( 'msg_error_fields', 'Bitte füllen Sie alle Pflichtfelder aus und bestätigen Sie die Datenschutzerklärung.' ),
			'sending'         => lh_option( 'msg_sending', 'Wird gesendet …' ),
			'networkError'    => lh_option( 'msg_error_network', 'Verbindungsfehler. Bitte versuchen Sie es erneut.' ),
			'heroSaved'       => lh_option( 'msg_hero_success', 'Ihre Anfrage wurde vorgemerkt. Konfigurieren Sie jetzt Ihr Team:' ),
			'bookingSaved'    => lh_option( 'msg_booking_success', 'Vielen Dank! Ihre Terminanfrage wurde erfolgreich übermittelt. Wir melden uns kurzfristig bei Ihnen.' ),
			'fteSingular'     => lh_field( 'roi_unit_singular', 'Agent', $front_id ),
			'ftePlural'       => lh_field( 'roi_unit_plural', 'Agenten', $front_id ),
		),
	);

	wp_add_inline_script(
		'lingohouse-main',
		'window.lingoHouseConfig = ' . wp_json_encode( $config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'lingohouse_enqueue_assets' );

/**
 * Enqueue lightweight admin styles on theme settings & leads screens only.
 */
function lingohouse_admin_assets( $hook ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$is_lh_screen = false;

	if ( $screen && ( 'lh_lead' === $screen->post_type || false !== strpos( (string) $screen->id, 'lingohouse' ) ) ) {
		$is_lh_screen = true;
	}

	if ( $is_lh_screen ) {
		wp_enqueue_style(
			'lingohouse-admin',
			get_theme_file_uri( 'assets/css/admin.css' ),
			array(),
			lingohouse_asset_version( 'assets/css/admin.css' )
		);
	}
}
add_action( 'admin_enqueue_scripts', 'lingohouse_admin_assets' );
