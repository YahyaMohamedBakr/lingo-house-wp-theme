<?php
/**
 * Safe ACF Wrappers, Option Helpers, Brand Logo Renderer & Crisp Inline SVG Icons
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Safe fallback wrappers in case ACF Pro is temporarily inactive.
 */
if ( ! function_exists( 'get_field' ) ) {
	function get_field( $selector, $post_id = false, $format_value = true ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
		if ( in_array( $post_id, array( 'option', 'options', LINGOHOUSE_OPTIONS_ID ), true ) ) {
			$prefix = ( LINGOHOUSE_OPTIONS_ID === $post_id ) ? LINGOHOUSE_OPTIONS_ID . '_' : 'options_';
			return get_option( $prefix . $selector, '' );
		}
		return get_post_meta( (int) $post_id, $selector, true );
	}
}

if ( ! function_exists( 'have_rows' ) ) {
	function have_rows( $selector, $post_id = false ) {
		return false;
	}
}

if ( ! function_exists( 'the_row' ) ) {
	function the_row() {
		return false;
	}
}

if ( ! function_exists( 'get_sub_field' ) ) {
	function get_sub_field( $selector ) {
		return '';
	}
}

if ( ! function_exists( 'update_field' ) ) {
	function update_field( $selector, $value, $post_id = false ) {
		if ( in_array( $post_id, array( 'option', 'options', LINGOHOUSE_OPTIONS_ID ), true ) ) {
			$prefix = ( LINGOHOUSE_OPTIONS_ID === $post_id ) ? LINGOHOUSE_OPTIONS_ID . '_' : 'options_';
			return update_option( $prefix . $selector, $value );
		}
		return update_post_meta( (int) $post_id, $selector, $value );
	}
}

/**
 * Read a Theme Option from the dedicated Lingo House ACF options storage target.
 *
 * @param string $key     Field name.
 * @param mixed  $default Default value if empty.
 * @return mixed
 */
function lh_option( $key, $default = '' ) {
	$val = get_field( $key, LINGOHOUSE_OPTIONS_ID );
	if ( null === $val || '' === $val || false === $val || ( is_array( $val ) && empty( $val ) ) ) {
		$val = get_field( $key, 'option' );
	}
	if ( null !== $val && '' !== $val && false !== $val && ( ! is_array( $val ) || ! empty( $val ) ) ) {
		return $val;
	}
	if ( '0' === $val || 0 === $val ) {
		return $val;
	}
	return $default;
}

/**
 * Read a Front Page / Post ACF field with automatic fallback to Theme Options and default.
 *
 * @param string   $key     Field name.
 * @param mixed    $default Default value if unset.
 * @param int|null $post_id Target post ID (defaults to Front Page or current post).
 * @return mixed
 */
function lh_field( $key, $default = '', $post_id = null ) {
	if ( null === $post_id ) {
		$post_id = get_the_ID();
		if ( ! $post_id ) {
			$post_id = (int) get_option( 'page_on_front' );
		}
	}

	$val = $post_id ? get_field( $key, $post_id ) : null;
	if ( null !== $val && '' !== $val && false !== $val && ( ! is_array( $val ) || ! empty( $val ) ) ) {
		return $val;
	}
	if ( '0' === $val || 0 === $val ) {
		return $val;
	}

	return lh_option( $key, $default );
}

/**
 * Sanitize and validate URL with safe fallback.
 *
 * @param string $url      Candidate URL.
 * @param string $fallback Fallback URL.
 * @return string
 */
function lh_safe_url( $url, $fallback = '#' ) {
	if ( empty( $url ) || ! is_string( $url ) ) {
		return $fallback;
	}
	$url = trim( $url );
	if ( 0 === strpos( $url, '#' ) || 0 === strpos( $url, '/' ) ) {
		return $url;
	}
	$clean = esc_url_raw( $url );
	return $clean ? $clean : $fallback;
}

/**
 * Render brand logo cleanly (ACF custom image -> WP custom_logo -> bundled clean vector SVG).
 *
 * @param string $variant 'dark' for light backgrounds, 'light' for dark footer/hero surfaces.
 * @return string
 */
function lh_logo_html( $variant = 'dark' ) {
	$option_key = ( 'light' === $variant ) ? 'logo_light' : 'logo_dark';
	$logo_id    = lh_option( $option_key );

	if ( $logo_id ) {
		$img_url = wp_get_attachment_image_url( (int) $logo_id, 'full' );
		if ( $img_url ) {
			return sprintf(
				'<img src="%1$s" alt="%2$s" class="brand-logo-img" width="184" height="44" decoding="async">',
				esc_url( $img_url ),
				esc_attr( get_bloginfo( 'name' ) )
			);
		}
	}

	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id && 'dark' === $variant ) {
		$img_url = wp_get_attachment_image_url( (int) $custom_logo_id, 'full' );
		if ( $img_url ) {
			return sprintf(
				'<img src="%1$s" alt="%2$s" class="brand-logo-img" width="184" height="44" decoding="async">',
				esc_url( $img_url ),
				esc_attr( get_bloginfo( 'name' ) )
			);
		}
	}

	$svg_file = ( 'light' === $variant ) ? 'assets/images/logo-lingohouse-white.svg' : 'assets/images/logo-lingohouse.svg';
	return sprintf(
		'<img src="%1$s" alt="%2$s" class="brand-logo-img" width="176" height="44" decoding="async">',
		esc_url( get_theme_file_uri( $svg_file ) ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/**
 * Crisp 24x24 architectural SVG icon library (100% local, no CDN font icons).
 *
 * @param string $name Icon key.
 * @return string
 */
function lh_icon( $name ) {
	$icons = array(
		'shield'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
		'clock'     => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
		'language'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/><path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/></svg>',
		'server'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="6" rx="1.5"/><rect x="3" y="14" width="18" height="6" rx="1.5"/><circle cx="7" cy="7" r="1" fill="currentColor" stroke="none"/><circle cx="7" cy="17" r="1" fill="currentColor" stroke="none"/><path d="M12 7h5"/><path d="M12 17h5"/></svg>',
		'lock'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1" fill="currentColor" stroke="none"/></svg>',
		'file-check'=> '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m9 15 2 2 4-4"/></svg>',
		'zap'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
		'headset'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3z"/><path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
		'shopping'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
		'database'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
		'check'     => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
		'minus'     => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/></svg>',
		'arrow'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
		'calendar'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
		'menu'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'     => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['shield'];
}

/**
 * Icon choices array shared between ACF Field definitions.
 *
 * @return array
 */
function lh_icon_choices() {
	return array(
		'shield'     => 'Schild / Datenschutz (DSGVO)',
		'clock'      => 'Uhr / Zeitzone (CET)',
		'language'   => 'Globus / Sprache (C1/C2)',
		'server'     => 'Server / IT-Verfügbarkeit',
		'lock'       => 'Schloss / Zero-Trust & VDI',
		'file-check' => 'Vertrag / AVV & SCC',
		'zap'        => 'Blitz / USV & Ausfallsicherheit',
		'headset'    => 'Headset / BPO & Contact Center',
		'shopping'   => 'Warenkorb / E-Commerce CX',
		'database'   => 'Datenbank / Backoffice',
	);
}
