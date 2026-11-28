<?php
/**
 * Dynamic ACF/Fallback Helpers, Page Links, Logo Renderer & Clean SVG Icon Library
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Map every ACF field key (field_lh_*) to its clean storage name.
 *
 * @return array<string,string>
 */
function lh_field_key_map() {
	return array(
		// Theme Options - Tab 1: Brand, Header & Footer
		'field_lh_logo_dark'                => 'logo_dark',
		'field_lh_logo_light'               => 'logo_light',
		'field_lh_site_favicon'             => 'site_favicon',
		'field_lh_header_cta_text'          => 'header_cta_text',
		'field_lh_header_cta_url'           => 'header_cta_url',
		'field_lh_header_mobile_menu_label' => 'header_mobile_menu_label',
		'field_lh_footer_company_tagline'   => 'footer_company_tagline',
		'field_lh_footer_copyright'         => 'footer_copyright',

		// Theme Options - Tab 2: Contact, WhatsApp & Booking
		'field_lh_contact_email'            => 'contact_email',
		'field_lh_contact_phone'            => 'contact_phone',
		'field_lh_whatsapp_number'          => 'whatsapp_number',
		'field_lh_whatsapp_label'           => 'whatsapp_label',
		'field_lh_whatsapp_note'            => 'whatsapp_note',
		'field_lh_booking_calendly_url'     => 'booking_calendly_url',
		'field_lh_booking_custom_embed'     => 'booking_custom_embed',
		'field_lh_booking_gate_title'       => 'booking_gate_title',
		'field_lh_booking_gate_text'        => 'booking_gate_text',
		'field_lh_booking_gate_btn_label'   => 'booking_gate_btn_label',
		'field_lh_lead_recipient_email'     => 'lead_recipient_email',
		'field_lh_privacy_notice_form_text' => 'privacy_notice_form_text',
		'field_lh_msg_booking_success'      => 'msg_booking_success',
		'field_lh_msg_sending'              => 'msg_sending',
		'field_lh_msg_error_email'          => 'msg_error_email',
		'field_lh_msg_error_fields'         => 'msg_error_fields',
		'field_lh_msg_error_network'        => 'msg_error_network',

		// Theme Options - Tab 3: Shared FAQ & Bottom Navy CTA
		'field_lh_faq_section_title'        => 'faq_section_title',
		'field_lh_faq_items'                => 'faq_items',
		'field_lh_faq_question'             => 'question',
		'field_lh_faq_answer'               => 'answer',
		'field_lh_bottom_cta_title'         => 'bottom_cta_title',
		'field_lh_bottom_cta_text'          => 'bottom_cta_text',
		'field_lh_bottom_cta_btn_text'      => 'bottom_cta_btn_text',
		'field_lh_bottom_cta_btn_url'       => 'bottom_cta_btn_url',

		// Theme Options - Tab 4: Legal Placeholders
		'field_lh_legal_company_name'       => 'legal_company_name',
		'field_lh_legal_form'               => 'legal_form',
		'field_lh_legal_representative'     => 'legal_representative',
		'field_lh_legal_address'            => 'legal_address',
		'field_lh_legal_register_court'     => 'legal_register_court',
		'field_lh_legal_register_number'    => 'legal_register_number',
		'field_lh_legal_ust_id'             => 'legal_ust_id',
		'field_lh_legal_operational_loc'    => 'legal_operational_location',
		'field_lh_legal_hosting_provider'   => 'legal_hosting_provider',
		'field_lh_legal_lawyer_notice'      => 'legal_lawyer_notice',

		// Theme Options - Tab 5: SEO
		'field_lh_seo_meta_description'     => 'seo_meta_description',

		// Legal Page Fields
		'field_lh_legal_page_badge'         => 'legal_page_badge',
		'field_lh_legal_last_updated'       => 'legal_last_updated',

		// Front Page - Section 1: Hero
		'field_lh_hero_title'               => 'hero_title',
		'field_lh_hero_subtitle'            => 'hero_subtitle',
		'field_lh_hero_primary_btn_text'    => 'hero_primary_btn_text',
		'field_lh_hero_primary_btn_url'     => 'hero_primary_btn_url',
		'field_lh_hero_secondary_link_text' => 'hero_secondary_link_text',
		'field_lh_hero_secondary_link_url'  => 'hero_secondary_link_url',
		'field_lh_hero_dsgvo_note'          => 'hero_dsgvo_note',

		// Front Page - Section 2: Pilot (Testen Sie uns)
		'field_lh_pilot_title'              => 'pilot_title',
		'field_lh_pilot_cards'              => 'pilot_cards',
		'field_lh_pilot_icon'               => 'icon',
		'field_lh_pilot_card_title'         => 'title',
		'field_lh_pilot_card_text'          => 'text',

		// Front Page - Section 3: Workflow (3 Circles + 3 Steps)
		'field_lh_workflow_title'           => 'workflow_title',
		'field_lh_workflow_circles'         => 'workflow_circles',
		'field_lh_wf_circle_icon'           => 'icon',
		'field_lh_wf_circle_word'           => 'word',
		'field_lh_workflow_steps'           => 'workflow_steps',
		'field_lh_wf_step_num'              => 'step_number',
		'field_lh_wf_step_title'            => 'title',
		'field_lh_wf_step_text'             => 'text',

		// Front Page - Section 4: Home Services Preview
		'field_lh_home_services_title'      => 'home_services_title',
		'field_lh_home_services_cards'      => 'home_services_cards',
		'field_lh_hs_icon'                  => 'icon',
		'field_lh_hs_title'                 => 'title',
		'field_lh_hs_text'                  => 'text',
		'field_lh_home_services_link_text'  => 'home_services_link_text',
		'field_lh_home_services_link_url'   => 'home_services_link_url',

		// Front Page - Section 5: Industries / Target Group
		'field_lh_industries_title'         => 'industries_title',
		'field_lh_industries_cards'         => 'industries_cards',
		'field_lh_ind_icon'                 => 'icon',
		'field_lh_ind_title'                => 'title',
		'field_lh_ind_example'              => 'example_text',

		// Front Page - Section 6: Offer Calculation & Flexible Calculator
		'field_lh_calc_section_title'       => 'calc_section_title',
		'field_lh_calc_factors'             => 'calc_factors',
		'field_lh_cf_icon'                  => 'icon',
		'field_lh_cf_title'                 => 'title',
		'field_lh_cf_text'                  => 'text',
		'field_lh_calc_note'                => 'calc_note',
		'field_lh_calc_enable_interactive'  => 'calc_enable_interactive',
		'field_lh_calc_example_badge'       => 'calc_example_badge',
		'field_lh_calc_formula_heading'     => 'calc_formula_heading',
		'field_lh_calc_formula_display'     => 'calc_formula_display',
		'field_lh_calc_tickets_label'       => 'calc_tickets_label',
		'field_lh_calc_tickets_min'         => 'calc_tickets_min',
		'field_lh_calc_tickets_max'         => 'calc_tickets_max',
		'field_lh_calc_tickets_step'        => 'calc_tickets_step',
		'field_lh_calc_tickets_default'     => 'calc_tickets_default',
		'field_lh_calc_tickets_unit'        => 'calc_tickets_unit',
		'field_lh_calc_minutes_per_ticket'  => 'calc_minutes_per_ticket',
		'field_lh_calc_hours_per_fte'       => 'calc_hours_per_fte',
		'field_lh_calc_hourly_rate_eur'     => 'calc_hourly_rate_eur',
		'field_lh_calc_currency_symbol'     => 'calc_currency_symbol',
		'field_lh_calc_hours_unit'          => 'calc_hours_unit',
		'field_lh_calc_fte_unit'            => 'calc_fte_unit',
		'field_lh_calc_modes_label'         => 'calc_modes_label',
		'field_lh_calc_modes'               => 'calc_modes',
		'field_lh_cm_label'                 => 'label',
		'field_lh_cm_factor'                => 'factor',
		'field_lh_calc_channels_label'      => 'calc_channels_label',
		'field_lh_calc_channels'            => 'calc_channels',
		'field_lh_cc_label'                 => 'label',
		'field_lh_cc_factor'                => 'factor',
		'field_lh_calc_result_hours_label'  => 'calc_result_hours_label',
		'field_lh_calc_result_fte_label'    => 'calc_result_fte_label',
		'field_lh_calc_result_cost_label'   => 'calc_result_cost_label',
		'field_lh_calc_disclaimer'          => 'calc_disclaimer',
		'field_lh_calc_cta_text'            => 'calc_cta_text',
		'field_lh_calc_cta_url'             => 'calc_cta_url',

		// Front Page - Section 7: Why Lingo House
		'field_lh_why_title'                => 'why_title',
		'field_lh_why_cards'                => 'why_cards',
		'field_lh_why_icon'                 => 'icon',
		'field_lh_why_card_title'           => 'title',
		'field_lh_why_card_text'            => 'text',

		// Front Page - Section 8: FAQ & CTA Toggles
		'field_lh_home_show_faq'            => 'home_show_faq',
		'field_lh_home_show_bottom_cta'     => 'home_show_bottom_cta',

		// Subpage: Leistungen
		'field_lh_leist_intro'              => 'leistungen_intro',
		'field_lh_leist_channels_title'     => 'leistungen_channels_title',
		'field_lh_leist_channels'           => 'leistungen_channels',
		'field_lh_lc_icon'                  => 'icon',
		'field_lh_lc_title'                 => 'title',
		'field_lh_lc_text'                  => 'text',
		'field_lh_leist_systems_title'      => 'leistungen_systems_title',
		'field_lh_leist_systems'            => 'leistungen_systems',
		'field_lh_ls_icon'                  => 'icon',
		'field_lh_ls_title'                 => 'title',
		'field_lh_ls_text'                  => 'text',
		'field_lh_leist_systems_note'       => 'leistungen_systems_note',
		'field_lh_leist_hours_title'        => 'leistungen_hours_title',
		'field_lh_leist_hours_text'         => 'leistungen_hours_text',
		'field_lh_leist_langs_title'        => 'leistungen_languages_title',
		'field_lh_leist_langs'              => 'leistungen_languages',
		'field_lh_ll_name'                  => 'language_name',
		'field_lh_ll_note'                  => 'language_note',
		'field_lh_leist_langtest_title'     => 'leistungen_langtest_title',
		'field_lh_leist_langtest_text'      => 'leistungen_langtest_text',
		'field_lh_leist_sec_title'          => 'leistungen_security_title',
		'field_lh_leist_sec_text'           => 'leistungen_security_text',
		'field_lh_leist_avail_title'        => 'leistungen_availability_title',
		'field_lh_leist_avail_text'         => 'leistungen_availability_text',
		'field_lh_leist_start_text'         => 'leistungen_start_text',
		'field_lh_leist_show_faq'           => 'leistungen_show_faq',
		'field_lh_leist_show_cta'           => 'leistungen_show_cta',

		// Subpage: Über uns
		'field_lh_about_intro'              => 'about_intro',
		'field_lh_about_location_label'     => 'about_location_label',
		'field_lh_about_location_value'     => 'about_location_value',
		'field_lh_about_promise_title'      => 'about_promise_title',
		'field_lh_about_promises'           => 'about_promises',
		'field_lh_ap_icon'                  => 'icon',
		'field_lh_ap_title'                 => 'title',
		'field_lh_ap_text'                  => 'text',
		'field_lh_about_how_title'          => 'about_how_title',
		'field_lh_about_how_text'           => 'about_how_text',
		'field_lh_about_privacy_title'      => 'about_privacy_title',
		'field_lh_about_privacy_text'       => 'about_privacy_text',
		'field_lh_about_show_cta'           => 'about_show_cta',

		// Subpage: Erstgespräch buchen (9-Field Form)
		'field_lh_book_intro'               => 'booking_intro',
		'field_lh_book_form_title'          => 'booking_form_title',
		'field_lh_book_lbl_name'            => 'book_label_name',
		'field_lh_book_lbl_company'         => 'book_label_company',
		'field_lh_book_lbl_branch'          => 'book_label_branch',
		'field_lh_book_branches'            => 'book_branches',
		'field_lh_bb_label'                 => 'branch_label',
		'field_lh_book_lbl_tickets'         => 'book_label_tickets',
		'field_lh_book_lbl_languages'       => 'book_label_languages',
		'field_lh_book_lbl_channels'        => 'book_label_channels',
		'field_lh_book_lbl_helpdesk'        => 'book_label_helpdesk',
		'field_lh_book_lbl_email'           => 'book_label_email',
		'field_lh_book_lbl_phone'           => 'book_label_phone',
		'field_lh_book_submit_text'         => 'book_submit_text',
		'field_lh_book_direct_title'        => 'book_direct_title',
		'field_lh_book_show_calendly'       => 'book_show_calendly',
	);
}

