<?php
/**
 * AJAX Handlers for AJAX Contact Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Add or Update entry
function ajax_form_handle_save() {
	check_ajax_referer( 'ajax-form-nonce', 'security' );

	global $wpdb;
	$table_name = $wpdb->prefix . 'ajax_form_contacts';

	$id    = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
	$name  = sanitize_text_field( $_POST['name'] );
	$email = sanitize_email( $_POST['email'] );
	$age   = intval( $_POST['age'] );

	if ( $id > 0 ) {
		// Update
		$result = $wpdb->update(
			$table_name,
			array( 'name' => $name, 'email' => $email, 'age' => $age ),
			array( 'id' => $id )
		);
	} else {
		// Insert
		$result = $wpdb->insert(
			$table_name,
			array( 'name' => $name, 'email' => $email, 'age' => $age )
		);
	}

	if ( $result !== false ) {
		echo "success";
	} else {
		echo "Error saving data.";
	}
	wp_die();
}

// Fetch entries
function ajax_form_handle_fetch() {
	check_ajax_referer( 'ajax-form-nonce', 'security' );

	global $wpdb;
	$table_name = $wpdb->prefix . 'ajax_form_contacts';
	$search     = isset( $_GET['search'] ) ? sanitize_text_field( $_GET['search'] ) : '';

	$query = "SELECT * FROM $table_name";
	if ( ! empty( $search ) ) {
		$query .= $wpdb->prepare( " WHERE name LIKE %s OR email LIKE %s OR id = %d", '%' . $search . '%', '%' . $search . '%', intval( $search ) );
	}
	$query .= " ORDER BY created_at DESC";

	$results = $wpdb->get_results( $query );

	if ( empty( $results ) ) {
		echo '<p class="no-data">No results found.</p>';
		wp_die();
	}

	foreach ( $results as $row ) {
		?>
		<div class="data-item">
			<div class="item-info">
				<span class="item-id">#<?php echo esc_html( $row->id ); ?></span>
				<div class="item-details">
					<strong><?php echo esc_html( $row->name ); ?></strong>
					<span><?php echo esc_html( $row->email ); ?> • <?php echo esc_html( $row->age ); ?> years old</span>
				</div>
			</div>
			<div class="item-actions">
				<button class="edit-btn" 
						data-id="<?php echo $row->id; ?>" 
						data-name="<?php echo esc_attr( $row->name ); ?>" 
						data-email="<?php echo esc_attr( $row->email ); ?>" 
						data-age="<?php echo $row->age; ?>">
					Edit
				</button>
				<button class="delete-btn" data-id="<?php echo $row->id; ?>">Delete</button>
			</div>
		</div>
		<?php
	}
	wp_die();
}

// Delete entry
function ajax_form_handle_delete() {
	check_ajax_referer( 'ajax-form-nonce', 'security' );

	global $wpdb;
	$table_name = $wpdb->prefix . 'ajax_form_contacts';
	$id         = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;

	if ( $id > 0 ) {
		$result = $wpdb->delete( $table_name, array( 'id' => $id ) );
		if ( $result ) {
			echo "success";
		} else {
			echo "Error deleting data.";
		}
	}
	wp_die();
}
