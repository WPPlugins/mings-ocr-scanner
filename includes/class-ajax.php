<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Ajax {

    public static function instance() {
        return new self();
    }

    public function __construct() {
        add_action('wp_ajax_smart_ocr_save', [$this, 'save']);
		add_action('wp_ajax_smart_ocr_test_webhook', [$this, 'test_webhook']);
		add_action('wp_ajax_smart_ocr_get_scan', [$this, 'get_scan']);
		add_action('wp_ajax_smart_ocr_retry_webhook', [$this, 'retry_webhook']);
		
		//section 2: manual save for API
		add_action('wp_ajax_smart_ocr_save_for_api', [$this, 'save_for_api']);
		add_action('wp_ajax_smart_ocr_get_scan_for_api', [$this, 'get_scan_for_api']);
		add_action('wp_ajax_smart_ocr_retry_webhook_for_api', [$this, 'retry_webhook_for_api']);
    }

	public function save() {

		check_ajax_referer('smart_ocr_nonce', 'nonce');

		$data = [
			'filename' => sanitize_text_field($_POST['filename'] ?? ''),
			'image_path' => '',
			'raw_text' => sanitize_textarea_field($_POST['raw_text'] ?? ''),
			'confidence' => floatval($_POST['confidence'] ?? 0),
			'language' => sanitize_text_field($_POST['language'] ?? 'eng'),
			'processing_time' => intval($_POST['processing_time'] ?? 0),

			'field_1' => sanitize_text_field($_POST['field_1'] ?? ''),
			'field_2' => sanitize_text_field($_POST['field_2'] ?? ''),
			'field_3' => sanitize_text_field($_POST['field_3'] ?? ''),
			'field_4' => sanitize_text_field($_POST['field_4'] ?? ''),
			'field_5' => sanitize_text_field($_POST['field_5'] ?? ''),
			'field_6' => sanitize_text_field($_POST['field_6'] ?? ''),
		];

		// 1. Save to DB
		$id = Database::insert_scan($data);

		// 2. Mark as pending
		Database::update_webhook_status($id, 'pending');

		// 3. Get webhook URL (we will add settings later)
		$webhook_url = get_option('smart_ocr_webhook_url', '');
		
		$token = get_option('smart_ocr_webhook_bearer_token', '');

		// 4. Send webhook immediately
		if (!empty($webhook_url)) {
			Webhook::send($id, $data, $webhook_url, $token);
		}

		wp_send_json_success([
			'id' => $id,
			'status' => 'saved_and_dispatched'
		]);
	}
		
	public function test_webhook() {

		check_ajax_referer('smart_ocr_settings_nonce', 'nonce');

		$url = get_option('smart_ocr_webhook_url', '');
		
		$token = get_option('smart_ocr_webhook_bearer_token', '');

		if (empty($url)) {
			wp_send_json_error(['message' => 'Webhook URL not set']);
		}

		$payload = [
			'event' => 'smart_ocr.test',
			'message' => 'This is a test webhook from Smart OCR',
			'time' => current_time('mysql')
		];

		$response = wp_remote_post($url, [
		    'headers' => [
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
            ],
			'body' => wp_json_encode($payload)
		]);

		if (is_wp_error($response)) {
			wp_send_json_error(['message' => $response->get_error_message()]);
		}

		wp_send_json_success([
			'message' => 'Webhook sent',
			'response_code' => wp_remote_retrieve_response_code($response)
		]);
	}
	
	public function get_scan() {
		check_ajax_referer('smart_ocr_nonce', 'nonce');

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		$id = intval($_POST['id']);

		$scan = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM {$table} WHERE id=%d", $id),
			ARRAY_A
		);

		wp_send_json_success($scan);
	}
   
	public function retry_webhook() {

		check_ajax_referer('smart_ocr_nonce', 'nonce');

		$id = intval($_POST['id']);

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		$scan = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM {$table} WHERE id=%d", $id),
			ARRAY_A
		);

		if (!$scan) {
			wp_send_json_error(['message' => 'Not found']);
		}

		$url = get_option('smart_ocr_webhook_url', '');

        $token = get_option('smart_ocr_webhook_bearer_token', '');

		if (empty($url)) {
			wp_send_json_error(['message' => 'Webhook not set']);
		}

		// CLEAN STRUCTURE NOW
		$result = \SmartOCR\Webhook::send($id, $scan, $url, $token);

		wp_send_json_success([
			'status' => $result ? 'sent' : 'failed'
		]);
	}
	
	
	//section 2: manual save for API
	public function save_for_api() {

		check_ajax_referer('smart_ocr_nonce', 'nonce');

		$data = [
			'filename' => sanitize_text_field($_POST['filename'] ?? ''),
			'image_path' => '',
			'raw_text' => sanitize_textarea_field($_POST['raw_text'] ?? ''),
			'confidence' => floatval($_POST['confidence'] ?? 0),
			'language' => sanitize_text_field($_POST['language'] ?? 'eng'),
			'processing_time' => intval($_POST['processing_time'] ?? 0),

			'field_1' => sanitize_text_field($_POST['field_1'] ?? ''),
			'field_2' => sanitize_text_field($_POST['field_2'] ?? ''),
			'field_3' => sanitize_text_field($_POST['field_3'] ?? ''),
			'field_4' => sanitize_text_field($_POST['field_4'] ?? ''),
			'field_5' => sanitize_text_field($_POST['field_5'] ?? ''),
			'field_6' => sanitize_text_field($_POST['field_6'] ?? ''),
		];

		// 1. Save to DB
		$id = Database::insert_scan($data);

		// 2. Mark as pending
		Database::update_webhook_status($id, 'pending');

		// 3. Get webhook URL (we will add settings later)
		$webhook_url = get_option('smart_ocr_webhook_url', '');
		
		$token = get_option('smart_ocr_webhook_bearer_token', '');

		// 4. Send webhook immediately
		if (!empty($webhook_url)) {
			Webhook::send($id, $data, $webhook_url, $token);
		}

		wp_send_json_success([
			'id' => $id,
			'status' => 'saved_and_dispatched'
		]);
	}
	
	public function get_scan_for_api() {

		check_ajax_referer('smart_ocr_nonce', 'nonce');

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		$id = intval($_POST['id']);

		$scan = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM {$table} WHERE id=%d", $id),
			ARRAY_A
		);

		wp_send_json_success($scan);
	}
	
	public function retry_webhook_for_api() {

		check_ajax_referer('smart_ocr_nonce', 'nonce');

		$id = intval($_POST['id']);

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		$scan = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM {$table} WHERE id=%d", $id),
			ARRAY_A
		);

		if (!$scan) {
			wp_send_json_error(['message' => 'Not found']);
		}

		$url = get_option('smart_ocr_webhook_url', '');
		
		$token = get_option('smart_ocr_webhook_bearer_token', '');

		if (empty($url)) {
			wp_send_json_error(['message' => 'Webhook not set']);
		}

		// CLEAN STRUCTURE NOW
		$result = \SmartOCR\Webhook::send($id, $scan, $url, $token);

		wp_send_json_success([
			'status' => $result ? 'sent' : 'failed'
		]);
	}
	
}