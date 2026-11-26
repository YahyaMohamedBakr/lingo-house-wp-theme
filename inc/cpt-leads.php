<?php
/**
 * Custom Post Type: Anfragen / Leads (lh_lead)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Count unread leads for the admin sidebar badge.
 *
 * @return int
 */
function lingohouse_get_unread_leads_count() {
	global $wpdb;
	$count = $wpdb->get_var(
		"SELECT COUNT(p.ID)
		 FROM {$wpdb->posts} p
		 INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
		 WHERE p.post_type = 'lh_lead'
		 AND p.post_status = 'publish'
		 AND pm.meta_key = '_lh_status'
		 AND pm.meta_value = 'new'"
	);
	return (int) $count;
}

/**
 * Register lh_lead Custom Post Type.
 */
function lingohouse_register_leads_cpt() {
	$unread = lingohouse_get_unread_leads_count();
	$badge  = $unread > 0
		? sprintf( ' <span class="update-plugins count-%1$d"><span class="plugin-count">%1$d</span></span>', $unread )
		: '';

	register_post_type( 'lh_lead', array(
		'labels'          => array(
			'name'               => __( 'Anfragen (Leads)', 'lingohouse' ),
			'singular_name'      => __( 'Anfrage', 'lingohouse' ),
			'menu_name'          => __( 'Anfragen', 'lingohouse' ) . $badge,
			'all_items'          => __( 'Alle Anfragen', 'lingohouse' ),
			'view_item'          => __( 'Anfrage ansehen', 'lingohouse' ),
			'edit_item'          => __( 'Anfrage-Details', 'lingohouse' ),
			'search_items'       => __( 'Anfragen durchsuchen', 'lingohouse' ),
			'not_found'          => __( 'Noch keine Anfragen eingegangen.', 'lingohouse' ),
			'not_found_in_trash' => __( 'Papierkorb ist leer.', 'lingohouse' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 26,
		'menu_icon'       => 'dashicons-email-alt2',
		'capability_type' => 'post',
		'capabilities'    => array(
			'create_posts' => 'do_not_allow',
		),
		'map_meta_cap'    => true,
		'supports'        => array( 'title' ),
	) );
}
add_action( 'init', 'lingohouse_register_leads_cpt' );

/**
 * Custom admin table columns for Leads Inbox.
 */
add_filter( 'manage_lh_lead_posts_columns', function ( $columns ) {
	return array(
		'cb'           => '<input type="checkbox" />',
		'lh_status'    => __( 'Status', 'lingohouse' ),
		'lh_source'    => __( 'Quelle', 'lingohouse' ),
		'lh_name'      => __( 'Name / Kontakt', 'lingohouse' ),
		'lh_company'   => __( 'Unternehmen', 'lingohouse' ),
		'lh_roi'       => __( 'ROI-Rechner Kontext', 'lingohouse' ),
		'lh_mail_sent' => __( 'E-Mail-Status', 'lingohouse' ),
		'date'         => __( 'Eingegangen am', 'lingohouse' ),
	);
} );

add_action( 'manage_lh_lead_posts_custom_column', function ( $column, $post_id ) {
	switch ( $column ) {
		case 'lh_status':
			$status = get_post_meta( $post_id, '_lh_status', true );
			if ( 'new' === $status ) {
				echo '<span class="lh-lead-badge lh-lead-badge--new">' . esc_html__( 'Neu', 'lingohouse' ) . '</span>';
			} else {
				echo '<span class="lh-lead-badge lh-lead-badge--read">' . esc_html__( 'Gelesen', 'lingohouse' ) . '</span>';
			}
			break;

		case 'lh_source':
			$source = get_post_meta( $post_id, '_lh_source', true );
			$label  = ( 'hero_email' === $source ) ? 'Hero E-Mail' : 'Termin-Formular';
			echo '<span class="lh-lead-source">' . esc_html( $label ) . '</span>';
			break;

		case 'lh_name':
			$name    = get_post_meta( $post_id, '_lh_name', true );
			$contact = get_post_meta( $post_id, '_lh_contact', true );
			$email   = get_post_meta( $post_id, '_lh_email', true );
			$display = $name ? $name : ( $email ? $email : get_the_title( $post_id ) );
			echo '<strong><a href="' . esc_url( get_edit_post_link( $post_id ) ) . '">' . esc_html( $display ) . '</a></strong>';
			if ( $contact ) {
				echo '<br><span class="description">' . esc_html( $contact ) . '</span>';
			} elseif ( $email && $name ) {
				echo '<br><span class="description">' . esc_html( $email ) . '</span>';
			}
			break;

		case 'lh_company':
			$company = get_post_meta( $post_id, '_lh_company', true );
			echo esc_html( $company ? $company : '—' );
			break;

		case 'lh_roi':
			$ftes = get_post_meta( $post_id, '_lh_roi_ftes', true );
			$mode = get_post_meta( $post_id, '_lh_roi_mode', true );
			if ( $ftes || $mode ) {
				echo esc_html( trim( ( $ftes ? $ftes . ' FTEs' : '' ) . ( $mode ? ' · ' . $mode : '' ) ) );
			} else {
				echo '—';
			}
			break;

		case 'lh_mail_sent':
			$sent = get_post_meta( $post_id, '_lh_mail_sent', true );
			if ( '1' === (string) $sent ) {
				echo '<span style="color:#047857;font-weight:600;">&#10003; ' . esc_html__( 'Gesendet', 'lingohouse' ) . '</span>';
			} else {
				echo '<span style="color:#b45309;font-weight:600;">' . esc_html__( 'Nur in DB', 'lingohouse' ) . '</span>';
			}
			break;
	}
}, 10, 2 );

/**
 * Add structured Details Metabox and automatically mark lead as read when opened.
 */
add_action( 'add_meta_boxes_lh_lead', function ( $post ) {
	if ( current_user_can( 'edit_post', $post->ID ) && 'new' === get_post_meta( $post->ID, '_lh_status', true ) ) {
		update_post_meta( $post->ID, '_lh_status', 'read' );
	}

	add_meta_box(
		'lh_lead_details_box',
		__( 'Anfrage-Details & DSGVO-Nachweis', 'lingohouse' ),
		'lingohouse_render_lead_metabox',
		'lh_lead',
		'normal',
		'high'
	);
} );

/**
 * Render Lead Detail Metabox.
 *
 * @param WP_Post $post Current post object.
 */
function lingohouse_render_lead_metabox( $post ) {
	$fields = array(
		__( 'Quelle', 'lingohouse' )                 => ( 'hero_email' === get_post_meta( $post->ID, '_lh_source', true ) ) ? 'Hero E-Mail CTA' : 'Terminbuchung Formular-Alternative',
		__( 'Name', 'lingohouse' )                   => get_post_meta( $post->ID, '_lh_name', true ),
		__( 'Unternehmen', 'lingohouse' )            => get_post_meta( $post->ID, '_lh_company', true ),
		__( 'Telefon / E-Mail', 'lingohouse' )       => get_post_meta( $post->ID, '_lh_contact', true ),
		__( 'Hero E-Mail-Adresse', 'lingohouse' )    => get_post_meta( $post->ID, '_lh_email', true ),
		__( 'Gewählte Teamgröße (FTEs)', 'lingohouse' ) => get_post_meta( $post->ID, '_lh_roi_ftes', true ),
		__( 'Gewählte Betriebszeit', 'lingohouse' )  => get_post_meta( $post->ID, '_lh_roi_mode', true ),
		__( 'DSGVO-Einwilligung', 'lingohouse' )     => get_post_meta( $post->ID, '_lh_consent_time', true ),
		__( 'Benachrichtigung', 'lingohouse' )       => ( '1' === (string) get_post_meta( $post->ID, '_lh_mail_sent', true ) ) ? 'E-Mail erfolgreich zugestellt' : 'In Datenbank gespeichert (SMTP prüfen)',
	);

	echo '<table class="lh-lead-meta-table"><tbody>';
	foreach ( $fields as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ? $value : '—' ) . '</td></tr>';
	}
	echo '</tbody></table>';
}