/**
 * Convert field_lh_* key to clean field name.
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
 * Read a Theme Option from ACF PRO or fallback storage.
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
 * Read a Page/Post ACF field with automatic fallback to native meta and Theme Options.
 *
 * @param string   $key     Field name.
 * @param mixed    $default Default value if unset.
 * @param int|null $post_id Target post ID (defaults to current post or front page).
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
 * Resolve page URL dynamically by slug with fallback path.
 *
 * @param string $slug Page slug.
 * @return string
 */
function lh_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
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
 * Build WhatsApp Business URL cleanly from phone number.
 *
 * @param string $number Raw phone string.
 * @return string
 */
function lh_whatsapp_url( $number ) {
	$digits = preg_replace( '/[^0-9]/', '', (string) $number );
	if ( empty( $digits ) ) {
		return '#';
	}
	return 'https://wa.me/' . $digits;
}

/**
 * Render brand logo cleanly (ACF custom image -> WP custom_logo -> bundled clean vector SVG).
 *
 * @param string $variant 'dark' for light backgrounds, 'light' for dark footer surface.
 * @return string
 */
function lh_logo_html( $variant = 'dark' ) {
	$option_key = ( 'light' === $variant ) ? 'logo_light' : 'logo_dark';
	$logo_id    = lh_option( $option_key );

	if ( $logo_id ) {
		$img_url = wp_get_attachment_image_url( (int) $logo_id, 'full' );
		if ( $img_url ) {
			return sprintf(
				'<img src="%1$s" alt="%2$s" class="brand-logo-img" width="240" height="44" decoding="async">',
				esc_url( $img_url ),
				esc_attr( get_bloginfo( 'name' ) . ' – Deutschsprachiger Kundenservice' )
			);
		}
	}

	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id && 'dark' === $variant ) {
		$img_url = wp_get_attachment_image_url( (int) $custom_logo_id, 'full' );
		if ( $img_url ) {
			return sprintf(
				'<img src="%1$s" alt="%2$s" class="brand-logo-img" width="240" height="44" decoding="async">',
				esc_url( $img_url ),
				esc_attr( get_bloginfo( 'name' ) . ' – Deutschsprachiger Kundenservice' )
			);
		}
	}

	$svg_file = ( 'light' === $variant ) ? 'assets/images/logo-lingohouse-white.svg' : 'assets/images/logo-lingohouse.svg';
	return sprintf(
		'<img src="%1$s" alt="%2$s" class="brand-logo-img" width="250" height="44" decoding="async">',
		esc_url( get_theme_file_uri( $svg_file ) ),
		esc_attr( get_bloginfo( 'name' ) . ' – Deutschsprachiger Kundenservice' )
	);
}

