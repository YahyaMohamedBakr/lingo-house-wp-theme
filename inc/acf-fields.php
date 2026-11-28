<?php
/**
 * ACF Field Groups: Theme Options (Brand, Contact, Shared FAQ/CTA, Legal Placeholders) & Legal Pages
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
			// TAB 1: BRAND, HEADER & FOOTER
			array(
				'key'       => 'field_lh_opt_tab_brand',
				'label'     => '1. Marke, Header & Footer',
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
				'instructions'  => 'Optional: Eigenes Logo wählen. Standardmäßig wird das integrierte SVG-Logo mit „Deutschsprachiger Kundenservice“ angezeigt.',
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
				'key'   => 'field_lh_header_cta_text',
				'label' => 'Header CTA Button-Text (Rechts)',
				'name'  => 'header_cta_text',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_header_cta_url',
				'label' => 'Header CTA Ziel-URL',
				'name'  => 'header_cta_url',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_header_mobile_menu_label',
				'label' => 'Mobiles Menü-Button Label',
				'name'  => 'header_mobile_menu_label',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_footer_company_tagline',
				'label' => 'Footer Unternehmenszeile',
				'name'  => 'footer_company_tagline',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_footer_copyright',
				'label' => 'Copyright-Zeile',
				'name'  => 'footer_copyright',
				'type'  => 'text',
			),

			// TAB 2: CONTACT, WHATSAPP & BOOKING
			array(
				'key'       => 'field_lh_opt_tab_booking',
				'label'     => '2. Kontakt, WhatsApp & Buchung',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'     => 'field_lh_contact_email',
				'label'   => 'E-Mail-Adresse (Kontakt & Impressum)',
				'name'    => 'contact_email',
				'type'    => 'email',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_contact_phone',
				'label'   => 'Telefonnummer (Kontakt & Impressum)',
				'name'    => 'contact_phone',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_whatsapp_number',
				'label'   => 'WhatsApp Business Nummer (nur eingehend)',
				'name'    => 'whatsapp_number',
				'type'    => 'text',
				'wrapper' => array( 'width' => '34' ),
			),
			array(
				'key'     => 'field_lh_whatsapp_label',
				'label'   => 'WhatsApp Business Titel',
				'name'    => 'whatsapp_label',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_whatsapp_note',
				'label'   => 'WhatsApp Business Hinweis',
				'name'    => 'whatsapp_note',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'          => 'field_lh_booking_calendly_url',
				'label'        => 'Optional: Calendly / Cal.com Buchungs-URL',
				'name'         => 'booking_calendly_url',
				'type'         => 'url',
				'instructions' => 'Falls hinterlegt, wird ein DSGVO-konformer 2-Klick-Kalender auf der Buchungsseite angeboten.',
			),
			array(
				'key'   => 'field_lh_booking_custom_embed',
				'label' => 'Optional: Alternativer Booking Embed-Code',
				'name'  => 'booking_custom_embed',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'     => 'field_lh_booking_gate_title',
				'label'   => '2-Klick-Gate Überschrift',
				'name'    => 'booking_gate_title',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_booking_gate_btn_label',
				'label'   => '2-Klick-Gate Button-Text',
				'name'    => 'booking_gate_btn_label',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'   => 'field_lh_booking_gate_text',
				'label' => '2-Klick-Gate Datenschutzhinweis',
				'name'  => 'booking_gate_text',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_lead_recipient_email',
				'label' => 'Empfänger-E-Mail für neue Anfragen (Benachrichtigung)',
				'name'  => 'lead_recipient_email',
				'type'  => 'email',
			),
			array(
				'key'   => 'field_lh_privacy_notice_form_text',
				'label' => 'Datenschutz-Checkbox Text im Buchungsformular',
				'name'  => 'privacy_notice_form_text',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_msg_booking_success',
				'label' => 'Erfolgsmeldung nach Formularversand',
				'name'  => 'msg_booking_success',
				'type'  => 'text',
			),
			array(
				'key'     => 'field_lh_msg_sending',
				'label'   => 'Ladestatus-Text',
				'name'    => 'msg_sending',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
			array(
				'key'     => 'field_lh_msg_error_email',
				'label'   => 'Fehler: Ungültige E-Mail',
				'name'    => 'msg_error_email',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
			array(
				'key'     => 'field_lh_msg_error_fields',
				'label'   => 'Fehler: Pflichtfelder',
				'name'    => 'msg_error_fields',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
			array(
				'key'     => 'field_lh_msg_error_network',
				'label'   => 'Fehler: Netzwerk',
				'name'    => 'msg_error_network',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),

			// TAB 3: SHARED FAQ & BOTTOM NAVY CTA
			array(
				'key'       => 'field_lh_opt_tab_shared',
				'label'     => '3. Gemeinsame Inhalte (FAQ & Abschluss-CTA)',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_faq_section_title',
				'label' => 'FAQ Überschrift (Startseite & Leistungen)',
				'name'  => 'faq_section_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_faq_items',
				'label'        => 'Häufige Fragen für Entscheider (Akkordeon)',
				'name'         => 'faq_items',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Frage hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_faq_question',
						'label' => 'Frage',
						'name'  => 'question',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_lh_faq_answer',
						'label' => 'Antwort',
						'name'  => 'answer',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),
			array(
				'key'   => 'field_lh_bottom_cta_title',
				'label' => 'Abschluss-Banner (Navy) Überschrift',
				'name'  => 'bottom_cta_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_bottom_cta_text',
				'label' => 'Abschluss-Banner Text',
				'name'  => 'bottom_cta_text',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'     => 'field_lh_bottom_cta_btn_text',
				'label'   => 'Abschluss-Banner Button-Text',
				'name'    => 'bottom_cta_btn_text',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_bottom_cta_btn_url',
				'label'   => 'Abschluss-Banner Button-URL',
				'name'    => 'bottom_cta_btn_url',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),

			// TAB 4: LEGAL PLACEHOLDERS
			array(
				'key'       => 'field_lh_opt_tab_legal',
				'label'     => '4. Rechtliche Angaben (Platzhalter)',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'     => 'field_lh_legal_company_name',
				'label'   => 'Firmenname (Platzhalter)',
				'name'    => 'legal_company_name',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_legal_form',
				'label'   => 'Rechtsform (Platzhalter)',
				'name'    => 'legal_form',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'   => 'field_lh_legal_representative',
				'label' => 'Geschäftsführer laut Handelsregister (Platzhalter)',
				'name'  => 'legal_representative',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_legal_address',
				'label' => 'Unternehmensanschrift (Platzhalter)',
				'name'  => 'legal_address',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'     => 'field_lh_legal_register_court',
				'label'   => 'Registergericht (Platzhalter)',
				'name'    => 'legal_register_court',
				'type'    => 'text',
				'wrapper' => array( 'width' => '34' ),
			),
			array(
				'key'     => 'field_lh_legal_register_number',
				'label'   => 'Registernummer (Platzhalter)',
				'name'    => 'legal_register_number',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_legal_ust_id',
				'label'   => 'Umsatzsteuer-ID (Platzhalter)',
				'name'    => 'legal_ust_id',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_legal_operational_loc',
				'label'   => 'Betriebsstandort',
				'name'    => 'legal_operational_location',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_legal_hosting_provider',
				'label'   => 'Hosting-Anbieter (Datenschutz Platzhalter)',
				'name'    => 'legal_hosting_provider',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'   => 'field_lh_legal_lawyer_notice',
				'label' => 'Hinweis zur juristischen Prüfung',
				'name'  => 'legal_lawyer_notice',
				'type'  => 'text',
			),

			// TAB 5: SEO
			array(
				'key'       => 'field_lh_opt_tab_seo',
				'label'     => '5. SEO & Meta',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_seo_meta_description',
				'label' => 'Meta-Description (Startseite)',
				'name'  => 'seo_meta_description',
				'type'  => 'textarea',
				'rows'  => 2,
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

	acf_add_local_field_group( array(
		'key'      => 'group_lh_legal_page_fields',
		'title'    => 'Rechtliche Seite – Zusatzangaben',
		'fields'   => array(
			array(
				'key'   => 'field_lh_legal_page_badge',
				'label' => 'Kategorie-Hinweis',
				'name'  => 'legal_page_badge',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_legal_last_updated',
				'label' => 'Stand / Aktualisierung',
				'name'  => 'legal_last_updated',
				'type'  => 'text',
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
