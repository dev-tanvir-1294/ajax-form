<?php
/**
 * Database Management for AJAX Contact Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ajax_form_create_table() {
	global $wpdb;
	$table_name      = $wpdb->prefix . 'ajax_form_contacts';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		name varchar(255) NOT NULL,
		email varchar(255) NOT NULL,
		age tinyint(3) NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id)
	) $charset_collate;";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}
