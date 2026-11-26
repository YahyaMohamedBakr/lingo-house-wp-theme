<?php
/**
 * Lingo House Theme Bootstrap
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LINGOHOUSE_VERSION', '1.0.0' );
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
 * Automatic non-destructive database and ACF sync on first theme load.
 */
add_action( 'init', function () {
	if ( ! get_option( 'lingohouse_seeded_v1' ) && class_exists( 'LingoHouse_Seeder' ) ) {
		LingoHouse_Seeder::safe_sync();
	}
}, 30 );
