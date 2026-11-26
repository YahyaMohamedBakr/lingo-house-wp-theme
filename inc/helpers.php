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
 * Map every ACF field key (field_lh_*) to its clean storage name.
 * Ensures 100% parity whether ACF PRO, ACF Free, or native WordPress fallback runs.
 *
 * @return array<string,string>
 */
function lh_field_key_map() {
	return array(
		// Theme Options
		'field_lh_logo_dark'                => 'logo_dark',
		'field_lh_logo_light'               => 'logo_light',
		'field_lh_site_favicon'             => 'site_favicon',
		'field_lh_header_cta_text'          => 'header_cta_text',
		'field_lh_header_cta_url'           => 'header_cta_url',
		'field_lh_header_mobile_menu_label' => 'header_mobile_menu_label',
		'field_lh_booking_calendly_url'     => 'booking_calendly_url',
		'field_lh_booking_custom_embed'     => 'booking_custom_embed',
		'field_lh_booking_gate_title'       => 'booking_gate_title',
		'field_lh_booking_gate_text'        => 'booking_gate_text',
		'field_lh_booking_gate_btn_label'   => 'booking_gate_btn_label',
		'field_lh_booking_placeholder_note' => 'booking_placeholder_note',
		'field_lh_lead_recipient_email'     => 'lead_recipient_email',
		'field_lh_privacy_notice_form_text' => 'privacy_notice_form_text',
		'field_lh_msg_hero_success'         => 'msg_hero_success',
		'field_lh_msg_booking_success'      => 'msg_booking_success',
		'field_lh_msg_sending'              => 'msg_sending',
		'field_lh_msg_error_email'          => 'msg_error_email',
		'field_lh_msg_error_fields'         => 'msg_error_fields',
		'field_lh_msg_error_network'        => 'msg_error_network',
		'field_lh_footer_company_tagline'   => 'footer_company_tagline',
		'field_lh_footer_copyright'         => 'footer_copyright',
		'field_lh_legal_company_name'       => 'legal_company_name',
		'field_lh_legal_address'            => 'legal_address',
		'field_lh_legal_representative'     => 'legal_representative',
		'field_lh_legal_register_info'      => 'legal_register_info',
		'field_lh_contact_email'            => 'contact_email',
		'field_lh_contact_phone'            => 'contact_phone',
		'field_lh_seo_meta_description'     => 'seo_meta_description',

		// Legal Page Fields
		'field_lh_legal_page_badge'         => 'legal_page_badge',
		'field_lh_legal_last_updated'       => 'legal_last_updated',

		// Front Page Scalars
		'field_lh_hero_badge'               => 'hero_badge',
		'field_lh_hero_title'               => 'hero_title',
		'field_lh_hero_subtitle'            => 'hero_subtitle',
		'field_lh_hero_email_label'         => 'hero_email_label',
		'field_lh_hero_email_placeholder'   => 'hero_email_placeholder',
		'field_lh_hero_cta_text'            => 'hero_cta_text',
		'field_lh_comp_title'               => 'comp_title',
		'field_lh_comp_col_left'            => 'comp_col_left',
		'field_lh_comp_col_right'           => 'comp_col_right',
		'field_lh_roi_title'                => 'roi_title',
		'field_lh_roi_slider_label'         => 'roi_slider_label',
		'field_lh_roi_min_fte'              => 'roi_min_fte',
		'field_lh_roi_max_fte'              => 'roi_max_fte',
		'field_lh_roi_default_fte'          => 'roi_default_fte',
		'field_lh_roi_unit_singular'        => 'roi_unit_singular',
		'field_lh_roi_unit_plural'          => 'roi_unit_plural',
		'field_lh_roi_mode_label'           => 'roi_mode_label',
		'field_lh_roi_result_label'         => 'roi_result_label',
		'field_lh_roi_result_value'         => 'roi_result_value',
		'field_lh_roi_result_subtext'       => 'roi_result_subtext',
		'field_lh_roi_cta_text'             => 'roi_cta_text',
		'field_lh_usecases_title'           => 'usecases_title',
		'field_lh_compliance_title'         => 'compliance_title',
		'field_lh_tools_title'              => 'tools_title',
		'field_lh_onboarding_title'         => 'onboarding_title',
		'field_lh_cta_title'                => 'cta_title',
		'field_lh_cta_subtext'              => 'cta_subtext',
		'field_lh_form_alt_heading'         => 'form_alt_heading',
		'field_lh_form_label_name'          => 'form_label_name',
		'field_lh_form_label_company'       => 'form_label_company',
		'field_lh_form_label_contact'       => 'form_label_contact',
		'field_lh_form_btn_text'            => 'form_btn_text',

		// Front Page Repeaters & Subfields
		'field_lh_hero_micro_trust'         => 'hero_micro_trust',
		'field_lh_hero_micro_trust_text'    => 'item_text',
		'field_lh_trust_bar_items'          => 'trust_bar_items',
		'field_lh_trust_icon'               => 'icon',
		'field_lh_trust_title'              => 'title',
		'field_lh_trust_text'               => 'text',
		'field_lh_comp_rows'                => 'comp_rows',
		'field_lh_comp_challenge'           => 'challenge_text',
		'field_lh_comp_solution'            => 'solution_text',
		'field_lh_roi_modes'                => 'roi_modes',
		'field_lh_roi_mode_text'            => 'mode_label',
		'field_lh_usecases_items'           => 'usecases_items',
		'field_lh_usecase_icon'             => 'icon',
		'field_lh_usecase_title'            => 'card_title',
		'field_lh_usecase_bullets'          => 'bullets',
		'field_lh_usecase_bullet_text'      => 'bullet_text',
		'field_lh_compliance_items'         => 'compliance_items',
		'field_lh_comp_item_icon'           => 'icon',
		'field_lh_comp_item_title'          => 'col_title',
		'field_lh_comp_item_text'           => 'col_text',
		'field_lh_tools_items'              => 'tools_items',
		'field_lh_tool_name'                => 'tool_name',
		'field_lh_tool_svg_slug'            => 'tool_svg_slug',
		'field_lh_tool_logo_image'          => 'tool_logo_image',
		'field_lh_onboarding_steps'         => 'onboarding_steps',
		'field_lh_step_number'              => 'step_number',
		'field_lh_step_title'               => 'step_title',
		'field_lh_step_text'                => 'step_text',
	);
}