/**
 * Crisp 24x24 architectural SVG icon library (100% local, zero external requests).
 *
 * @param string $name Icon key.
 * @return string
 */
function lh_icon( $name ) {
	$icons = array(
		'shield'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
		'clock'        => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
		'language'     => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/><path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/></svg>',
		'phone'        => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'mail'         => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>',
		'chat'         => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
		'package'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16.5 9.4-9-5.19"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
		'shopping'     => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
		'plane'        => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>',
		'briefcase'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
		'target'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/></svg>',
		'bar-chart'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
		'file-check'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m9 15 2 2 4-4"/></svg>',
		'sliders'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
		'layers'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
		'lock'         => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>',
		'calculator'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="11" x2="8.01" y2="11"/><line x1="12" y1="11" x2="12.01" y2="11"/><line x1="16" y1="11" x2="16.01" y2="11"/><line x1="8" y1="15" x2="8.01" y2="15"/><line x1="12" y1="15" x2="12.01" y2="15"/><line x1="16" y1="15" x2="16.01" y2="15"/></svg>',
		'rocket'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>',
		'map-pin'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
		'check'        => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
		'arrow'        => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
		'chevron-down' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>',
		'calendar'     => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
		'menu'         => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'        => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['shield'];
}

/**
 * Icon choices array shared across ACF field schemas.
 *
 * @return array<string,string>
 */
function lh_icon_choices() {
	return array(
		'target'     => 'Ziel / Pilotprojekt',
		'file-check' => 'Vertrag / Ausstiegsklausel / AVV',
		'bar-chart'  => 'Berichte / Qualitätskontrolle',
		'phone'      => 'Telefon-Support',
		'mail'       => 'E-Mail & Ticket-Support',
		'chat'       => 'Live-Chat',
		'package'    => 'Bestell- & Retourenmanagement',
		'shopping'   => 'E-Commerce',
		'plane'      => 'Tourismus & Reisen',
		'briefcase'  => 'Telekommunikation & B2B',
		'clock'      => 'Betriebszeiten',
		'language'   => 'Sprachen & Kanäle',
		'shield'     => 'Datenschutz / Prüfung',
		'lock'       => 'Sicherheit & VPN',
		'sliders'    => 'Ticketvolumen / Parameter',
		'layers'     => 'Systeme & Integration',
		'calculator' => 'Angebot / Kalkulation',
		'rocket'     => 'Start / Umsetzung',
		'calendar'   => 'Erstgespräch / Termin',
	);
}
