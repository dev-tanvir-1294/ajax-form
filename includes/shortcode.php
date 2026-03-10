<?php
/**
 * Shortcode Rendering for AJAX Contact Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ajax_form_render_shortcode() {
	ob_start();
	?>
	<div class="ajax-form-container">
		<h1 id="formTitle">Connect with Us</h1>
		<p class="subtitle">Fill out the form below and we'll get back to you shortly.</p>

		<form id="contactForm">
			<input type="hidden" id="contactId" name="id" />
			<div class="form-group">
				<label for="name">Full Name</label>
				<input type="text" id="name" name="name" placeholder="John Doe" required />
			</div>

			<div class="form-group">
				<label for="email">Email Address</label>
				<input type="email" id="email" name="email" placeholder="john@example.com" required />
			</div>

			<div class="form-group">
				<label for="age">Your Age</label>
				<input type="number" id="age" name="age" placeholder="e.g. 25" required />
			</div>

			<button type="submit" id="submitBtn">
				<span>Send Message</span>
				<div class="loader"></div>
			</button>

			<button type="button" id="showDataBtn" class="btn-secondary">
				<span>Show All Data</span>
			</button>

			<div id="status"></div>
		</form>

		<div id="dataContainer" class="data-container">
			<div class="data-header">
				<h2>Submissions</h2>
				<button id="closeDataBtn" class="close-btn">&times;</button>
			</div>
			<div class="search-box">
				<input type="text" id="searchInput" placeholder="Search by name, email, or ID..." />
			</div>
			<div id="dataList" class="data-list"></div>
		</div>
	</div>
	<?php
	ajax_form_enqueue_assets();
	return ob_get_clean();
}
