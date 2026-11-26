<?php
/**
 * Theme Setup, Hardening, Privacy (DSGVO) & Schema.org
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register core theme supports, translation domain, image sizes, and nav menus.
 */
function lingohouse_setup() {
	load_theme_textdomain( 'lingohouse', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 56,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'primary'      => __( 'Hauptmenü (Header)', 'lingohouse' ),
		'footer_legal' => __( 'Rechtliches (Footer)', 'lingohouse' ),
	) );
}
add_action( 'after_setup_theme', 'lingohouse_setup' );

/**
 * DSGVO & Performance Cleanup: Remove unnecessary external hints and bloat scripts.
 */
function lingohouse_privacy_cleanup() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
}
add_action( 'init', 'lingohouse_privacy_cleanup' );

add_filter( 'emoji_svg_url', '__return_false' );
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Strip external s.w.org DNS prefetch so zero third-party requests occur.
 */
function lingohouse_remove_external_hints( $urls, $relation_type ) {
	if ( 'dns-prefetch' === $relation_type || 'preconnect' === $relation_type ) {
		return array();
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'lingohouse_remove_external_hints', 10, 2 );

/**
 * Hide user enumeration REST endpoints for unauthenticated visitors.
 */
function lingohouse_restrict_rest_users( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'lingohouse_restrict_rest_users' );

/**
 * Output local font preloads and DSGVO-clean SEO + Schema.org metadata.
 */
function lingohouse_head_meta_and_schema() {
	$latin_font_url = get_theme_file_uri( 'assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2' );
	echo '<link rel="preload" href="' . esc_url( $latin_font_url ) . '" as="font" type="font/woff2" crossorigin="anonymous">' . "\n";

	$favicon_id = lh_option( 'site_favicon' );
	if ( $favicon_id ) {
		$fav_url = wp_get_attachment_image_url( (int) $favicon_id, 'full' );
		if ( $fav_url ) {
			echo '<link rel="icon" href="' . esc_url( $fav_url ) . '">' . "\n";
		}
	} else {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) ) . '">' . "\n";
	}

	$meta_desc = lh_option( 'seo_meta_description', '' );
	if ( ! empty( $meta_desc ) && is_front_page() ) {
		echo '<meta name="description" content="' . esc_attr( $meta_desc ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $meta_desc ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . '">' . "\n";
	}

	if ( is_front_page() ) {
		$company_name = lh_option( 'legal_company_name', get_bloginfo( 'name' ) );
		$company_desc = lh_option( 'footer_company_tagline', '' );
		$contact_mail = lh_option( 'contact_email', get_option( 'admin_email' ) );

		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Organization',
			'name'        => $company_name,
			'url'         => home_url( '/' ),
			'description' => $company_desc,
			'email'       => $contact_mail,
			'areaServed'  => array( 'DE', 'AT', 'CH' ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'lingohouse_head_meta_and_schema', 5 );

/**
 * Configure ACF Local JSON save & load paths inside this theme.
 */
add_filter( 'acf/settings/save_json', function () {
	return LINGOHOUSE_DIR . '/acf-json';
} );

add_filter( 'acf/settings/load_json', function ( $paths ) {
	unset( $paths[0] );
	$paths[] = LINGOHOUSE_DIR . '/acf-json';
	return $paths;
} );
