<?php
/**
 * Plugin Name: AJAX Contact Form
 * Description: A premium, dynamic AJAX-powered contact form with CRUD functionality.
 * Version: 1.0.1
 * Author: Antigravity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define Plugin Constants
define( 'AJAX_FORM_PATH', plugin_dir_path( __FILE__ ) );
define( 'AJAX_FORM_URL', plugin_dir_url( __FILE__ ) );

// Include Logic Files
require_once AJAX_FORM_PATH . 'includes/db-manager.php';
require_once AJAX_FORM_PATH . 'includes/shortcode.php';
require_once AJAX_FORM_PATH . 'includes/ajax-handlers.php';

// 1. Create Database Table on Activation
register_activation_hook( __FILE__, 'ajax_form_create_table' );

// 2. Register Shortcode
add_shortcode( 'ajax_form', 'ajax_form_render_shortcode' );

// 3. Enqueue Assets
function ajax_form_enqueue_assets() {
	wp_enqueue_style( 'ajax-form-style', AJAX_FORM_URL . 'style.css' );
	wp_enqueue_script( 'ajax-form-script', AJAX_FORM_URL . 'script.js', array( 'jquery' ), '1.0.1', true );

	wp_localize_script( 'ajax-form-script', 'ajax_form_obj', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'ajax-form-nonce' )
	) );
}

// 4. AJAX Handlers
add_action( 'wp_ajax_ajax_form_save', 'ajax_form_handle_save' );
add_action( 'wp_ajax_nopriv_ajax_form_save', 'ajax_form_handle_save' );

add_action( 'wp_ajax_ajax_form_fetch', 'ajax_form_handle_fetch' );
add_action( 'wp_ajax_nopriv_ajax_form_fetch', 'ajax_form_handle_fetch' );

add_action( 'wp_ajax_ajax_form_delete', 'ajax_form_handle_delete' );
add_action( 'wp_ajax_nopriv_ajax_form_delete', 'ajax_form_handle_delete' );
