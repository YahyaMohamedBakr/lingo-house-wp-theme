<?php
/**
 * Lingo House Theme Bootstrap
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LINGOHOUSE_VERSION', '2.0.0' );
define( 'LINGOHOUSE_DIR', get_template_directory() );
define( 'LINGOHOUSE_URI', get_template_directory_uri() );
define( 'LINGOHOUSE_OPTIONS_ID', 'option_lingohouse' );

$lingohouse_includes = array(
	'/inc/helpers.php',
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/theme-options.php',
	'/inc/acf-fields.php',
	'/inc/front-page-fields.php',
	'/inc/subpages-fields.php',
	'/inc/cpt-leads.php',
	'/inc/lead-handler.php',
	'/inc/class-lingohouse-seeder.php',
);

foreach ( $lingohouse_includes as $lingohouse_file ) {
	$lingohouse_path = LINGOHOUSE_DIR . $lingohouse_file;
	if ( file_exists( $lingohouse_path ) ) {
		require_once $lingohouse_path;
	}
}

/**
 * Automatic database sync & v3 migration when theme updates or ACF PRO becomes active.
 */
add_action( 'init', function () {
	if ( ! class_exists( 'LingoHouse_Seeder' ) ) {
		return;
	}

	$is_acf_pro = ( function_exists( 'acf_is_pro' ) && acf_is_pro() );
	$front_id   = (int) get_option( 'page_on_front' );

	// One-time v3 migration ensures obsolete v1 copy (e.g. percentages / external logos) is replaced cleanly.
	if ( ! get_option( 'lingohouse_seeded_v3' ) ) {
		LingoHouse_Seeder::run( array( 'force_overwrite' => true ) );
		return;
	}

	$needs_pro_sync = ( $is_acf_pro && ! get_option( 'lingohouse_seeded_pro_v3' ) );
	$missing_hero   = ( $front_id && '' === (string) lh_field( 'hero_title', '', $front_id ) );

	if ( $needs_pro_sync || $missing_hero ) {
		LingoHouse_Seeder::safe_sync();
	}
}, 30 );
