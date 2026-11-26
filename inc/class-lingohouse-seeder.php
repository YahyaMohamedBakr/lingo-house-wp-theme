<?php
/**
 * Lingo House Automated Database Seeder & Sync Engine
 *
 * Seeds exact German copy from new-site.md into ACF database fields,
 * creates Front Page and Legal Pages (with temporary DACH placeholders),
 * and configures Navigation Menus cleanly.
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LingoHouse_Seeder {

	/**
	 * Safe non-destructive sync (populates missing pages/menus/fields only).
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

		// 1. Ensure Core Pages exist
		$front_id   = self::ensure_front_page();
		$legal_ids  = self::ensure_legal_pages( $force );

		// 2. Seed Global Theme Options
		self::seed_theme_options( $force );

		// 3. Seed All 9 Front Page Sections (100% verbatim from new-site.md)
		self::seed_front_page_fields( $front_id, $force );

		// 4. Seed Navigation Menus
		self::seed_menus( $legal_ids, $force );

		// 5. Ensure Reading & Permalink Settings
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
		update_option( 'blogname', 'Lingo House' );
		update_option( 'blogdescription', 'Premium Nearshore Customer Experience Hub' );
		update_option( 'lingohouse_seeded_v1', '1' );
		update_option( 'lingohouse_seeded_v2', '1' );
		if ( function_exists( 'acf_is_pro' ) && acf_is_pro() ) {
			update_option( 'lingohouse_seeded_pro_v2', '1' );
		}

		return array(
			'success' => true,
			'message' => $force
				? 'Alle Inhalte und Theme-Einstellungen wurden vollständig auf die Standardwerte aus new-site.md zurückgesetzt.'
				: 'Datenbank-Synchronisation erfolgreich abgeschlossen.',
		);
	}

	/**
	 * Ensure Front Page exists and return its ID.
	 *
	 * @return int
	 */
	private static function ensure_front_page() {
		$existing_id = (int) get_option( 'page_on_front' );
		if ( $existing_id && 'publish' === get_post_status( $existing_id ) ) {
			return $existing_id;
		}

		$page = get_page_by_path( 'startseite' );
		if ( $page ) {
			return (int) $page->ID;
		}

		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_title'  => 'Startseite',
			'post_name'   => 'startseite',
			'post_status' => 'publish',
		) );

		return (int) $id;
	}

	/**
	 * Create mandatory DACH legal pages with clear temporary placeholders.
	 *
	 * @param bool $force Overwrite existing page content if true.
	 * @return array<string,int>
	 */
	private static function ensure_legal_pages( $force = false ) {
		$pages = array(
			'impressum' => array(
				'title'   => 'Impressum',
				'badge'   => 'Angaben gemäß § 5 DDG',
				'content' => <<<HTML
<h2>Angaben gemäß § 5 DDG (Vorläufiger Platzhalter)</h2>
<p><strong>[PLATZHALTER: Lingo House Nearshore CX GmbH]</strong><br>
[PLATZHALTER-ADRESSE: Musterstraße 12, 10115 Berlin, Deutschland]<br>
Nearshore Operations Hub: Kairo, Ägypten</p>

<h3>Vertreten durch</h3>
<p>[PLATZHALTER: Geschäftsführer Vorname Nachname]</p>

<h3>Kontakt</h3>
<p>Telefon: [PLATZHALTER: +49 (0) 30 0000 0000]<br>
E-Mail: <a href="mailto:kontakt@lingo-house.example">kontakt@lingo-house.example</a></p>

<h3>Registereintrag &amp; Umsatzsteuer-ID</h3>
<p>[PLATZHALTER: Eintragung im Handelsregister · Registergericht: Amtsgericht Charlottenburg · Registernummer: HRB 000000]<br>
[PLATZHALTER: Umsatzsteuer-Identifikationsnummer gemäß § 27a UStG: DE000000000]</p>

<h3>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV</h3>
<p>[PLATZHALTER: Vorname Nachname, Anschrift wie oben]</p>
HTML,
			),
			'datenschutzerklaerung' => array(
				'title'   => 'Datenschutzerklärung',
				'badge'   => 'DSGVO-Informationen',
				'content' => <<<HTML
<h2>1. Datenschutz auf einen Blick (Vorläufiger Platzhalter)</h2>
<p>Diese Datenschutzerklärung enthält vorläufige Platzhalterangaben und wird vor Produktivschaltung durch die geprüften juristischen Angaben von <strong>Lingo House</strong> ersetzt.</p>

<h2>2. Verantwortliche Stelle</h2>
<p>[PLATZHALTER: Lingo House Nearshore CX GmbH]<br>
[PLATZHALTER-ADRESSE: Musterstraße 12, 10115 Berlin, Deutschland]<br>
E-Mail: <a href="mailto:kontakt@lingo-house.example">kontakt@lingo-house.example</a></p>

<h2>3. Datenerfassung auf dieser Website</h2>
<ul>
  <li><strong>Lokale Schriftarten &amp; Assets:</strong> Alle Schriftarten und Skripte werden ausschließlich lokal von unserem Server ausgeliefert. Es findet keine Verbindung zu externen Schrift-CDNs statt.</li>
  <li><strong>Kontakt- &amp; Terminanfragen:</strong> Wenn Sie uns über das Hero-E-Mail-Feld oder das Terminformular Anfragen zukommen lassen, werden Ihre Angaben zur Bearbeitung der Anfrage und für Anschlussfragen gespeichert (Art. 6 Abs. 1 lit. b DSGVO).</li>
  <li><strong>Terminbuchung (2-Klick-Lösung):</strong> Externe Buchungswidgets werden erst geladen, nachdem Sie dies ausdrücklich per Klick bestätigt haben.</li>
  <li><strong>Auftragsverarbeitung (AVV &amp; EU-SCC):</strong> Für operative Kundenprojekte schließen wir standardisierte Auftragsverarbeitungsverträge inklusive EU-Standardvertragsklauseln (SCC) ab.</li>
</ul>

<h2>4. Ihre Rechte (Art. 15–21 DSGVO)</h2>
<p>Sie haben jederzeit das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung sowie Datenübertragbarkeit und Widerspruch.</p>
HTML,
			),
			'cookie-richtlinie' => array(
				'title'   => 'Cookie-Richtlinie',
				'badge'   => 'Cookies & Einwilligungen',
				'content' => <<<HTML
<h2>1. Einsatz von Cookies (Vorläufiger Platzhalter)</h2>
<p>Diese Website verfolgt das Prinzip der Datensparsamkeit. Auf der öffentlichen Landingpage werden standardmäßig <strong>keine Tracking- oder Marketing-Cookies</strong> geladen.</p>

<h2>2. Technisch notwendige Speicherungen</h2>
<ul>
  <li><strong>Sitzungs- und Formularschutz:</strong> Für den sicheren Versand von Kontaktanfragen werden technisch notwendige Sicherheits-Tokens (Nonces) sowie optionale temporäre Sitzungsdaten im Browser verwendet, um Ihre Auswahl aus dem Einsparungs-Rechner in das Anfrageformular zu übernehmen.</li>
</ul>

<h2>3. Externe Dienste (Erst nach aktivem Klick)</h2>
<p>Ein externes Terminbuchungs-Widget (z. B. Calendly) wird erst geladen, wenn Sie im Bereich Terminbuchung aktiv auf „Terminkalender laden“ klicken.</p>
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
				self::set_field_if_needed( 'field_lh_legal_last_updated', 'Stand: November 2026 (Vorläufige Platzhalterdaten)', $page_id, $force );
				$ids[ $slug ] = $page_id;
			}
		}

		return $ids;
	}

	/**
	 * Seed global Theme Options.
	 *
	 * @param bool $force Overwrite existing values.
	 */
	private static function seed_theme_options( $force = false ) {
		$defaults = array(
			'field_lh_header_cta_text'          => 'Erstgespräch buchen',
			'field_lh_header_cta_url'           => '#termin',
			'field_lh_header_mobile_menu_label' => 'Menü',
			'field_lh_booking_gate_title'       => 'Direkte Online-Terminbuchung (DSGVO-geschützt)',
			'field_lh_booking_gate_text'        => 'Zum Schutz Ihrer Daten wird das externe Buchungswidget erst nach Ihrer Zustimmung geladen.',
			'field_lh_booking_gate_btn_label'   => 'Terminkalender laden',
			'field_lh_booking_placeholder_note' => '[CALENDLY / BOOKING EMBED WIDGET HERE]',
			'field_lh_lead_recipient_email'     => 'kontakt@lingo-house.example',
			'field_lh_privacy_notice_form_text' => 'Ich stimme der Verarbeitung meiner Angaben zur Kontaktaufnahme gemäß Datenschutzerklärung zu.',
			'field_lh_msg_hero_success'         => 'Ihre E-Mail wurde vorgemerkt. Berechnen Sie jetzt Ihr Einsparpotenzial:',
			'field_lh_msg_booking_success'      => 'Vielen Dank! Ihre Terminanfrage wurde erfolgreich übermittelt. Unser Management meldet sich kurzfristig bei Ihnen.',
			'field_lh_msg_sending'              => 'Anfrage wird übermittelt …',
			'field_lh_msg_error_email'          => 'Bitte geben Sie eine gültige geschäftliche E-Mail-Adresse ein.',
			'field_lh_msg_error_fields'         => 'Bitte füllen Sie alle Pflichtfelder aus und bestätigen Sie die Datenschutzerklärung.',
			'field_lh_msg_error_network'        => 'Verbindungsfehler. Bitte versuchen Sie es erneut.',
			'field_lh_footer_company_tagline'   => 'Lingo House – Premium Nearshore Customer Experience Hub.',
			'field_lh_footer_copyright'         => '© 2026 Lingo House. Alle Rechte vorbehalten.',
			'field_lh_legal_company_name'       => '[PLATZHALTER: Lingo House Nearshore CX GmbH]',
			'field_lh_legal_address'            => "[PLATZHALTER: Musterstraße 12, 10115 Berlin, Deutschland]\nNearshore Operations Hub: Kairo, Ägypten",
			'field_lh_legal_representative'     => '[PLATZHALTER: Geschäftsführer Vorname Nachname]',
			'field_lh_legal_register_info'      => '[PLATZHALTER: Amtsgericht Charlottenburg, HRB 000000 · USt-IdNr.: DE000000000]',
			'field_lh_contact_email'            => 'kontakt@lingo-house.example',
			'field_lh_contact_phone'            => '+49 (0) 30 0000 0000',
			'field_lh_seo_meta_description'     => 'Lingo House liefert hochqualifizierte deutschsprachige Support-Teams (C1/C2) auf CET-Zeitzone. Bis zu 50 % geringere CX-Personalkosten, 100 % DSGVO-konform.',
		);

		foreach ( $defaults as $field_key => $val ) {
			self::set_field_if_needed( $field_key, $val, LINGOHOUSE_OPTIONS_ID, $force );
		}
	}

	/**
	 * Seed Sections 1-9 strictly from new-site.md.
	 *
	 * @param int  $front_id Front page post ID.
	 * @param bool $force    Overwrite existing values.
	 */
	private static function seed_front_page_fields( $front_id, $force = false ) {
		if ( ! $front_id ) {
			return;
		}

		$scalars = array(
			// Section 1
			'field_lh_hero_badge'             => 'NEUES NEARSHORE-MODELL FÜR DEN DACH-MARKT',
			'field_lh_hero_title'             => 'Senken Sie Ihre CX-Personalkosten um bis zu 50 % – ohne Qualitätsverlust bei Sprache und Service-Levels.',
			'field_lh_hero_subtitle'          => 'Lingo House liefert hochqualifizierte deutschsprachige Support-Teams (C1/C2) auf CET-Zeitzone. Die verlässliche Nearshore-Lösung für Randzeiten, Wochenenden und Spitzenlasten. 100 % DSGVO-konform.',
			'field_lh_hero_email_label'       => 'Geschäftliche E-Mail-Adresse',
			'field_lh_hero_email_placeholder' => 'Ihre geschäftliche E-Mail-Adresse',
			'field_lh_hero_cta_text'          => 'Kostenloses Einsparpotenzial berechnen',

			// Section 3
			'field_lh_comp_title'             => 'Warum traditionelle Modelle im DACH-Raum an ihre Grenzen stoßen',
			'field_lh_comp_col_left'          => 'Herausforderung in Deutschland (Status Quo)',
			'field_lh_comp_col_right'         => 'Die Lösung mit Lingo House (Nearshore Hub Kairo)',

			// Section 4
			'field_lh_roi_title'              => 'Kalkulieren Sie Ihr monatliches Einsparpotenzial',
			'field_lh_roi_slider_label'       => 'Benötigte Teamgröße (FTEs):',
			'field_lh_roi_min_fte'            => 1,
			'field_lh_roi_max_fte'            => 25,
			'field_lh_roi_default_fte'        => 5,
			'field_lh_roi_unit_singular'      => 'Agent',
			'field_lh_roi_unit_plural'        => 'Agenten',
			'field_lh_roi_mode_label'         => 'Gewünschte Betriebszeit:',
			'field_lh_roi_result_label'       => 'Geschätzte Kostenersparnis:',
			'field_lh_roi_result_value'       => '40 % – 50 %',
			'field_lh_roi_result_subtext'     => 'Gegenüber internen Standorten in Deutschland, Österreich oder der Schweiz.',
			'field_lh_roi_cta_text'           => 'Maßgeschneidertes Angebot für Ihr Team anfordern',

			// Section 5
			'field_lh_usecases_title'         => 'Maßgeschneiderte CX-Lösungen für Ihren operativen Bedarf',

			// Section 6
			'field_lh_compliance_title'       => 'Enterprise-Sicherheit & Europäischer Datenschutzstandard',

			// Section 7
			'field_lh_tools_title'            => 'Nahtlose Integration in Ihre bestehenden Systeme',

			// Section 8
			'field_lh_onboarding_title'       => 'In 3 Schritten zu Ihrem Nearshore-Team',

			// Section 9
			'field_lh_cta_title'              => 'Bereit für planbare Kapazitäten und signifikante Kostenvorteile?',
			'field_lh_cta_subtext'            => 'Wählen Sie direkt einen passenden Termin für ein unverbindliches Erstgespräch mit unserem Management:',
			'field_lh_form_alt_heading'       => 'Formular-Alternative',
			'field_lh_form_label_name'        => 'Name',
			'field_lh_form_label_company'     => 'Unternehmen',
			'field_lh_form_label_contact'     => 'Telefon / E-Mail',
			'field_lh_form_btn_text'          => 'Gesprächstermin anfragen',
		);

		foreach ( $scalars as $key => $val ) {
			self::set_field_if_needed( $key, $val, $front_id, $force );
		}

		// Repeaters (using field keys so ACF creates proper row metadata)
		$repeaters = array(
			'field_lh_hero_micro_trust' => array(
				array( 'field_lh_hero_micro_trust_text' => 'Keine Bereitstellungsgebühr' ),
				array( 'field_lh_hero_micro_trust_text' => 'Startklar in 14 Tagen' ),
				array( 'field_lh_hero_micro_trust_text' => '100 % DSGVO-konform (AVV)' ),
			),
			'field_lh_trust_bar_items' => array(
				array(
					'field_lh_trust_icon'  => 'shield',
					'field_lh_trust_title' => '100 % DSGVO-konform',
					'field_lh_trust_text'  => 'AVV nach EU-Standardvertragsklauseln. Kein lokaler Datenexport.',
				),
				array(
					'field_lh_trust_icon'  => 'clock',
					'field_lh_trust_title' => '0 Std. Zeitverschiebung',
					'field_lh_trust_text'  => 'Volle Synchronisation mit der Mitteleuropäischen Zeit (CET).',
				),
				array(
					'field_lh_trust_icon'  => 'language',
					'field_lh_trust_title' => 'Deutsch C1 / C2 Niveau',
					'field_lh_trust_text'  => 'Akademisch ausgebildete Fachkräfte mit muttersprachnaher Tonalität.',
				),
				array(
					'field_lh_trust_icon'  => 'server',
					'field_lh_trust_title' => '99,9 % IT-Verfügbarkeit',
					'field_lh_trust_text'  => 'Redundante Glasfaserleitungen & unterbrechungsfreie USV-Stromabsicherung.',
				),
			),
			'field_lh_comp_rows' => array(
				array(
					'field_lh_comp_challenge' => '<strong>Explodierende Personalkosten</strong> und teure Zuschläge für Nacht- und Sonntagsarbeit.',
					'field_lh_comp_solution'  => '<strong>Bis zu 50 % Kostenvorteil</strong> durch optimierte Standortstrukturen bei identischer Qualität.',
				),
				array(
					'field_lh_comp_challenge' => '<strong>Akuter Personalmangel:</strong> Randzeiten und Wochenenden bleiben unbesetzt.',
					'field_lh_comp_solution'  => '<strong>Sofort verfügbare Talente:</strong> Lückenlose Schichtabdeckung rund um die Uhr (24/7/365).',
				),
				array(
					'field_lh_comp_challenge' => '<strong>Überlastete Inhouse-Teams</strong> bei saisonalen Peaks und erhöhtem Ticketaufkommen.',
					'field_lh_comp_solution'  => '<strong>Skalierbare Kapazitäten:</strong> Flexible Teamgrößen zur Absicherung Ihrer Service Levels.',
				),
				array(
					'field_lh_comp_challenge' => '<strong>Lange Rekrutierungszyklen</strong> und schwerfällige Anpassungsprozesse.',
					'field_lh_comp_solution'  => '<strong>Agiles Onboarding:</strong> Voll einsatzbereite und geschulte Teams innerhalb von 14 Tagen.',
				),
			),
			'field_lh_roi_modes' => array(
				array( 'field_lh_roi_mode_text' => '1. Nur Randzeiten & Spätschichten' ),
				array( 'field_lh_roi_mode_text' => '2. Wochenend-Abdeckung' ),
				array( 'field_lh_roi_mode_text' => '3. 24/7 Vollbetrieb' ),
			),
			'field_lh_usecases_items' => array(
				array(
					'field_lh_usecase_icon'    => 'headset',
					'field_lh_usecase_title'   => 'Subcontracting für BPO- & Contact-Center-Betreiber',
					'field_lh_usecase_bullets' => array(
						array( 'field_lh_usecase_bullet_text' => 'Verlässlicher Overflow-Partner zur Margenabsicherung.' ),
						array( 'field_lh_usecase_bullet_text' => 'Übernahme von unrentablen Spät- und Nachtschichten.' ),
						array( 'field_lh_usecase_bullet_text' => 'Einhaltung Ihrer vertraglichen SLAs (Service Levels) gegenüber Ihren Endkunden.' ),
					),
				),
				array(
					'field_lh_usecase_icon'    => 'shopping',
					'field_lh_usecase_title'   => 'Dedicated CX-Teams für E-Commerce & Digitalunternehmen',
					'field_lh_usecase_bullets' => array(
						array( 'field_lh_usecase_bullet_text' => 'First- & Second-Level Kundensupport (Voice, Chat, E-Mail, WhatsApp).' ),
						array( 'field_lh_usecase_bullet_text' => 'Retourenmanagement, Bestellhotline und Reklamationsbearbeitung.' ),
						array( 'field_lh_usecase_bullet_text' => 'Steigerung der Kundenzufriedenheit (CSAT) durch kurze Reaktionszeiten.' ),
					),
				),
				array(
					'field_lh_usecase_icon'    => 'database',
					'field_lh_usecase_title'   => 'Backoffice & Datenverarbeitung',
					'field_lh_usecase_bullets' => array(
						array( 'field_lh_usecase_bullet_text' => 'Präzise Stammdatenpflege und Dokumentenvalidierung.' ),
						array( 'field_lh_usecase_bullet_text' => 'Lead-Qualifizierung und kaufmännische Sachbearbeitung.' ),
						array( 'field_lh_usecase_bullet_text' => 'Strikte Einhaltung interner Qualitäts- und Auditrichtlinien.' ),
					),
				),
			),
			'field_lh_compliance_items' => array(
				array(
					'field_lh_comp_item_icon'  => 'lock',
					'field_lh_comp_item_title' => 'Zero-Trust & VDI-Zugriff',
					'field_lh_comp_item_text'  => 'Der Zugriff erfolgt direkt auf Ihren europäischen Cloud-Systemen über verschlüsselte VPN-Tunnel. Es findet keine lokale Datenspeicherung in Ägypten statt.',
				),
				array(
					'field_lh_comp_item_icon'  => 'file-check',
					'field_lh_comp_item_title' => 'Rechtssichere Verträge (AVV)',
					'field_lh_comp_item_text'  => 'Wir schließen vorab standardisierte Auftragsverarbeitungsverträge inklusive der aktuellen EU-Standardvertragsklauseln (SCC) für absolute Rechtssicherheit ab.',
				),
				array(
					'field_lh_comp_item_icon'  => 'zap',
					'field_lh_comp_item_title' => 'Ausfallsichere Infrastruktur',
					'field_lh_comp_item_text'  => 'Ausgestattet mit redundanten Glasfaseranbindungen unabhängiger Carrier, unterbrechungsfreier Stromversorgung (USV) und Notstromaggregaten für 99,9 % Uptime.',
				),
			),
			'field_lh_tools_items' => array(
				array( 'field_lh_tool_name' => 'Zendesk', 'field_lh_tool_svg_slug' => 'zendesk' ),
				array( 'field_lh_tool_name' => 'Freshdesk', 'field_lh_tool_svg_slug' => 'freshdesk' ),
				array( 'field_lh_tool_name' => 'Salesforce Service Cloud', 'field_lh_tool_svg_slug' => 'salesforce' ),
				array( 'field_lh_tool_name' => 'Jira', 'field_lh_tool_svg_slug' => 'jira' ),
				array( 'field_lh_tool_name' => 'Genesys Cloud', 'field_lh_tool_svg_slug' => 'genesys' ),
				array( 'field_lh_tool_name' => 'Aircall', 'field_lh_tool_svg_slug' => 'aircall' ),
			),
			'field_lh_onboarding_steps' => array(
				array(
					'field_lh_step_number' => '1',
					'field_lh_step_title'  => '1. Sondierungsgespräch (15 Min.)',
					'field_lh_step_text'   => 'Gemeinsame Bedarfsanalyse: Wir prüfen Ihr monatliches Ticketvolumen, Schichtzeiten und Anforderungen.',
				),
				array(
					'field_lh_step_number' => '2',
					'field_lh_step_title'  => '2. Teamauswahl & Setup',
					'field_lh_step_text'   => 'Bereitstellung geprüfter C1/C2-Agenten, technisches VPN-Setup und fachliche Schulung auf Ihre Markenrichtlinien.',
				),
				array(
					'field_lh_step_number' => '3',
					'field_lh_step_title'  => '3. Operativer Go-Live',
					'field_lh_step_text'   => 'Projektstart mit dediziertem Teamleiter, täglichem Qualitätsmonitoring und transparenten KPI-Reportings.',
				),
			),
		);

		foreach ( $repeaters as $key => $rows ) {
			self::set_field_if_needed( $key, $rows, $front_id, $force );
		}
	}

	/**
	 * Seed primary anchor menu and footer legal menu.
	 *
	 * @param array<string,int> $legal_ids Page IDs for legal pages.
	 * @param bool              $force     Recreate menu items if true.
	 */
	private static function seed_menus( $legal_ids, $force = false ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );

		// Primary Menu
		$primary_name = 'Hauptmenü (Lingo House)';
		$primary_obj  = wp_get_nav_menu_object( $primary_name );
		if ( ! $primary_obj ) {
			$primary_id = wp_create_nav_menu( $primary_name );
		} else {
			$primary_id = (int) $primary_obj->term_id;
		}

		if ( $primary_id && ! is_wp_error( $primary_id ) ) {
			$existing_items = wp_get_nav_menu_items( $primary_id );
			if ( empty( $existing_items ) || $force ) {
				if ( $force && ! empty( $existing_items ) ) {
					foreach ( $existing_items as $item ) {
						wp_delete_post( $item->ID, true );
					}
				}
				$primary_links = array(
					'Vorteile'             => '#vergleich',
					'Einsparungs-Rechner'  => '#rechner',
					'Einsatzbereiche'      => '#einsatzbereiche',
					'Compliance & IT'      => '#compliance',
					'Onboarding'           => '#onboarding',
				);
				foreach ( $primary_links as $title => $url ) {
					wp_update_nav_menu_item( $primary_id, 0, array(
						'menu-item-title'  => $title,
						'menu-item-url'    => home_url( '/' ) . $url,
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
					) );
				}
			}
			$locations['primary'] = $primary_id;
		}

		// Footer Legal Menu
		$legal_name = 'Rechtliches (Footer)';
		$legal_obj  = wp_get_nav_menu_object( $legal_name );
		if ( ! $legal_obj ) {
			$legal_menu_id = wp_create_nav_menu( $legal_name );
		} else {
			$legal_menu_id = (int) $legal_obj->term_id;
		}

		if ( $legal_menu_id && ! is_wp_error( $legal_menu_id ) ) {
			$existing_legal = wp_get_nav_menu_items( $legal_menu_id );
			if ( empty( $existing_legal ) || $force ) {
				if ( $force && ! empty( $existing_legal ) ) {
					foreach ( $existing_legal as $item ) {
						wp_delete_post( $item->ID, true );
					}
				}
				foreach ( array( 'impressum', 'datenschutzerklaerung', 'cookie-richtlinie' ) as $slug ) {
					if ( ! empty( $legal_ids[ $slug ] ) ) {
						wp_update_nav_menu_item( $legal_menu_id, 0, array(
							'menu-item-object-id' => $legal_ids[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						) );
					}
				}
			}
			$locations['footer_legal'] = $legal_menu_id;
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

		// 1. Always keep clean fallback storage populated so site never breaks without ACF PRO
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

		// 2. When ACF PRO is active, persist natively via ACF field key (supports Tabs & Repeaters)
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
