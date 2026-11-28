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

	// Dequeue unused core block CSS on custom templates for clean performance.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );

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

	$front_id  = (int) get_option( 'page_on_front' );
	$cal_url   = lh_option( 'booking_calendly_url', '' );
	$cal_embed = lh_option( 'booking_custom_embed', '' );

	$calc_config = array(
		'enabled'          => (bool) lh_field( 'calc_enable_interactive', true, $front_id ),
		'minutesPerTicket' => max( 1, (float) lh_field( 'calc_minutes_per_ticket', 8, $front_id ) ),
		'hoursPerFte'      => max( 1, (float) lh_field( 'calc_hours_per_fte', 160, $front_id ) ),
		'hourlyRate'       => max( 1, (float) lh_field( 'calc_hourly_rate_eur', 22, $front_id ) ),
		'currency'         => lh_field( 'calc_currency_symbol', '€', $front_id ),
		'ticketsUnit'      => lh_field( 'calc_tickets_unit', 'Tickets', $front_id ),
		'hoursUnit'        => lh_field( 'calc_hours_unit', 'Std.', $front_id ),
		'fteUnit'          => lh_field( 'calc_fte_unit', 'FTE', $front_id ),
	);

	$config = array(
		'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
		'restUrl'      => esc_url_raw( rest_url( 'lingohouse/v1/leads' ) ),
		'nonce'        => wp_create_nonce( 'lingohouse_lead_nonce' ),
		'calendlyUrl'  => esc_url_raw( $cal_url ),
		'hasEmbedHtml' => ! empty( $cal_embed ),
		'calc'         => $calc_config,
		'i18n'         => array(
			'fieldsRequired' => lh_option( 'msg_error_fields', '' ),
			'emailRequired'  => lh_option( 'msg_error_email', '' ),
			'sending'        => lh_option( 'msg_sending', '' ),
			'networkError'   => lh_option( 'msg_error_network', '' ),
			'bookingSaved'   => lh_option( 'msg_booking_success', '' ),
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
add_action( 'admin_enqueue_scripts', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ( 'lh_lead' === $screen->post_type || false !== strpos( (string) $screen->id, 'lingohouse' ) ) ) {
		wp_enqueue_style(
			'lingohouse-admin',
			get_theme_file_uri( 'assets/css/admin.css' ),
			array(),
			lingohouse_asset_version( 'assets/css/admin.css' )
		);
	}
} );
