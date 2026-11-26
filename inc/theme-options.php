<?php
/**
 * Lingo House ACF Options Page & Seeder Admin Page
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( array(
		'page_title'    => __( 'Lingo House – Theme-Einstellungen', 'lingohouse' ),
		'menu_title'    => __( 'Lingo House Einstellungen', 'lingohouse' ),
		'menu_slug'     => 'lingohouse-options',
		'capability'    => 'manage_options',
		'position'      => '59.2',
		'icon_url'      => 'dashicons-admin-site-alt3',
		'redirect'      => false,
		'post_id'       => LINGOHOUSE_OPTIONS_ID,
		'autoload'      => false,
		'update_button' => __( 'Einstellungen speichern', 'lingohouse' ),
		'updated_message' => __( 'Theme-Einstellungen gespeichert.', 'lingohouse' ),
	) );
} );

add_action( 'admin_menu', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		add_menu_page(
			__( 'Lingo House Einstellungen', 'lingohouse' ),
			__( 'Lingo House', 'lingohouse' ),
			'manage_options',
			'lingohouse-options',
			'lingohouse_render_acf_missing_notice',
			'dashicons-admin-site-alt3',
			'59.2'
		);
	}

	add_submenu_page(
		'lingohouse-options',
		__( 'Daten & Inhalte initialisieren (Seeder)', 'lingohouse' ),
		__( 'Seeder & Daten-Sync', 'lingohouse' ),
		'manage_options',
		'lingohouse-seeder',
		'lingohouse_render_seeder_admin_page',
		99
	);
}, 100 );

/**
 * Fallback view if ACF Pro is temporarily deactivated.
 */
function lingohouse_render_acf_missing_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Lingo House</h1><div class="notice notice-warning"><p>';
	echo esc_html__( 'Bitte aktivieren Sie Advanced Custom Fields PRO, um alle Theme-Einstellungen zu verwalten.', 'lingohouse' );
	echo '</p></div></div>';
}

/**
 * Render Seeder Admin Screen.
 */
function lingohouse_render_seeder_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Keine Berechtigung.', 'lingohouse' ) );
	}

	$result = null;
	if ( isset( $_POST['lingohouse_seeder_action'] ) && check_admin_referer( 'lingohouse_seeder_verify' ) ) {
		$action = sanitize_key( wp_unslash( $_POST['lingohouse_seeder_action'] ) );
		if ( class_exists( 'LingoHouse_Seeder' ) ) {
			if ( 'reset' === $action ) {
				$result = LingoHouse_Seeder::run( array( 'force_overwrite' => true ) );
			} else {
				$result = LingoHouse_Seeder::safe_sync();
			}
		}
	}

	$front_id    = (int) get_option( 'page_on_front' );
	$pages_count = wp_count_posts( 'page' )->publish ?? 0;
	$leads_count = wp_count_posts( 'lh_lead' )->publish ?? 0;
	$has_acf_pro = ( function_exists( 'acf_is_pro' ) && acf_is_pro() );
	?>
	<div class="wrap lh-admin-wrap">
		<?php if ( ! $has_acf_pro ) : ?>
			<div class="notice notice-warning">
				<p><strong>Hinweis:</strong> <code>Advanced Custom Fields PRO</code> ist derzeit nicht aktiv. Alle Inhalte werden automatisch über den integrierten Fallback-Speicher angezeigt. Für die visuelle Bearbeitung aller Tabs &amp; Repeater aktivieren Sie bitte <strong>ACF PRO</strong>.</p>
			</div>
		<?php endif; ?>
		<div class="lh-admin-header">
			<div>
				<h1>Lingo House — Seeder &amp; Datenbank-Initialisierung</h1>
				<p>Alle Texte, Repeater, Navigationsmenüs und rechtlichen Platzhalter-Seiten werden sicher in der Datenbank synchronisiert.</p>
			</div>
			<?php if ( $front_id ) : ?>
				<a href="<?php echo esc_url( get_edit_post_link( $front_id ) ); ?>" class="button button-secondary">Startseite bearbeiten</a>
			<?php endif; ?>
		</div>

		<?php if ( is_array( $result ) ) : ?>
			<div class="notice notice-<?php echo ! empty( $result['success'] ) ? 'success' : 'error'; ?> is-dismissible">
				<p><strong><?php echo esc_html( $result['message'] ?? '' ); ?></strong></p>
			</div>
		<?php endif; ?>

		<div class="lh-admin-grid">
			<div class="lh-stat-card">
				<span>Veröffentlichte Seiten</span>
				<strong><?php echo esc_html( (string) $pages_count ); ?></strong>
			</div>
			<div class="lh-stat-card">
				<span>Erfasste Anfragen (Leads)</span>
				<strong><?php echo esc_html( (string) $leads_count ); ?></strong>
			</div>
			<div class="lh-stat-card">
				<span>Startseiten-ID</span>
				<strong><?php echo esc_html( $front_id ? '#' . $front_id : '—' ); ?></strong>
			</div>
		</div>

		<div class="lh-admin-card">
			<h2>Datenbank-Synchronisation</h2>
			<p>
				<strong>Sicherer Sync:</strong> Ergänzt nur fehlende Seiten, Menüs oder leere Felder – bestehende Anpassungen bleiben erhalten.<br>
				<strong>Vollständiger Reset:</strong> Setzt alle Texte und Standardeinstellungen auf den exakten Stand von <code>new-site.md</code> zurück.
			</p>
			<form method="post" class="lh-admin-actions">
				<?php wp_nonce_field( 'lingohouse_seeder_verify' ); ?>
				<button type="submit" name="lingohouse_seeder_action" value="sync" class="button button-primary button-large">
					Sicher synchronisieren (Fehlende Felder ergänzen)
				</button>
				<button type="submit" name="lingohouse_seeder_action" value="reset" class="button button-secondary button-large" onclick="return confirm('Alle Startseiten-Texte und Theme-Optionen auf die Standardwerte aus new-site.md zurücksetzen?');">
					Standardwerte vollständig wiederherstellen
				</button>
			</form>
		</div>
	</div>
	<?php
}
