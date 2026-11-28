<?php
/**
 * Lingo House Automated Database Seeder & Sync Engine (v3 - Client DOCX Spec)
 *
 * Populates all pages (Startseite, Leistungen, Über uns, Erstgespräch buchen,
 * Impressum, Datenschutzerklärung, Cookie-Richtlinie), navigation menus,
 * Theme Options, flexible calculator defaults, and subpage fields.
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LingoHouse_Seeder {

	/**
	 * Safe non-destructive sync (fills missing fields/pages/menus only).
	 *
	 * @return array
	 */
	public static function safe_sync() {
		return self::run( array( 'force_overwrite' => false ) );
	}

	/**
	 * Execute database seeding.
	 *
	 * @param array $options ['force_overwrite' => bool].
	 * @return array
	 */
	public static function run( $options = array() ) {
		$force = ! empty( $options['force_overwrite'] );

		// 1. Ensure Pages exist with assigned templates
		$front_id   = self::ensure_page( 'startseite', 'Startseite', '' );
		$leist_id   = self::ensure_page( 'leistungen', 'Leistungen', 'page-templates/page-leistungen.php' );
		$about_id   = self::ensure_page( 'ueber-uns', 'Über uns', 'page-templates/page-about.php' );
		$booking_id = self::ensure_page( 'erstgespraech-buchen', 'Erstgespräch buchen', 'page-templates/page-booking.php' );
		$legal_ids  = self::ensure_legal_pages( $force );

		// 2. Seed Global Theme Options (including shared FAQ & Bottom Navy CTA)
		self::seed_theme_options( $booking_id, $force );

		// 3. Seed Startseite Fields
		self::seed_front_page_fields( $front_id, $leist_id, $booking_id, $force );

		// 4. Seed Subpage Fields (Leistungen, Über uns, Erstgespräch buchen)
		self::seed_leistungen_fields( $leist_id, $force );
		self::seed_about_fields( $about_id, $force );
		self::seed_booking_fields( $booking_id, $force );

		// 5. Seed Navigation Menus (Max 5 header items + Footer links)
		self::seed_menus(
			array(
				'startseite'           => $front_id,
				'leistungen'           => $leist_id,
				'ueber-uns'            => $about_id,
				'erstgespraech-buchen' => $booking_id,
			),
			$legal_ids,
			$force
		);

		// 6. Core WordPress settings (no prohibited words)
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
		update_option( 'blogname', 'Lingo House' );
		update_option( 'blogdescription', 'Deutschsprachiger Kundenservice' );
		update_option( 'lingohouse_seeded_v3', '1' );
		if ( function_exists( 'acf_is_pro' ) && acf_is_pro() ) {
			update_option( 'lingohouse_seeded_pro_v3', '1' );
		}

		flush_rewrite_rules();

		return array(
			'success' => true,
			'message' => $force
				? 'Alle Seiten, Menüs, Rechner-Variablen und Inhalte wurden gemäß aktueller Spezifikation vollständig aktualisiert.'
				: 'Datenbank-Synchronisation erfolgreich abgeschlossen.',
		);
	}

	/**
	 * Ensure a standard/template page exists and return its ID.
	 *
	 * @param string $slug     Page slug.
	 * @param string $title    Page title.
	 * @param string $template Page template path.
	 * @return int
	 */
	private static function ensure_page( $slug, $title, $template = '' ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_id = (int) $existing->ID;
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post( array(
					'ID'          => $page_id,
					'post_status' => 'publish',
				) );
			}
		} else {
			$page_id = (int) wp_insert_post( array(
				'post_type'   => 'page',
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_status' => 'publish',
			) );
		}

		if ( $page_id && $template ) {
			update_post_meta( $page_id, '_wp_page_template', $template );
		}

		return $page_id;
	}

	/**
	 * Create mandatory DACH legal pages with explicit placeholder markers for German legal review.
	 *
	 * @param bool $force Overwrite existing page content if true.
	 * @return array<string,int>
	 */
	private static function ensure_legal_pages( $force = false ) {
		$pages = array(
			'impressum' => array(
				'title'   => 'Impressum',
				'badge'   => 'Rechtliche Angaben',
				'content' => <<<HTML
<p><em>Hinweis: Diese Seite enthält vorläufige Platzhalterangaben und wird vor der offiziellen Veröffentlichung durch einen deutschen Rechtsanwalt geprüft.</em></p>

<h2>Angaben gemäß § 5 DDG (Platzhalter)</h2>
<p><strong>[PLATZHALTER: Firmenname]</strong><br>
Rechtsform: [PLATZHALTER: z. B. GmbH]<br>
[PLATZHALTER: Straße Hausnummer, PLZ Ort]<br>
Betriebsstandort: Kairo, Ägypten</p>

<h3>Vertreten durch</h3>
<p>Geschäftsführung laut Handelsregister: [PLATZHALTER: Name des Geschäftsführers]</p>

<h3>Kontakt</h3>
<p>Telefon: [PLATZHALTER: +49 (0) 30 0000 0000]<br>
E-Mail: <a href="mailto:kontakt@lingo-house.example">kontakt@lingo-house.example</a></p>

<h3>Registereintrag &amp; Umsatzsteuer-ID</h3>
<p>Registergericht: [PLATZHALTER: Amtsgericht]<br>
Registernummer: [PLATZHALTER: HRB 000000]<br>
Umsatzsteuer-Identifikationsnummer: [PLATZHALTER: DE000000000]</p>
HTML,
			),
			'datenschutzerklaerung' => array(
				'title'   => 'Datenschutzerklärung',
				'badge'   => 'Datenschutz gemäß DSGVO',
				'content' => <<<HTML
<p><em>Hinweis: Diese Datenschutzerklärung enthält vorläufige Platzhalterangaben und wird vor der offiziellen Veröffentlichung durch einen deutschen Rechtsanwalt geprüft.</em></p>

<h2>1. Verantwortliche Stelle</h2>
<p>[PLATZHALTER: Firmenname und Rechtsform]<br>
[PLATZHALTER: Anschrift]<br>
E-Mail: <a href="mailto:kontakt@lingo-house.example">kontakt@lingo-house.example</a></p>

<h2>2. Rechtsgrundlagen der Verarbeitung</h2>
<p>Wir verarbeiten personenbezogene Daten ausschließlich im Einklang mit der Datenschutz-Grundverordnung (DSGVO). Anfragen über unser Buchungsformular werden zur Durchführung vorvertraglicher Maßnahmen und zur Erstellung eines individuellen Angebots verarbeitet (Art. 6 Abs. 1 lit. b DSGVO).</p>

<h2>3. Hosting &amp; lokale Bereitstellung</h2>
<p>Hosting-Anbieter: [PLATZHALTER: Name und Standort des Hosting-Anbieters]. Alle Schriftarten, Grafiken und Skripte werden lokal ausgeliefert; es werden keine externen Schrift-CDNs eingebunden.</p>

<h2>4. Auftragsverarbeitungsvertrag (AVV)</h2>
<p>Vor Beginn jeder Zusammenarbeit wird ein Auftragsverarbeitungsvertrag (AVV) gemäß Art. 28 DSGVO abgeschlossen.</p>

<h2>5. Rechte der betroffenen Personen</h2>
<p>Sie haben das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit sowie Widerspruch gegen die Verarbeitung Ihrer personenbezogenen Daten (Art. 15–21 DSGVO).</p>
HTML,
			),
			'cookie-richtlinie' => array(
				'title'   => 'Cookie-Richtlinie',
				'badge'   => 'Cookies & Datenschutz',
				'content' => <<<HTML
<p><em>Hinweis: Diese Cookie-Richtlinie wird vor der offiziellen Veröffentlichung durch einen deutschen Rechtsanwalt geprüft.</em></p>

<h2>1. Grundsatz der Datensparsamkeit</h2>
<p>Diese Website setzt standardmäßig keine Marketing- oder Tracking-Cookies ein.</p>

<h2>2. Technisch notwendige Funktionen</h2>
<p>Für die sichere Übermittlung des Anfrageformulars („Erstgespräch buchen“) werden technisch notwendige Sicherheits-Tokens verwendet. Sofern Sie Werte aus dem beispielhaften Angebotsrechner in das Anfrageformular übernehmen, werden diese ausschließlich temporär in der Browsersitzung vorgehalten.</p>

<h2>3. Externe Terminbuchung (erst nach aktivem Klick)</h2>
<p>Sofern ein externer Terminkalender eingebunden wird, erfolgt die Verbindung zu diesem Dienst erst nach Ihrer ausdrücklichen Bestätigung per Klick.</p>
HTML,
			),
		);

		$ids = array();
		foreach ( $pages as $slug => $data ) {
			$existing = get_page_by_path( $slug );
			if ( $existing ) {
				$page_id = (int) $existing->ID;
				if ( $force ) {
					wp_update_post( array(
						'ID'           => $page_id,
						'post_title'   => $data['title'],
						'post_content' => $data['content'],
						'post_status'  => 'publish',
					) );
				}
			} else {
				$page_id = (int) wp_insert_post( array(
					'post_type'    => 'page',
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
					'post_status'  => 'publish',
				) );
			}

			if ( $page_id ) {
				update_post_meta( $page_id, '_wp_page_template', 'page-templates/page-legal.php' );
				self::set_field_if_needed( 'field_lh_legal_page_badge', $data['badge'], $page_id, $force );
				self::set_field_if_needed( 'field_lh_legal_last_updated', 'Vorläufiger Platzhalter – juristische Prüfung vor Veröffentlichung', $page_id, $force );
				$ids[ $slug ] = $page_id;
			}
		}

		return $ids;
	}

	/**
	 * Seed Global Theme Options (including Shared FAQ & Bottom Navy CTA).
	 *
	 * @param int  $booking_id Booking page ID.
	 * @param bool $force      Overwrite existing values.
	 */
	private static function seed_theme_options( $booking_id, $force = false ) {
		$booking_url = $booking_id ? get_permalink( $booking_id ) : home_url( '/erstgespraech-buchen/' );

		$scalars = array(
			'field_lh_header_cta_text'          => 'Erstgespräch buchen',
			'field_lh_header_cta_url'           => $booking_url,
			'field_lh_header_mobile_menu_label' => 'Menü',
			'field_lh_footer_company_tagline'   => 'Lingo House – Deutschsprachiger Kundenservice',
			'field_lh_footer_copyright'         => '© 2026 Lingo House. Alle Rechte vorbehalten.',

			'field_lh_contact_email'            => 'kontakt@lingo-house.example',
			'field_lh_contact_phone'            => '+49 (0) 30 0000 0000',
			'field_lh_whatsapp_number'          => '+49 151 00000000',
			'field_lh_whatsapp_label'           => 'WhatsApp Business',
			'field_lh_whatsapp_note'            => 'Ausschließlich für eingehende Anfragen',
			'field_lh_booking_gate_title'       => 'Online-Terminkalender (DSGVO-geschützt)',
			'field_lh_booking_gate_text'        => 'Zum Schutz Ihrer Daten wird der externe Terminkalender erst nach Ihrem aktiven Klick geladen.',
			'field_lh_booking_gate_btn_label'   => 'Terminkalender laden',
			'field_lh_lead_recipient_email'     => 'kontakt@lingo-house.example',
			'field_lh_privacy_notice_form_text' => 'Ich stimme der Verarbeitung meiner Daten zum Zweck der Terminvereinbarung und Angebotserstellung gemäß Datenschutzerklärung zu.',
			'field_lh_msg_booking_success'      => 'Vielen Dank! Ihre Anfrage für das Erstgespräch wurde erfolgreich übermittelt. Wir melden uns kurzfristig bei Ihnen.',
			'field_lh_msg_sending'              => 'Anfrage wird übermittelt …',
			'field_lh_msg_error_email'          => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
			'field_lh_msg_error_fields'         => 'Bitte füllen Sie die Pflichtfelder aus und bestätigen Sie die Datenschutzerklärung.',
			'field_lh_msg_error_network'        => 'Verbindungsfehler. Bitte versuchen Sie es erneut.',

			// Shared FAQ & Bottom CTA
			'field_lh_faq_section_title'        => 'Häufige Fragen für Entscheider',
			'field_lh_bottom_cta_title'         => 'Testen Sie uns, bevor Sie sich binden',
			'field_lh_bottom_cta_text'          => 'Buchen Sie ein unverbindliches Erstgespräch – im Anschluss erhalten Sie ein individuelles Angebot.',
			'field_lh_bottom_cta_btn_text'      => 'Erstgespräch buchen',
			'field_lh_bottom_cta_btn_url'       => $booking_url,

			// Legal Placeholders
			'field_lh_legal_company_name'       => '[PLATZHALTER: Firmenname]',
			'field_lh_legal_form'               => '[PLATZHALTER: Rechtsform]',
			'field_lh_legal_representative'     => '[PLATZHALTER: Geschäftsführer laut Handelsregister]',
			'field_lh_legal_address'            => '[PLATZHALTER: Straße, PLZ, Ort]',
			'field_lh_legal_register_court'     => '[PLATZHALTER: Registergericht]',
			'field_lh_legal_register_number'    => '[PLATZHALTER: Registernummer]',
			'field_lh_legal_ust_id'             => '[PLATZHALTER: USt-IdNr.]',
			'field_lh_legal_operational_loc'    => 'Betriebsstandort Kairo, Ägypten',
			'field_lh_legal_hosting_provider'   => '[PLATZHALTER: Hosting-Anbieter]',
			'field_lh_legal_lawyer_notice'      => 'Die rechtlichen Seiten werden vor der offiziellen Veröffentlichung durch einen deutschen Rechtsanwalt geprüft.',

			'field_lh_seo_meta_description'     => 'Deutschsprachiger Kundenservice für Ihre Rand- und Spitzenzeiten. Lingo House unterstützt Unternehmen in der DACH-Region per Telefon, E-Mail und Chat.',
		);

		foreach ( $scalars as $key => $val ) {
			self::set_field_if_needed( $key, $val, LINGOHOUSE_OPTIONS_ID, $force );
		}

		// Shared 5 FAQs from Section D
		$faqs = array(
			array(
				'field_lh_faq_question' => '1. Wie wird die Sprachqualität sichergestellt?',
				'field_lh_faq_answer'   => 'Jedes Teammitglied wird vor der Besetzung sprachlich getestet; das genaue Niveau nennen wir im Erstgespräch.',
			),
			array(
				'field_lh_faq_question' => '2. Wo werden Daten gespeichert, und wer hat Zugriff?',
				'field_lh_faq_answer'   => 'Der Zugriff erfolgt ausschließlich über die von Ihnen freigegebenen Systeme; der genaue Speicherort wird vor dem Start festgelegt.',
			),
			array(
				'field_lh_faq_question' => '3. Gibt es einen Auftragsverarbeitungsvertrag (AVV)?',
				'field_lh_faq_answer'   => 'Ja, der Auftragsverarbeitungsvertrag (AVV) wird vor Arbeitsbeginn unterzeichnet.',
			),
			array(
				'field_lh_faq_question' => '4. Wie läuft die Ticketübergabe ab?',
				'field_lh_faq_answer'   => 'Nach Vereinbarung direkt in Ihrem eigenen Helpdesk-System.',
			),
			array(
				'field_lh_faq_question' => '5. Was passiert nach Ablauf des Pilotprojekts?',
				'field_lh_faq_answer'   => 'Die Entscheidung liegt vollständig bei Ihnen – es besteht keine Verpflichtung zur Verlängerung.',
			),
		);
		self::set_field_if_needed( 'field_lh_faq_items', $faqs, LINGOHOUSE_OPTIONS_ID, $force );
	}

	/**
	 * Seed Startseite fields strictly from client specification.
	 *
	 * @param int  $front_id   Startseite ID.
	 * @param int  $leist_id   Leistungen ID.
	 * @param int  $booking_id Booking ID.
	 * @param bool $force      Overwrite existing values.
	 */
	private static function seed_front_page_fields( $front_id, $leist_id, $booking_id, $force = false ) {
		if ( ! $front_id ) {
			return;
		}

		$leist_url   = $leist_id ? get_permalink( $leist_id ) : home_url( '/leistungen/' );
		$booking_url = $booking_id ? get_permalink( $booking_id ) : home_url( '/erstgespraech-buchen/' );

		$scalars = array(
			// 1. Hero
			'field_lh_hero_title'               => 'Deutschsprachiger Kundenservice für Ihre Rand- und Spitzenzeiten',
			'field_lh_hero_subtitle'            => 'Lingo House unterstützt Unternehmen in der DACH-Region per Telefon, E-Mail und Chat. Wir starten mit einem Erstgespräch und einem detaillierten Angebot auf Basis Ihrer Zahlen.',
			'field_lh_hero_primary_btn_text'    => 'Erstgespräch buchen (15 Min., kostenlos)',
			'field_lh_hero_primary_btn_url'     => $booking_url,
			'field_lh_hero_secondary_link_text' => 'Leistungen ansehen',
			'field_lh_hero_secondary_link_url'  => $leist_url,
			'field_lh_hero_dsgvo_note'          => 'Datenverarbeitung gemäß DSGVO, mit Auftragsverarbeitungsvertrag (AVV).',

			// 2. Pilot
			'field_lh_pilot_title'              => 'Testen Sie uns, bevor Sie sich binden',

			// 3. Workflow
			'field_lh_workflow_title'           => 'So arbeiten wir zusammen',

			// 4. Home Services Preview
			'field_lh_home_services_title'      => 'Unsere Leistungen',
			'field_lh_home_services_link_text'  => 'Alle Leistungen und Sprachen',
			'field_lh_home_services_link_url'   => $leist_url,

			// 5. Industries / Zielgruppe
			'field_lh_industries_title'         => 'Für Ihre Zielgruppe',

			// 6. Calculation & Flexible Example Calculator
			'field_lh_calc_section_title'       => 'So kalkulieren wir Ihr Angebot',
			'field_lh_calc_note'                => 'Die Berechnung erfolgt im Erstgespräch. Es gibt keine standardisierten Einheitspakete.',
			'field_lh_calc_enable_interactive'  => 1,
			'field_lh_calc_example_badge'       => 'Beispiel',
			'field_lh_calc_formula_heading'     => 'Transparente Berechnungsformel (Beispiel)',
			'field_lh_calc_formula_display'     => 'Formel: (Tickets × Ø Min. ÷ 60) × Betriebszeit-Faktor × Kanal-Faktor × Beispielsatz',
			'field_lh_calc_tickets_label'       => 'Monatliches Ticketvolumen (Beispiel)',
			'field_lh_calc_tickets_min'         => 100,
			'field_lh_calc_tickets_max'         => 5000,
			'field_lh_calc_tickets_step'        => 50,
			'field_lh_calc_tickets_default'     => 500,
			'field_lh_calc_tickets_unit'        => 'Tickets',
			'field_lh_calc_minutes_per_ticket'  => 8,
			'field_lh_calc_hours_per_fte'       => 160,
			'field_lh_calc_hourly_rate_eur'     => 22,
			'field_lh_calc_currency_symbol'     => '€',
			'field_lh_calc_hours_unit'          => 'Std.',
			'field_lh_calc_fte_unit'            => 'FTE',
			'field_lh_calc_modes_label'         => 'Betriebszeiten',
			'field_lh_calc_channels_label'      => 'Sprachen und Kanäle',
			'field_lh_calc_result_hours_label'  => 'Monatlicher Zeitaufwand (Beispiel)',
			'field_lh_calc_result_fte_label'    => 'Orientierung Teamgröße (Beispiel)',
			'field_lh_calc_result_cost_label'   => 'Beispiel-Richtwert (fiktive Zahlen)',
			'field_lh_calc_disclaimer'          => 'Hinweis: Dies ist ein unverbindliches Beispiel mit fiktiven Annahmen. Ihr konkretes Angebot erstellen wir im Erstgespräch.',
			'field_lh_calc_cta_text'            => 'Zahlen im Erstgespräch prüfen',
			'field_lh_calc_cta_url'             => $booking_url,

			// 7. Why Lingo House
			'field_lh_why_title'                => 'Warum Lingo House',

			// 8. FAQ & Bottom CTA
			'field_lh_home_show_faq'            => 1,
			'field_lh_home_show_bottom_cta'     => 1,
		);

		foreach ( $scalars as $key => $val ) {
			self::set_field_if_needed( $key, $val, $front_id, $force );
		}

		$repeaters = array(
			'field_lh_pilot_cards' => array(
				array(
					'field_lh_pilot_icon'       => 'target',
					'field_lh_pilot_card_title' => 'Pilotprojekt',
					'field_lh_pilot_card_text'  => 'Festes Team, festes Ziel und definierte Laufzeit (Dauer und Mitarbeiteranzahl werden im Erstgespräch festgelegt).',
				),
				array(
					'field_lh_pilot_icon'       => 'file-check',
					'field_lh_pilot_card_title' => 'Ausstiegsklausel',
					'field_lh_pilot_card_text'  => 'Nach Ende des Tests entscheiden Sie frei – ohne Verpflichtung zur Verlängerung.',
				),
				array(
					'field_lh_pilot_icon'       => 'bar-chart',
					'field_lh_pilot_card_title' => 'Berichte',
					'field_lh_pilot_card_text'  => 'Sie erhalten wöchentlich transparente Einblicke in alle Ergebnisse.',
				),
			),
			'field_lh_workflow_circles' => array(
				array( 'field_lh_wf_circle_icon' => 'calendar', 'field_lh_wf_circle_word' => 'Erstgespräch' ),
				array( 'field_lh_wf_circle_icon' => 'calculator', 'field_lh_wf_circle_word' => 'Angebot' ),
				array( 'field_lh_wf_circle_icon' => 'rocket', 'field_lh_wf_circle_word' => 'Start' ),
			),
			'field_lh_workflow_steps' => array(
				array(
					'field_lh_wf_step_num'   => '1',
					'field_lh_wf_step_title' => '1. Erstgespräch',
					'field_lh_wf_step_text'  => 'Ticketvolumen, Betriebszeiten, Sprachen und Kanäle.',
				),
				array(
					'field_lh_wf_step_num'   => '2',
					'field_lh_wf_step_title' => '2. Individuelles Angebot',
					'field_lh_wf_step_text'  => 'Auf Basis Ihrer Zahlen und Ihres Umfangs.',
				),
				array(
					'field_lh_wf_step_num'   => '3',
					'field_lh_wf_step_title' => '3. Einrichtung & Start',
					'field_lh_wf_step_text'  => 'Sichere Arbeitsumgebung und Schulung des Teams auf Ihre Produkte und Ihren Kommunikationsstil.',
				),
			),
			'field_lh_home_services_cards' => array(
				array(
					'field_lh_hs_icon'  => 'phone',
					'field_lh_hs_title' => 'Telefon-Support',
					'field_lh_hs_text'  => 'Persönliche Betreuung Ihrer Kunden am Telefon.',
				),
				array(
					'field_lh_hs_icon'  => 'mail',
					'field_lh_hs_title' => 'E-Mail & Ticket-Support',
					'field_lh_hs_text'  => 'Strukturierte Bearbeitung direkt in Ihrem System.',
				),
				array(
					'field_lh_hs_icon'  => 'chat',
					'field_lh_hs_title' => 'Live-Chat',
					'field_lh_hs_text'  => 'Direkte Hilfe für Besucher Ihrer Website.',
				),
				array(
					'field_lh_hs_icon'  => 'package',
					'field_lh_hs_title' => 'Bestell- & Retourenmanagement',
					'field_lh_hs_text'  => 'Abwicklung von Bestellungen, Änderungen und Retouren.',
				),
			),
			'field_lh_industries_cards' => array(
				array(
					'field_lh_ind_icon'    => 'shopping',
					'field_lh_ind_title'   => 'E-Commerce',
					'field_lh_ind_example' => 'Beispiel: Anfragen zu Lieferstatus und Retouren.',
				),
				array(
					'field_lh_ind_icon'    => 'plane',
					'field_lh_ind_title'   => 'Tourismus & Reisen',
					'field_lh_ind_example' => 'Beispiel: Umbuchungen und Reiseanfragen.',
				),
				array(
					'field_lh_ind_icon'    => 'briefcase',
					'field_lh_ind_title'   => 'Telekommunikation & B2B',
					'field_lh_ind_example' => 'Beispiel: Betreuung von Geschäftskunden.',
				),
			),
			'field_lh_calc_factors' => array(
				array(
					'field_lh_cf_icon'  => 'sliders',
					'field_lh_cf_title' => 'Monatliches Ticketvolumen',
					'field_lh_cf_text'  => 'Kalkulation entsprechend Ihrem tatsächlichen Anfrageaufkommen.',
				),
				array(
					'field_lh_cf_icon'  => 'clock',
					'field_lh_cf_title' => 'Betriebszeiten',
					'field_lh_cf_text'  => 'Abdeckung nach Ihrem Bedarf, inklusive Randzeiten und Wochenenden.',
				),
				array(
					'field_lh_cf_icon'  => 'language',
					'field_lh_cf_title' => 'Sprachen und Kanäle',
					'field_lh_cf_text'  => 'Abgestimmt auf Ihre gewünschten Kanäle und geprüften Sprachprofile.',
				),
			),
			'field_lh_calc_modes' => array(
				array( 'field_lh_cm_label' => 'Regelzeiten nach Bedarf', 'field_lh_cm_factor' => 1.00 ),
				array( 'field_lh_cm_label' => 'Inklusive Randzeiten', 'field_lh_cm_factor' => 1.15 ),
				array( 'field_lh_cm_label' => 'Inklusive Wochenenden', 'field_lh_cm_factor' => 1.25 ),
			),
			'field_lh_calc_channels' => array(
				array( 'field_lh_cc_label' => 'E-Mail & Ticket-Support', 'field_lh_cc_factor' => 1.00 ),
				array( 'field_lh_cc_label' => 'Telefon, E-Mail & Chat', 'field_lh_cc_factor' => 1.20 ),
			),
			'field_lh_why_cards' => array(
				array(
					'field_lh_why_icon'       => 'language',
					'field_lh_why_card_title' => 'Auswahl mit Prüfung',
					'field_lh_why_card_text'  => 'Sprachtest vor jeder Besetzung, strukturierte Auswahlverfahren und mündliche Prüfungen vor Arbeitsbeginn. Das genaue Niveau nennen wir im Erstgespräch.',
				),
				array(
					'field_lh_why_icon'       => 'bar-chart',
					'field_lh_why_card_title' => 'Laufende Qualitätskontrolle',
					'field_lh_why_card_text'  => 'Regelmäßige Bewertung von Anrufen und Tickets sowie individuell zugeschnittene Berichte für Sie.',
				),
				array(
					'field_lh_why_icon'       => 'shield',
					'field_lh_why_card_title' => 'Datenschutz nach DSGVO',
					'field_lh_why_card_text'  => 'Unterzeichnung eines Auftragsverarbeitungsvertrags (AVV) vor dem Start. Sichere Arbeitsumgebung, individuell eingerichtet.',
				),
			),
		);

		foreach ( $repeaters as $key => $rows ) {
			self::set_field_if_needed( $key, $rows, $front_id, $force );
		}
	}

	/**
	 * Seed Leistungen Page Fields (strictly no brand names or logos).
	 *
	 * @param int  $leist_id Page ID.
	 * @param bool $force    Overwrite existing values.
	 */
	private static function seed_leistungen_fields( $leist_id, $force = false ) {
		if ( ! $leist_id ) {
			return;
		}

		$scalars = array(
			'field_lh_leist_intro'          => 'Wir passen den Support an Ihre Kanäle, Systeme und Zielgruppe an. Der genaue Umfang wird im Erstgespräch festgelegt.',
			'field_lh_leist_channels_title' => 'Kanäle und Leistungsbereiche',
			'field_lh_leist_systems_title'  => 'Systeme und technische Anbindung',
			'field_lh_leist_systems_note'   => 'Integration nach Absprache',
			'field_lh_leist_hours_title'    => 'Betriebszeiten',
			'field_lh_leist_hours_text'     => 'Abdeckung nach Ihrem Bedarf, inklusive Randzeiten, Wochenenden und Spitzenzeiten nach Vereinbarung.',
			'field_lh_leist_langs_title'    => 'Sprachen',
			'field_lh_leist_langtest_title' => 'Sprachtest vor jeder Besetzung',
			'field_lh_leist_langtest_text'  => 'Sprachtest vor jeder Besetzung. Das genaue Ergebnis und Sprachniveau nennen wir im Erstgespräch.',
			'field_lh_leist_sec_title'      => 'Sicherheit und Datenschutz',
			'field_lh_leist_sec_text'       => 'Vor dem Start richten wir für jeden Kunden individuell eine sichere Arbeitsumgebung ein, z. B. über eine dedizierte VPN-Verbindung oder eingeschränkte Zugriffsrechte. Die Verarbeitung erfolgt gemäß DSGVO mit Auftragsverarbeitungsvertrag (AVV).',
			'field_lh_leist_avail_title'    => 'Verfügbarkeit & Startzeit',
			'field_lh_leist_avail_text'     => 'Redundante Anbindung und Notfallplan – Details im Angebot.',
			'field_lh_leist_start_text'     => 'Der Starttermin wird im Angebot festgelegt.',
			'field_lh_leist_show_faq'       => 1,
			'field_lh_leist_show_cta'       => 1,
		);

		foreach ( $scalars as $key => $val ) {
			self::set_field_if_needed( $key, $val, $leist_id, $force );
		}

		$repeaters = array(
			'field_lh_leist_channels' => array(
				array(
					'field_lh_lc_icon'  => 'phone',
					'field_lh_lc_title' => 'Telefon-Support',
					'field_lh_lc_text'  => 'Freundliche, klare telefonische Kundenbetreuung im Namen Ihres Unternehmens – sowohl zu Geschäftszeiten als auch in Rand- und Spitzenzeiten.',
				),
				array(
					'field_lh_lc_icon'  => 'mail',
					'field_lh_lc_title' => 'E-Mail & Ticket-Support',
					'field_lh_lc_text'  => 'Verlässliche Bearbeitung schriftlicher Kundenanfragen direkt in Ihrem Ticketsystem entlang Ihrer vorgegebenen Prozesse.',
				),
				array(
					'field_lh_lc_icon'  => 'chat',
					'field_lh_lc_title' => 'Live-Chat',
					'field_lh_lc_text'  => 'Schnelle, schriftliche Unterstützung im direkten Dialog auf Ihrer Website oder in Ihren digitalen Kundenkanälen.',
				),
				array(
					'field_lh_lc_icon'  => 'package',
					'field_lh_lc_title' => 'Bestell- & Retourenmanagement',
					'field_lh_lc_text'  => 'Sorgfältige Bearbeitung von Bestellfragen, Lieferauskünften, Stornierungen und Retourenprozessen.',
				),
			),
			'field_lh_leist_systems' => array(
				array(
					'field_lh_ls_icon'  => 'layers',
					'field_lh_ls_title' => 'Ticketsysteme',
					'field_lh_ls_text'  => 'Strukturierte Bearbeitung direkt in Ihrem vorhandenen Ticketsystem.',
				),
				array(
					'field_lh_ls_icon'  => 'phone',
					'field_lh_ls_title' => 'Telefonie-Systeme',
					'field_lh_ls_text'  => 'Anbindung an Ihre bestehende Cloud- oder Unternehmens-Telefonie.',
				),
				array(
					'field_lh_ls_icon'  => 'chat',
					'field_lh_ls_title' => 'Chat- und Messaging-Tools',
					'field_lh_ls_text'  => 'Nahtlose Betreuung Ihrer digitalen Chat-Eingänge.',
				),
				array(
					'field_lh_ls_icon'  => 'sliders',
					'field_lh_ls_title' => 'CRM- und Bestellsysteme',
					'field_lh_ls_text'  => 'Sicheres Arbeiten über freigegebene Zugriffsrechte.',
				),
			),
			'field_lh_leist_langs' => array(
				array( 'field_lh_ll_name' => 'Deutsch', 'field_lh_ll_note' => 'Fokus für Unternehmen in der DACH-Region' ),
				array( 'field_lh_ll_name' => 'Englisch', 'field_lh_ll_note' => 'Für internationale Anfragen' ),
				array( 'field_lh_ll_name' => 'Weitere Sprachen nach Vereinbarung', 'field_lh_ll_note' => 'Werden erst nach erfolgter Sprachprüfung eingesetzt' ),
			),
		);

		foreach ( $repeaters as $key => $rows ) {
			self::set_field_if_needed( $key, $rows, $leist_id, $force );
		}
	}

	/**
	 * Seed Über uns Page Fields (strictly no personal names or portraits; unified Kairo).
	 *
	 * @param int  $about_id Page ID.
	 * @param bool $force    Overwrite existing values.
	 */
	private static function seed_about_fields( $about_id, $force = false ) {
		if ( ! $about_id ) {
			return;
		}

		$scalars = array(
			'field_lh_about_intro'          => 'Lingo House ist Ihr strategischer Partner für Kundenservice. Wir unterstützen Unternehmen in der DACH-Region, die ihren Kunden Support in der Muttersprache bieten möchten, ohne ihre internen Teams zu überlasten.',
			'field_lh_about_location_label' => 'Standort',
			'field_lh_about_location_value' => 'Betriebsstandort Kairo, Ägypten',
			'field_lh_about_promise_title'  => 'Unser Versprechen',
			'field_lh_about_how_title'      => 'Wie wir arbeiten',
			'field_lh_about_how_text'       => 'Ziele, KPIs und Eskalationspfade werden gemeinsam vor dem Start definiert; während der Zusammenarbeit erhalten Sie regelmäßige Berichte.',
			'field_lh_about_privacy_title'  => 'Datenschutz',
			'field_lh_about_privacy_text'   => 'Die Verarbeitung erfolgt gemäß DSGVO, inklusive Abschluss eines Auftragsverarbeitungsvertrags (AVV) vor dem Start.',
			'field_lh_about_show_cta'       => 1,
		);

		foreach ( $scalars as $key => $val ) {
			self::set_field_if_needed( $key, $val, $about_id, $force );
		}

		$promises = array(
			array(
				'field_lh_ap_icon'  => 'language',
				'field_lh_ap_title' => 'Geprüfte Qualität',
				'field_lh_ap_text'  => 'Qualität durch sorgfältige Auswahl, Sprachtests und Einarbeitung jedes einzelnen Teammitglieds.',
			),
			array(
				'field_lh_ap_icon'  => 'target',
				'field_lh_ap_title' => 'Kontinuierliches Training',
				'field_lh_ap_text'  => 'Laufende Schulungen in Sprache, Produktwissen und professioneller Gesprächsführung.',
			),
			array(
				'field_lh_ap_icon'  => 'clock',
				'field_lh_ap_title' => 'Deutsche Geschäftskultur',
				'field_lh_ap_text'  => 'Zuverlässigkeit, Termintreue und klare Kommunikation im Einklang mit deutschen Standards.',
			),
		);
		self::set_field_if_needed( 'field_lh_about_promises', $promises, $about_id, $force );
	}

	/**
	 * Seed Erstgespräch buchen / Kontakt Page Fields (9 exact form fields).
	 *
	 * @param int  $booking_id Page ID.
	 * @param bool $force      Overwrite existing values.
	 */
	private static function seed_booking_fields( $booking_id, $force = false ) {
		if ( ! $booking_id ) {
			return;
		}

		$scalars = array(
			'field_lh_book_intro'         => 'Das Erstgespräch dauert 15 Minuten und ist unverbindlich. Im Anschluss erhalten Sie ein individuelles Angebot.',
			'field_lh_book_form_title'    => 'Erstgespräch buchen',
			'field_lh_book_lbl_name'      => 'Name',
			'field_lh_book_lbl_company'   => 'Unternehmen',
			'field_lh_book_lbl_branch'    => 'Branche',
			'field_lh_book_lbl_tickets'   => 'Tickets pro Monat (ca.)',
			'field_lh_book_lbl_languages' => 'Gewünschte Sprachen',
			'field_lh_book_lbl_channels'  => 'Kanäle (z. B. Telefon, E-Mail, Chat)',
			'field_lh_book_lbl_helpdesk'  => 'Helpdesk-System (falls vorhanden)',
			'field_lh_book_lbl_email'     => 'E-Mail *',
			'field_lh_book_lbl_phone'     => 'Telefon',
			'field_lh_book_submit_text'   => 'Erstgespräch anfragen',
			'field_lh_book_direct_title'  => 'Direkter Kontakt',
			'field_lh_book_show_calendly' => 1,
		);

		foreach ( $scalars as $key => $val ) {
			self::set_field_if_needed( $key, $val, $booking_id, $force );
		}

		$branches = array(
			array( 'field_lh_bb_label' => 'E-Commerce' ),
			array( 'field_lh_bb_label' => 'Tourismus & Reisen' ),
			array( 'field_lh_bb_label' => 'Telekommunikation & B2B' ),
			array( 'field_lh_bb_label' => 'Andere' ),
		);
		self::set_field_if_needed( 'field_lh_book_branches', $branches, $booking_id, $force );
	}

	/**
	 * Seed primary menu (max 5 items) and footer menu (Impressum, Datenschutz, Cookie-Richtlinie, Kontakt).
	 *
	 * @param array<string,int> $main_ids  Main pages map.
	 * @param array<string,int> $legal_ids Legal pages map.
	 * @param bool              $force     Recreate menu items if true.
	 */
	private static function seed_menus( $main_ids, $legal_ids, $force = false ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );

		// Primary Menu (4 items <= max 5)
		$primary_name = 'Hauptmenü (Lingo House)';
		$primary_obj  = wp_get_nav_menu_object( $primary_name );
		$primary_id   = $primary_obj ? (int) $primary_obj->term_id : wp_create_nav_menu( $primary_name );

		if ( $primary_id && ! is_wp_error( $primary_id ) ) {
			$existing_items = wp_get_nav_menu_items( $primary_id );
			if ( empty( $existing_items ) || $force ) {
				if ( ! empty( $existing_items ) ) {
					foreach ( $existing_items as $item ) {
						wp_delete_post( $item->ID, true );
					}
				}
				$primary_order = array(
					'startseite'           => 'Startseite',
					'leistungen'           => 'Leistungen',
					'ueber-uns'            => 'Über uns',
					'erstgespraech-buchen' => 'Kontakt',
				);
				foreach ( $primary_order as $slug => $label ) {
					if ( ! empty( $main_ids[ $slug ] ) ) {
						wp_update_nav_menu_item( $primary_id, 0, array(
							'menu-item-title'     => $label,
							'menu-item-object-id' => $main_ids[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						) );
					}
				}
			}
			$locations['primary'] = $primary_id;
		}

		// Footer Menu (Impressum | Datenschutz | Cookie-Richtlinie | Kontakt)
		$legal_name = 'Footer-Links (Lingo House)';
		$legal_obj  = wp_get_nav_menu_object( $legal_name );
		$legal_id   = $legal_obj ? (int) $legal_obj->term_id : wp_create_nav_menu( $legal_name );

		if ( $legal_id && ! is_wp_error( $legal_id ) ) {
			$existing_legal = wp_get_nav_menu_items( $legal_id );
			if ( empty( $existing_legal ) || $force ) {
				if ( ! empty( $existing_legal ) ) {
					foreach ( $existing_legal as $item ) {
						wp_delete_post( $item->ID, true );
					}
				}
				$footer_items = array(
					array( 'id' => $legal_ids['impressum'] ?? 0, 'title' => 'Impressum' ),
					array( 'id' => $legal_ids['datenschutzerklaerung'] ?? 0, 'title' => 'Datenschutz' ),
					array( 'id' => $legal_ids['cookie-richtlinie'] ?? 0, 'title' => 'Cookie-Richtlinie' ),
					array( 'id' => $main_ids['erstgespraech-buchen'] ?? 0, 'title' => 'Kontakt' ),
				);
				foreach ( $footer_items as $fitem ) {
					if ( ! empty( $fitem['id'] ) ) {
						wp_update_nav_menu_item( $legal_id, 0, array(
							'menu-item-title'     => $fitem['title'],
							'menu-item-object-id' => $fitem['id'],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						) );
					}
				}
			}
			$locations['footer_legal'] = $legal_id;
		}

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Safely update a field (both ACF PRO when available AND normalized fallback storage).
	 *
	 * @param string     $field_key ACF field key.
	 * @param mixed      $value     Value to set.
	 * @param int|string $target    Post ID or options target.
	 * @param bool       $force     Overwrite existing value.
	 */
	private static function set_field_if_needed( $field_key, $value, $target, $force = false ) {
		$field_name  = lh_field_key_to_name( $field_key );
		$clean_value = lh_normalize_fallback_value( $value );
		$is_option   = in_array( $target, array( 'option', 'options', LINGOHOUSE_OPTIONS_ID ), true );

		if ( $is_option ) {
			$cur_fb = get_option( 'lh_fallback_opt_' . $field_name, '' );
			if ( $force || '' === $cur_fb || null === $cur_fb || false === $cur_fb || ( is_array( $cur_fb ) && empty( $cur_fb ) ) ) {
				update_option( 'lh_fallback_opt_' . $field_name, $clean_value, false );
			}
		} else {
			$cur_fb = get_post_meta( (int) $target, '_lh_fallback_' . $field_name, true );
			if ( $force || '' === $cur_fb || null === $cur_fb || false === $cur_fb || ( is_array( $cur_fb ) && empty( $cur_fb ) ) ) {
				update_post_meta( (int) $target, '_lh_fallback_' . $field_name, $clean_value );
			}
		}

		if ( function_exists( 'acf_is_pro' ) && acf_is_pro() && function_exists( 'update_field' ) ) {
			if ( ! $force ) {
				$current = get_field( $field_key, $target, false );
				if ( null !== $current && '' !== $current && false !== $current && ( ! is_array( $current ) || ! empty( $current ) ) ) {
					return;
				}
			}
			update_field( $field_key, $value, $target );
		}
	}
}
