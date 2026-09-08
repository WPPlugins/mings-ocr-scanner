<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class REST {

    public static function instance() {
        return new self();
    }

    public function __construct() {
        add_action('rest_api_init', [$this, 'routes']);
		add_action('rest_api_init', [$this, 'routesAutoScan']);
    }

    public function routes() {

        register_rest_route('smart-ocr/v1', '/scan', [
            'methods'  => 'POST',
            'callback' => [$this, 'scan_image'],
            'permission_callback' => [$this, 'auth']
        ]);

        register_rest_route('smart-ocr/v1', '/scan/(?P<id>\d+)', [
            'methods'  => 'GET',
            'callback' => [$this, 'get_scan'],
            'permission_callback' => [$this, 'auth']
        ]);
    }

    /**
     * Simple token auth (upgrade later to OAuth/JWT)
     */
    public function auth($request) {
		$nonce = $request->get_header('X-WP-Nonce');

		if (!wp_verify_nonce($nonce, 'wp_rest')) {
			return false;
		}

		return current_user_can('manage_options');
	
        //$token = $request->get_header('x-smart-ocr-token');

        //$saved = get_option('smart_ocr_api_token', '');
        //error_log("token: " . $token . ", saved: " . $saved);
        //return !empty($saved) && hash_equals($saved, $token);
    }
	
	public function scan_image($request) {

		$files = $request->get_file_params();

		if (empty($files['file'])) {
			return new \WP_Error('no_file', 'No file uploaded', ['status' => 400]);
		}

		$file = $files['file'];

		require_once ABSPATH . 'wp-admin/includes/file.php';

		$uploaded = wp_handle_upload($file, ['test_form' => false]);

		if (isset($uploaded['error'])) {
			return new \WP_Error('upload_error', $uploaded['error'], ['status' => 500]);
		}

		// ---- OCR PLACEHOLDER (server-side fallback optional)
		// In real production: frontend OCR OR Python service
		$raw_text = file_get_contents($uploaded['file']);

		// fake fallback (since OCR is usually JS side in your design)
		$raw_text = 'OCR processed via Smart OCR API';

		$fields = [
			'field_1' => '',
			'field_2' => '',
			'field_3' => '',
			'field_4' => '',
			'field_5' => '',
			'field_6' => ''
		];

		$scan_id = Database::insert_scan([
			'filename' => basename($uploaded['file']),
			'image_path' => $uploaded['url'],
			'raw_text' => $raw_text,
			'confidence' => 0,
			'language' => 'eng',
			'processing_time' => 0,
			'webhook_status' => 'pending',
			...$fields
		]);

		$scan = $this->get_scan_by_id($scan_id);

		return JSON::build_payload($scan);
	}
	
	public function get_scan($request) {

		$id = intval($request['id']);

		$scan = $this->get_scan_by_id($id);

		if (!$scan) {
			return new \WP_Error('not_found', 'Scan not found', ['status' => 404]);
		}

		return JSON::build_payload($scan);
	}
	
	private function get_scan_by_id($id) {

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		return $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM {$table} WHERE id=%d", $id),
			ARRAY_A
		);
	}
	
	//for auto Scan
	public function routesAutoScan() {
		register_rest_route('smart-ocr-autoscan/v1', '/scan', [
			'methods' => 'POST',
			'callback' => [$this, 'ocr_scan_image'],
			'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            },
		]);			
	}
	
	public function ocr_scan_image($request) {

		$files = $request->get_file_params();

		if (empty($files['file'])) {
			return new WP_REST_Response([
				"error" => "No file uploaded"
			], 400);
		}

		$file = $files['file'];
		$tmp  = $file['tmp_name'];

		// Run OCR (Tesseract): tesseract image.jpg stdout -l eng
		//English: eng, Chinese simplified: chi_sim, Chinese traditional: chi_tra, French: fra, Spanish: spa
		$output = [];
		exec("tesseract --psm 6 " . escapeshellarg($tmp) . " stdout 2>&1", $output);

		return rest_ensure_response([
			"text" => implode("\n", $output)
		]);
	}
	



}