<?php
/**
 * Custom Post Type: Anfragen / Leads (lh_lead) for 9-Field Consultation Form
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
add_action( 'init', function () {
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
} );

/**
 * Custom admin table columns for Leads Inbox.
 */
add_filter( 'manage_lh_lead_posts_columns', function () {
	return array(
		'cb'           => '<input type="checkbox" />',
		'lh_status'    => __( 'Status', 'lingohouse' ),
		'lh_name'      => __( 'Name & Unternehmen', 'lingohouse' ),
		'lh_branch'    => __( 'Branche', 'lingohouse' ),
		'lh_tickets'   => __( 'Tickets / Monat', 'lingohouse' ),
		'lh_channels'  => __( 'Kanäle & Sprachen', 'lingohouse' ),
		'lh_contact'   => __( 'E-Mail & Telefon', 'lingohouse' ),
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

		case 'lh_name':
			$name    = get_post_meta( $post_id, '_lh_name', true );
			$company = get_post_meta( $post_id, '_lh_company', true );
			$display = $name ? $name : get_the_title( $post_id );
			echo '<strong><a href="' . esc_url( get_edit_post_link( $post_id ) ) . '">' . esc_html( $display ) . '</a></strong>';
			if ( $company ) {
				echo '<br><span class="description">' . esc_html( $company ) . '</span>';
			}
			break;

		case 'lh_branch':
			$branch = get_post_meta( $post_id, '_lh_branch', true );
			echo esc_html( $branch ? $branch : '—' );
			break;

		case 'lh_tickets':
			$tickets = get_post_meta( $post_id, '_lh_tickets', true );
			echo esc_html( $tickets ? $tickets : '—' );
			break;

		case 'lh_channels':
			$channels  = get_post_meta( $post_id, '_lh_channels', true );
			$languages = get_post_meta( $post_id, '_lh_languages', true );
			$parts     = array_filter( array( $channels, $languages ) );
			echo esc_html( ! empty( $parts ) ? implode( ' · ', $parts ) : '—' );
			break;

		case 'lh_contact':
			$email = get_post_meta( $post_id, '_lh_email', true );
			$phone = get_post_meta( $post_id, '_lh_phone', true );
			if ( $email ) {
				echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			}
			if ( $phone ) {
				echo ( $email ? '<br>' : '' ) . esc_html( $phone );
			}
			if ( ! $email && ! $phone ) {
				echo '—';
			}
			break;

		case 'lh_mail_sent':
			$sent = get_post_meta( $post_id, '_lh_mail_sent', true );
			if ( '1' === (string) $sent ) {
				echo '<span style="color:#1D5FA7;font-weight:600;">&#10003; ' . esc_html__( 'Gesendet', 'lingohouse' ) . '</span>';
			} else {
				echo '<span style="color:#0B2A4A;font-weight:600;">' . esc_html__( 'In DB gespeichert', 'lingohouse' ) . '</span>';
			}
			break;
	}
}, 10, 2 );

/**
 * Add structured Details Metabox and mark lead as read when opened.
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
		__( '1. Name', 'lingohouse' )                         => get_post_meta( $post->ID, '_lh_name', true ),
		__( '2. Unternehmen', 'lingohouse' )                  => get_post_meta( $post->ID, '_lh_company', true ),
		__( '3. Branche', 'lingohouse' )                      => get_post_meta( $post->ID, '_lh_branch', true ),
		__( '4. Tickets pro Monat (ca.)', 'lingohouse' )      => get_post_meta( $post->ID, '_lh_tickets', true ),
		__( '5. Gewünschte Sprachen', 'lingohouse' )          => get_post_meta( $post->ID, '_lh_languages', true ),
		__( '6. Kanäle', 'lingohouse' )                       => get_post_meta( $post->ID, '_lh_channels', true ),
		__( '7. Helpdesk-System', 'lingohouse' )              => get_post_meta( $post->ID, '_lh_helpdesk', true ),
		__( '8. E-Mail', 'lingohouse' )                       => get_post_meta( $post->ID, '_lh_email', true ),
		__( '9. Telefon', 'lingohouse' )                      => get_post_meta( $post->ID, '_lh_phone', true ),
		__( 'Rechner-Kontext (falls genutzt)', 'lingohouse' ) => get_post_meta( $post->ID, '_lh_calc_context', true ),
		__( 'DSGVO-Einwilligung', 'lingohouse' )              => get_post_meta( $post->ID, '_lh_consent_time', true ),
		__( 'E-Mail-Benachrichtigung', 'lingohouse' )         => ( '1' === (string) get_post_meta( $post->ID, '_lh_mail_sent', true ) ) ? 'Erfolgreich zugestellt' : 'In Datenbank gespeichert',
	);

	echo '<table class="lh-lead-meta-table"><tbody>';
	foreach ( $fields as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ? $value : '—' ) . '</td></tr>';
	}
	echo '</tbody></table>';
}