/**
 * Convert field_lh_* key to clean field name when possible.
 *
 * @param string $selector Key or field name.
 * @return string
 */
function lh_field_key_to_name( $selector ) {
	$map = lh_field_key_map();
	return isset( $map[ $selector ] ) ? $map[ $selector ] : $selector;
}

/**
 * Recursively convert repeater field_lh_* subkeys into clean field names for fallback storage.
 *
 * @param mixed $value Raw value.
 * @return mixed
 */
function lh_normalize_fallback_value( $value ) {
	if ( ! is_array( $value ) ) {
		return $value;
	}
	$map = lh_field_key_map();
	$out = array();
	foreach ( $value as $k => $v ) {
		$clean_key         = is_string( $k ) && isset( $map[ $k ] ) ? $map[ $k ] : $k;
		$out[ $clean_key ] = lh_normalize_fallback_value( $v );
	}
	return $out;
}

/**
 * Read a Theme Option from the dedicated Lingo House ACF options storage target
 * with automatic fallback when ACF PRO is unavailable.
 *
 * @param string $key     Field name.
 * @param mixed  $default Default value if empty.
 * @return mixed
 */
function lh_option( $key, $default = '' ) {
	$val = null;
	if ( function_exists( 'acf_is_pro' ) && acf_is_pro() && function_exists( 'get_field' ) ) {
		$val = get_field( $key, LINGOHOUSE_OPTIONS_ID );
		if ( null === $val || '' === $val || false === $val || ( is_array( $val ) && empty( $val ) ) ) {
			$val = get_field( $key, 'option' );
		}
	}

	if ( null === $val || '' === $val || false === $val || ( is_array( $val ) && empty( $val ) ) ) {
		$val = get_option( 'lh_fallback_opt_' . $key, '' );
	}
	if ( null === $val || '' === $val || false === $val || ( is_array( $val ) && empty( $val ) ) ) {
		$val = get_option( LINGOHOUSE_OPTIONS_ID . '_' . $key, '' );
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
 * Read a Front Page / Post ACF field with automatic fallback to native meta and Theme Options.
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

	$val = null;
	if ( $post_id && function_exists( 'acf_is_pro' ) && acf_is_pro() && function_exists( 'get_field' ) ) {
		$val = get_field( $key, $post_id );
	}

	if ( null === $val || '' === $val || false === $val || ( is_array( $val ) && empty( $val ) ) ) {
		$val = $post_id ? get_post_meta( (int) $post_id, '_lh_fallback_' . $key, true ) : '';
	}
	if ( null === $val || '' === $val || false === $val || ( is_array( $val ) && empty( $val ) ) ) {
		if ( $post_id && function_exists( 'get_field' ) ) {
			$val = get_field( $key, $post_id );
		}
	}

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
