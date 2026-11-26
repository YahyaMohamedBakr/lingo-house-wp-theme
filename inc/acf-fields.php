<?php
/**
 * ACF Field Groups: Theme Options & Legal Pages
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'      => 'group_lh_theme_options',
		'title'    => 'Lingo House – Globale Einstellungen',
		'fields'   => array(
			// TAB 1: BRAND & HEADER
			array(
				'key'       => 'field_lh_opt_tab_brand',
				'label'     => '1. Marke & Header',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_lh_logo_dark',
				'label'         => 'Header-Logo (für hellen Hintergrund)',
				'name'          => 'logo_dark',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'instructions'  => 'Optional: Eigenes Logo aus der Mediathek wählen. Leer lassen für das integrierte Lingo House Vektor-Logo.',
			),
			array(
				'key'           => 'field_lh_logo_light',
				'label'         => 'Footer-Logo (für dunklen Hintergrund)',
				'name'          => 'logo_light',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			),
			array(
				'key'           => 'field_lh_site_favicon',
				'label'         => 'Favicon',
				'name'          => 'site_favicon',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'thumbnail',
			),
			array(
				'key'           => 'field_lh_header_cta_text',
				'label'         => 'Header CTA Button-Text',
				'name'          => 'header_cta_text',
				'type'          => 'text',
				'default_value' => 'Erstgespräch buchen',
			),
			array(
				'key'           => 'field_lh_header_cta_url',
				'label'         => 'Header CTA Ziel-URL / Anker',
				'name'          => 'header_cta_url',
				'type'          => 'text',
				'default_value' => '#termin',
			),
			array(
				'key'           => 'field_lh_header_mobile_menu_label',
				'label'         => 'Mobiles Menü-Button Label',
				'name'          => 'header_mobile_menu_label',
				'type'          => 'text',
				'default_value' => 'Menü',
			),

			// TAB 2: BOOKING & FORMS
			array(
				'key'       => 'field_lh_opt_tab_booking',
				'label'     => '2. Terminbuchung & Formulare',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'          => 'field_lh_booking_calendly_url',
				'label'        => 'Calendly / Cal.com Buchungs-URL',
				'name'         => 'booking_calendly_url',
				'type'         => 'url',
				'instructions' => 'Wenn hinterlegt, wird der Kalender aus DSGVO-Gründen erst nach aktivem Klick (2-Klick-Lösung) geladen.',
			),
			array(
				'key'          => 'field_lh_booking_custom_embed',
				'label'        => 'Alternativer Booking Embed-Code (HTML/Iframe)',
				'name'         => 'booking_custom_embed',
				'type'         => 'textarea',
				'rows'         => 3,
				'instructions' => 'Optionaler Embed-Code, falls Sie keinen Standard-Calendly-Link verwenden.',
			),
			array(
				'key'           => 'field_lh_booking_gate_title',
				'label'         => '2-Klick-Gate Überschrift',
				'name'          => 'booking_gate_title',
				'type'          => 'text',
				'default_value' => 'Direkte Online-Terminbuchung (DSGVO-geschützt)',
			),
			array(
				'key'           => 'field_lh_booking_gate_text',
				'label'         => '2-Klick-Gate Datenschutzhinweis',
				'name'          => 'booking_gate_text',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Zum Schutz Ihrer Daten wird das externe Buchungswidget erst nach Ihrer Zustimmung geladen.',
			),
			array(
				'key'           => 'field_lh_booking_gate_btn_label',
				'label'         => '2-Klick-Gate Button-Text',
				'name'          => 'booking_gate_btn_label',
				'type'          => 'text',
				'default_value' => 'Terminkalender laden',
			),
			array(
				'key'           => 'field_lh_booking_placeholder_note',
				'label'         => 'Hinweis falls noch keine Buchungs-URL hinterlegt ist',
				'name'          => 'booking_placeholder_note',
				'type'          => 'text',
				'default_value' => 'Calendly / Booking Widget (URL in den Theme-Einstellungen hinterlegen)',
			),
			array(
				'key'           => 'field_lh_lead_recipient_email',
				'label'         => 'Empfänger-E-Mail für neue Leads',
				'name'          => 'lead_recipient_email',
				'type'          => 'email',
				'default_value' => 'kontakt@lingo-house.example',
			),
			array(
				'key'           => 'field_lh_privacy_notice_form_text',
				'label'         => 'Datenschutz-Checkbox Text im Formular',
				'name'          => 'privacy_notice_form_text',
				'type'          => 'text',
				'default_value' => 'Ich stimme der Verarbeitung meiner Angaben zur Terminvereinbarung gemäß Datenschutzerklärung zu.',
			),
			array(
				'key'           => 'field_lh_msg_hero_success',
				'label'         => 'Meldung nach Hero-E-Mail Eingabe',
				'name'          => 'msg_hero_success',
				'type'          => 'text',
				'default_value' => 'Ihre E-Mail wurde vorgemerkt. Berechnen Sie jetzt Ihr Einsparpotenzial:',
			),
			array(
				'key'           => 'field_lh_msg_booking_success',
				'label'         => 'Erfolgsmeldung nach Terminanfrage',
				'name'          => 'msg_booking_success',
				'type'          => 'text',
				'default_value' => 'Vielen Dank! Ihre Terminanfrage wurde erfolgreich übermittelt. Unser Management meldet sich kurzfristig bei Ihnen.',
			),
			array(
				'key'           => 'field_lh_msg_sending',
				'label'         => 'Ladestatus-Text beim Senden',
				'name'          => 'msg_sending',
				'type'          => 'text',
				'default_value' => 'Anfrage wird übermittelt …',
			),
			array(
				'key'           => 'field_lh_msg_error_email',
				'label'         => 'Fehlermeldung ungültige E-Mail',
				'name'          => 'msg_error_email',
				'type'          => 'text',
				'default_value' => 'Bitte geben Sie eine gültige geschäftliche E-Mail-Adresse ein.',
			),
			array(
				'key'           => 'field_lh_msg_error_fields',
				'label'         => 'Fehlermeldung Pflichtfelder',
				'name'          => 'msg_error_fields',
				'type'          => 'text',
				'default_value' => 'Bitte füllen Sie alle Pflichtfelder aus und bestätigen Sie die Datenschutzerklärung.',
			),
			array(
				'key'           => 'field_lh_msg_error_network',
				'label'         => 'Fehlermeldung Netzwerk',
				'name'          => 'msg_error_network',
				'type'          => 'text',
				'default_value' => 'Verbindungsfehler. Bitte versuchen Sie es erneut.',
			),

			// TAB 3: FOOTER & RECHTLICHES
			array(
				'key'       => 'field_lh_opt_tab_footer',
				'label'     => '3. Footer & Rechtliches (Impressum)',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_lh_footer_company_tagline',
				'label'         => 'Footer Unternehmensbeschreibung',
				'name'          => 'footer_company_tagline',
				'type'          => 'text',
				'default_value' => 'Lingo House – Premium Nearshore Customer Experience Hub.',
			),
			array(
				'key'           => 'field_lh_footer_copyright',
				'label'         => 'Copyright-Zeile',
				'name'          => 'footer_copyright',
				'type'          => 'text',
				'default_value' => '© 2026 Lingo House. Alle Rechte vorbehalten.',
			),
			array(
				'key'           => 'field_lh_legal_company_name',
				'label'         => 'Rechtlicher Firmenname (Platzhalter)',
				'name'          => 'legal_company_name',
				'type'          => 'text',
				'default_value' => '[PLATZHALTER: Lingo House Nearshore CX GmbH]',
			),
			array(
				'key'           => 'field_lh_legal_address',
				'label'         => 'Geschäftsadresse (Platzhalter)',
				'name'          => 'legal_address',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => "[PLATZHALTER: Musterstraße 12, 10115 Berlin, Deutschland]\nNearshore Operations Hub: Kairo, Ägypten",
			),
			array(
				'key'           => 'field_lh_legal_representative',
				'label'         => 'Vertretungsberechtigte Person (Platzhalter)',
				'name'          => 'legal_representative',
				'type'          => 'text',
				'default_value' => '[PLATZHALTER: Geschäftsführer Vorname Nachname]',
			),
			array(
				'key'           => 'field_lh_legal_register_info',
				'label'         => 'Handelsregister & USt-IdNr. (Platzhalter)',
				'name'          => 'legal_register_info',
				'type'          => 'text',
				'default_value' => '[PLATZHALTER: Amtsgericht Charlottenburg, HRB 000000 · USt-IdNr.: DE000000000]',
			),
			array(
				'key'           => 'field_lh_contact_email',
				'label'         => 'Kontakt-E-Mail (Impressum/Datenschutz)',
				'name'          => 'contact_email',
				'type'          => 'email',
				'default_value' => 'kontakt@lingo-house.example',
			),
			array(
				'key'           => 'field_lh_contact_phone',
				'label'         => 'Kontakt-Telefon (Platzhalter)',
				'name'          => 'contact_phone',
				'type'          => 'text',
				'default_value' => '+49 (0) 30 0000 0000',
			),

			// TAB 4: SEO
			array(
				'key'       => 'field_lh_opt_tab_seo',
				'label'     => '4. SEO & Meta',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_lh_seo_meta_description',
				'label'         => 'Meta-Description (Startseite)',
				'name'          => 'seo_meta_description',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Lingo House liefert hochqualifizierte deutschsprachige Support-Teams (C1/C2) auf CET-Zeitzone. Bis zu 50 % geringere CX-Personalkosten, 100 % DSGVO-konform.',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'lingohouse-options',
				),
			),
		),
	) );

	// Legal page metadata fields
	acf_add_local_field_group( array(
		'key'      => 'group_lh_legal_page_fields',
		'title'    => 'Rechtliche Seite – Zusatzangaben',
		'fields'   => array(
			array(
				'key'           => 'field_lh_legal_page_badge',
				'label'         => 'Kategorie-Badge',
				'name'          => 'legal_page_badge',
				'type'          => 'text',
				'default_value' => 'Rechtliche Hinweise',
			),
			array(
				'key'           => 'field_lh_legal_last_updated',
				'label'         => 'Stand / Aktualisierung',
				'name'          => 'legal_last_updated',
				'type'          => 'text',
				'default_value' => 'Stand: November 2026 (Vorläufige Platzhalterdaten)',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-templates/page-legal.php',
				),
			),
		),
	) );
} );
