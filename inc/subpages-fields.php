<?php
/**
 * ACF Field Groups for Dedicated Subpages: Leistungen, Über uns, Erstgespräch buchen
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

	$icon_choices = lh_icon_choices();

	// 1. LEISTUNGEN PAGE
	acf_add_local_field_group( array(
		'key'            => 'group_lh_page_leistungen',
		'title'          => 'Leistungen – Seiteninhalte (100 % steuerbar)',
		'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ),
		'fields'         => array(
			array(
				'key'       => 'field_lh_leist_tab_intro',
				'label'     => '1. Einleitung & Kanäle',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_leist_intro',
				'label' => 'Einleitung',
				'name'  => 'leistungen_intro',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_leist_channels_title',
				'label' => 'Kanäle Überschrift (H2)',
				'name'  => 'leistungen_channels_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_leist_channels',
				'label'        => 'Kanäle / Leistungsbereiche (4 Karten)',
				'name'         => 'leistungen_channels',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Kanal hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_lc_icon',
						'label'   => 'Icon',
						'name'    => 'icon',
						'type'    => 'select',
						'choices' => $icon_choices,
						'wrapper' => array( 'width' => '25' ),
					),
					array(
						'key'     => 'field_lh_lc_title',
						'label'   => 'Titel',
						'name'    => 'title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '35' ),
					),
					array(
						'key'     => 'field_lh_lc_text',
						'label'   => 'Beschreibung',
						'name'    => 'text',
						'type'    => 'textarea',
						'rows'    => 2,
						'wrapper' => array( 'width' => '40' ),
					),
				),
			),
			array(
				'key'       => 'field_lh_leist_tab_systems',
				'label'     => '2. Systeme & Betriebszeiten',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_leist_systems_title',
				'label' => 'Systeme Überschrift (H2)',
				'name'  => 'leistungen_systems_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_leist_systems',
				'label'        => 'Systemkategorien (ohne Markennamen/Logos)',
				'name'         => 'leistungen_systems',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Kategorie hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_ls_icon',
						'label'   => 'Icon',
						'name'    => 'icon',
						'type'    => 'select',
						'choices' => $icon_choices,
						'wrapper' => array( 'width' => '25' ),
					),
					array(
						'key'     => 'field_lh_ls_title',
						'label'   => 'Titel',
						'name'    => 'title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '35' ),
					),
					array(
						'key'     => 'field_lh_ls_text',
						'label'   => 'Beschreibung',
						'name'    => 'text',
						'type'    => 'text',
						'wrapper' => array( 'width' => '40' ),
					),
				),
			),
			array(
				'key'   => 'field_lh_leist_systems_note',
				'label' => 'Hinweis unter den Systemkarten',
				'name'  => 'leistungen_systems_note',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_leist_hours_title',
				'label' => 'Betriebszeiten Überschrift (H2)',
				'name'  => 'leistungen_hours_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_leist_hours_text',
				'label' => 'Betriebszeiten Text',
				'name'  => 'leistungen_hours_text',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'       => 'field_lh_leist_tab_langs',
				'label'     => '3. Sprachen & Sicherheit',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_leist_langs_title',
				'label' => 'Sprachen Überschrift (H2)',
				'name'  => 'leistungen_languages_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_leist_langs',
				'label'        => 'Sprachen (Liste)',
				'name'         => 'leistungen_languages',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Sprache hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_ll_name',
						'label' => 'Sprache',
						'name'  => 'language_name',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_lh_ll_note',
						'label' => 'Hinweis',
						'name'  => 'language_note',
						'type'  => 'text',
					),
				),
			),
			array(
				'key'   => 'field_lh_leist_langtest_title',
				'label' => 'Sprachtest Überschrift (H2)',
				'name'  => 'leistungen_langtest_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_leist_langtest_text',
				'label' => 'Sprachtest Text',
				'name'  => 'leistungen_langtest_text',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_leist_sec_title',
				'label' => 'Sicherheit & Datenschutz Überschrift (H2)',
				'name'  => 'leistungen_security_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_leist_sec_text',
				'label' => 'Sicherheit & Datenschutz Text',
				'name'  => 'leistungen_security_text',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_lh_leist_avail_title',
				'label' => 'Verfügbarkeit & Startzeit Überschrift',
				'name'  => 'leistungen_availability_title',
				'type'  => 'text',
			),
			array(
				'key'     => 'field_lh_leist_avail_text',
				'label'   => 'Verfügbarkeit Text',
				'name'    => 'leistungen_availability_text',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_leist_start_text',
				'label'   => 'Startzeit Text',
				'name'    => 'leistungen_start_text',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_lh_leist_show_faq',
				'label'         => 'FAQ-Akkordeon anzeigen',
				'name'          => 'leistungen_show_faq',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 1,
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_lh_leist_show_cta',
				'label'         => 'Abschluss-CTA anzeigen',
				'name'          => 'leistungen_show_cta',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 1,
				'wrapper'       => array( 'width' => '50' ),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-templates/page-leistungen.php',
				),
			),
		),
	) );

	// 2. ÜBER UNS PAGE
	acf_add_local_field_group( array(
		'key'            => 'group_lh_page_about',
		'title'          => 'Über uns – Seiteninhalte (ohne Personennamen/Fotos)',
		'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ),
		'fields'         => array(
			array(
				'key'   => 'field_lh_about_intro',
				'label' => 'Einleitung',
				'name'  => 'about_intro',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'     => 'field_lh_about_location_label',
				'label'   => 'Standort Label',
				'name'    => 'about_location_label',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_about_location_value',
				'label'   => 'Standort Wert',
				'name'    => 'about_location_value',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'   => 'field_lh_about_promise_title',
				'label' => 'Unser Versprechen Überschrift (H2)',
				'name'  => 'about_promise_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_about_promises',
				'label'        => 'Versprechen (3 Punkte)',
				'name'         => 'about_promises',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Punkt hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_ap_icon',
						'label'   => 'Icon',
						'name'    => 'icon',
						'type'    => 'select',
						'choices' => $icon_choices,
						'wrapper' => array( 'width' => '25' ),
					),
					array(
						'key'     => 'field_lh_ap_title',
						'label'   => 'Überschrift',
						'name'    => 'title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '35' ),
					),
					array(
						'key'     => 'field_lh_ap_text',
						'label'   => 'Text',
						'name'    => 'text',
						'type'    => 'textarea',
						'rows'    => 2,
						'wrapper' => array( 'width' => '40' ),
					),
				),
			),
			array(
				'key'   => 'field_lh_about_how_title',
				'label' => 'Wie wir arbeiten Überschrift (H2)',
				'name'  => 'about_how_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_about_how_text',
				'label' => 'Wie wir arbeiten Text',
				'name'  => 'about_how_text',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_about_privacy_title',
				'label' => 'Datenschutz Überschrift (H2)',
				'name'  => 'about_privacy_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_about_privacy_text',
				'label' => 'Datenschutz Text',
				'name'  => 'about_privacy_text',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'           => 'field_lh_about_show_cta',
				'label'         => 'Abschluss-CTA anzeigen',
				'name'          => 'about_show_cta',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 1,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-templates/page-about.php',
				),
			),
		),
	) );

	// 3. ERSTGESPRÄCH BUCHEN / KONTAKT PAGE
	acf_add_local_field_group( array(
		'key'            => 'group_lh_page_booking',
		'title'          => 'Erstgespräch buchen – Formularfelder & Kontakt',
		'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ),
		'fields'         => array(
			array(
				'key'   => 'field_lh_book_intro',
				'label' => 'Einleitung',
				'name'  => 'booking_intro',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_book_form_title',
				'label' => 'Formular Überschrift',
				'name'  => 'booking_form_title',
				'type'  => 'text',
			),
			array(
				'key'     => 'field_lh_book_lbl_name',
				'label'   => 'Feld 1 Label (Name)',
				'name'    => 'book_label_name',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_company',
				'label'   => 'Feld 2 Label (Unternehmen)',
				'name'    => 'book_label_company',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_branch',
				'label'   => 'Feld 3 Label (Branche)',
				'name'    => 'book_label_branch',
				'type'    => 'text',
				'wrapper' => array( 'width' => '34' ),
			),
			array(
				'key'          => 'field_lh_book_branches',
				'label'        => 'Auswahloptionen Branche',
				'name'         => 'book_branches',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Branche hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_bb_label',
						'label' => 'Branche',
						'name'  => 'branch_label',
						'type'  => 'text',
					),
				),
			),
			array(
				'key'     => 'field_lh_book_lbl_tickets',
				'label'   => 'Feld 4 Label (Tickets pro Monat)',
				'name'    => 'book_label_tickets',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_languages',
				'label'   => 'Feld 5 Label (Gewünschte Sprachen)',
				'name'    => 'book_label_languages',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_channels',
				'label'   => 'Feld 6 Label (Kanäle)',
				'name'    => 'book_label_channels',
				'type'    => 'text',
				'wrapper' => array( 'width' => '34' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_helpdesk',
				'label'   => 'Feld 7 Label (Helpdesk-System)',
				'name'    => 'book_label_helpdesk',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_email',
				'label'   => 'Feld 8 Label (E-Mail *)',
				'name'    => 'book_label_email',
				'type'    => 'text',
				'wrapper' => array( 'width' => '33' ),
			),
			array(
				'key'     => 'field_lh_book_lbl_phone',
				'label'   => 'Feld 9 Label (Telefon)',
				'name'    => 'book_label_phone',
				'type'    => 'text',
				'wrapper' => array( 'width' => '34' ),
			),
			array(
				'key'     => 'field_lh_book_submit_text',
				'label'   => 'Absende-Button Text',
				'name'    => 'book_submit_text',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_book_direct_title',
				'label'   => 'Direkter Kontakt Überschrift',
				'name'    => 'book_direct_title',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_lh_book_show_calendly',
				'label'         => 'Zusätzlichen Calendly-Bereich anzeigen (falls URL in Theme-Einstellungen hinterlegt)',
				'name'          => 'book_show_calendly',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 1,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-templates/page-booking.php',
				),
			),
		),
	) );
} );
