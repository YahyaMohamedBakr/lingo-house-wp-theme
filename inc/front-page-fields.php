<?php
/**
 * ACF Pro Field Group for Front Page (Sections 1-9 — 100% DB-Driven)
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

	$tool_choices = array(
		'zendesk'    => 'Zendesk (Integriertes SVG)',
		'freshdesk'  => 'Freshdesk (Integriertes SVG)',
		'salesforce' => 'Salesforce Service Cloud (Integriertes SVG)',
		'jira'       => 'Jira (Integriertes SVG)',
		'genesys'    => 'Genesys Cloud (Integriertes SVG)',
		'aircall'    => 'Aircall (Integriertes SVG)',
		'custom'     => 'Eigenes Bild aus Mediathek',
	);

	acf_add_local_field_group( array(
		'key'            => 'group_lh_front_page',
		'title'          => 'Startseite – Inhalte aller 9 Sektionen (100 % steuerbar)',
		'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ),
		'fields'         => array(
			// =====================================================
			// SECTION 1: HERO & IMMEDIATE CONVERSION
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s1',
				'label'     => '1. Hero & Conversion',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_hero_badge',
				'label' => 'Pre-Headline Badge',
				'name'  => 'hero_badge',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_hero_title',
				'label' => 'Headline (H1)',
				'name'  => 'hero_title',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_hero_subtitle',
				'label' => 'Sub-Headline',
				'name'  => 'hero_subtitle',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_lh_hero_email_label',
				'label' => 'E-Mail Feld Label (Barrierefreiheit)',
				'name'  => 'hero_email_label',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_hero_email_placeholder',
				'label' => 'E-Mail Input Placeholder',
				'name'  => 'hero_email_placeholder',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_hero_cta_text',
				'label' => 'Button Text',
				'name'  => 'hero_cta_text',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_hero_micro_trust',
				'label'        => 'Micro-Trust Punkte',
				'name'         => 'hero_micro_trust',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Trust-Punkt hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_hero_micro_trust_text',
						'label' => 'Text',
						'name'  => 'item_text',
						'type'  => 'text',
					),
				),
			),

			// =====================================================
			// SECTION 2: TRUST BAR (DIE 4 KERNFAKTEN)
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s2',
				'label'     => '2. Trust Bar',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'          => 'field_lh_trust_bar_items',
				'label'        => 'Kernfakten (4 Boxen)',
				'name'         => 'trust_bar_items',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Fakt hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_trust_icon',
						'label'   => 'Icon',
						'name'    => 'icon',
						'type'    => 'select',
						'choices' => $icon_choices,
						'wrapper' => array( 'width' => '25' ),
					),
					array(
						'key'     => 'field_lh_trust_title',
						'label'   => 'Titel',
						'name'    => 'title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '35' ),
					),
					array(
						'key'     => 'field_lh_trust_text',
						'label'   => 'Text',
						'name'    => 'text',
						'type'    => 'text',
						'wrapper' => array( 'width' => '40' ),
					),
				),
			),

			// =====================================================
			// SECTION 3: PROBLEM VS. LÖSUNG
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s3',
				'label'     => '3. Problem vs. Lösung',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_comp_title',
				'label' => 'Headline (H2)',
				'name'  => 'comp_title',
				'type'  => 'text',
			),
			array(
				'key'     => 'field_lh_comp_col_left',
				'label'   => 'Spaltenüberschrift Links (Status Quo)',
				'name'    => 'comp_col_left',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_comp_col_right',
				'label'   => 'Spaltenüberschrift Rechts (Lingo House)',
				'name'    => 'comp_col_right',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'          => 'field_lh_comp_rows',
				'label'        => 'Vergleichszeilen',
				'name'         => 'comp_rows',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Vergleichszeile hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_comp_challenge',
						'label' => 'Herausforderung (unterstützt <strong>)',
						'name'  => 'challenge_text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'   => 'field_lh_comp_solution',
						'label' => 'Lösung (unterstützt <strong>)',
						'name'  => 'solution_text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),

			// =====================================================
			// SECTION 4: INTERAKTIVER EINSPARUNGS-RECHNER
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s4',
				'label'     => '4. ROI-Rechner',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_roi_title',
				'label' => 'Headline (H2)',
				'name'  => 'roi_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_roi_slider_label',
				'label' => 'Slider 1 Label (Teamgröße)',
				'name'  => 'roi_slider_label',
				'type'  => 'text',
			),
			array(
				'key'     => 'field_lh_roi_min_fte',
				'label'   => 'Minimum FTEs',
				'name'    => 'roi_min_fte',
				'type'    => 'number',
				'wrapper' => array( 'width' => '20' ),
			),
			array(
				'key'     => 'field_lh_roi_max_fte',
				'label'   => 'Maximum FTEs',
				'name'    => 'roi_max_fte',
				'type'    => 'number',
				'wrapper' => array( 'width' => '20' ),
			),
			array(
				'key'     => 'field_lh_roi_default_fte',
				'label'   => 'Standard FTEs',
				'name'    => 'roi_default_fte',
				'type'    => 'number',
				'wrapper' => array( 'width' => '20' ),
			),
			array(
				'key'     => 'field_lh_roi_unit_singular',
				'label'   => 'Einheit Singular',
				'name'    => 'roi_unit_singular',
				'type'    => 'text',
				'wrapper' => array( 'width' => '20' ),
			),
			array(
				'key'     => 'field_lh_roi_unit_plural',
				'label'   => 'Einheit Plural',
				'name'    => 'roi_unit_plural',
				'type'    => 'text',
				'wrapper' => array( 'width' => '20' ),
			),
			array(
				'key'   => 'field_lh_roi_mode_label',
				'label' => 'Auswahl 2 Label (Betriebszeit)',
				'name'  => 'roi_mode_label',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_roi_modes',
				'label'        => 'Betriebszeit-Optionen',
				'name'         => 'roi_modes',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Option hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_roi_mode_text',
						'label' => 'Optionstext',
						'name'  => 'mode_label',
						'type'  => 'text',
					),
				),
			),
			array(
				'key'     => 'field_lh_roi_result_label',
				'label'   => 'Ergebnis-Label',
				'name'    => 'roi_result_label',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_lh_roi_result_value',
				'label'   => 'Große Kennzahl',
				'name'    => 'roi_result_value',
				'type'    => 'text',
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'   => 'field_lh_roi_result_subtext',
				'label' => 'Ergebnis Subtext',
				'name'  => 'roi_result_subtext',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_roi_cta_text',
				'label' => 'Ergebnis CTA Button-Text',
				'name'  => 'roi_cta_text',
				'type'  => 'text',
			),

			// =====================================================
			// SECTION 5: EINSATZBEREICHE (USE CASES)
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s5',
				'label'     => '5. Einsatzbereiche',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_usecases_title',
				'label' => 'Headline (H2)',
				'name'  => 'usecases_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_usecases_items',
				'label'        => 'Einsatzbereiche (Karten)',
				'name'         => 'usecases_items',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Karte hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_usecase_icon',
						'label'   => 'Icon',
						'name'    => 'icon',
						'type'    => 'select',
						'choices' => $icon_choices,
						'wrapper' => array( 'width' => '30' ),
					),
					array(
						'key'     => 'field_lh_usecase_title',
						'label'   => 'Kartentitel',
						'name'    => 'card_title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '70' ),
					),
					array(
						'key'          => 'field_lh_usecase_bullets',
						'label'        => 'Stichpunkte',
						'name'         => 'bullets',
						'type'         => 'repeater',
						'layout'       => 'table',
						'button_label' => 'Punkt hinzufügen',
						'sub_fields'   => array(
							array(
								'key'   => 'field_lh_usecase_bullet_text',
								'label' => 'Text',
								'name'  => 'bullet_text',
								'type'  => 'text',
							),
						),
					),
				),
			),

			// =====================================================
			// SECTION 6: COMPLIANCE & INFRASTRUKTUR
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s6',
				'label'     => '6. Compliance & IT',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_compliance_title',
				'label' => 'Headline (H2)',
				'name'  => 'compliance_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_compliance_items',
				'label'        => 'Sicherheits-Säulen (3 Spalten)',
				'name'         => 'compliance_items',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Spalte hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_comp_item_icon',
						'label'   => 'Icon',
						'name'    => 'icon',
						'type'    => 'select',
						'choices' => $icon_choices,
						'wrapper' => array( 'width' => '30' ),
					),
					array(
						'key'     => 'field_lh_comp_item_title',
						'label'   => 'Titel',
						'name'    => 'col_title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '70' ),
					),
					array(
						'key'   => 'field_lh_comp_item_text',
						'label' => 'Text',
						'name'  => 'col_text',
						'type'  => 'textarea',
						'rows'  => 3,
					),
				),
			),

			// =====================================================
			// SECTION 7: TOOL-READINESS (TECH-STACK)
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s7',
				'label'     => '7. Tech-Stack',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_tools_title',
				'label' => 'Headline',
				'name'  => 'tools_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_tools_items',
				'label'        => 'Unterstützte Systeme / Logos',
				'name'         => 'tools_items',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'System hinzufügen',
				'sub_fields'   => array(
					array(
						'key'   => 'field_lh_tool_name',
						'label' => 'Name',
						'name'  => 'tool_name',
						'type'  => 'text',
					),
					array(
						'key'     => 'field_lh_tool_svg_slug',
						'label'   => 'Logo-Quelle',
						'name'    => 'tool_svg_slug',
						'type'    => 'select',
						'choices' => $tool_choices,
					),
					array(
						'key'               => 'field_lh_tool_logo_image',
						'label'             => 'Eigenes Logo-Bild (bei "Eigenes Bild")',
						'name'              => 'tool_logo_image',
						'type'              => 'image',
						'return_format'     => 'id',
						'preview_size'      => 'thumbnail',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_lh_tool_svg_slug',
									'operator' => '==',
									'value'    => 'custom',
								),
							),
						),
					),
				),
			),

			// =====================================================
			// SECTION 8: ONBOARDING-PROZESS
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s8',
				'label'     => '8. Onboarding',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_onboarding_title',
				'label' => 'Headline (H2)',
				'name'  => 'onboarding_title',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_lh_onboarding_steps',
				'label'        => 'Onboarding-Schritte',
				'name'         => 'onboarding_steps',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Schritt hinzufügen',
				'sub_fields'   => array(
					array(
						'key'     => 'field_lh_step_number',
						'label'   => 'Schritt-Nummer',
						'name'    => 'step_number',
						'type'    => 'text',
						'wrapper' => array( 'width' => '20' ),
					),
					array(
						'key'     => 'field_lh_step_title',
						'label'   => 'Titel',
						'name'    => 'step_title',
						'type'    => 'text',
						'wrapper' => array( 'width' => '80' ),
					),
					array(
						'key'   => 'field_lh_step_text',
						'label' => 'Beschreibung',
						'name'  => 'step_text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),

			// =====================================================
			// SECTION 9: FINAL CTA & TERMINBUCHUNG
			// =====================================================
			array(
				'key'       => 'field_lh_tab_s9',
				'label'     => '9. CTA & Terminbuchung',
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'   => 'field_lh_cta_title',
				'label' => 'Headline (H2)',
				'name'  => 'cta_title',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_lh_cta_subtext',
				'label' => 'Subtext',
				'name'  => 'cta_subtext',
				'type'  => 'textarea',
				'rows'  => 2,
			),
			array(
				'key'   => 'field_lh_form_alt_heading',
				'label' => 'Formular-Alternative Titel',
				'name'  => 'form_alt_heading',
				'type'  => 'text',
			),
			array(
				'key'     => 'field_lh_form_label_name',
				'label'   => 'Feld-Label: Name',
				'name'    => 'form_label_name',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
			array(
				'key'     => 'field_lh_form_label_company',
				'label'   => 'Feld-Label: Unternehmen',
				'name'    => 'form_label_company',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
			array(
				'key'     => 'field_lh_form_label_contact',
				'label'   => 'Feld-Label: Telefon / E-Mail',
				'name'    => 'form_label_contact',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
			array(
				'key'     => 'field_lh_form_btn_text',
				'label'   => 'Button Text',
				'name'    => 'form_btn_text',
				'type'    => 'text',
				'wrapper' => array( 'width' => '25' ),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'page_type',
					'operator' => '==',
					'value'    => 'front_page',
				),
			),
		),
	) );
} );
