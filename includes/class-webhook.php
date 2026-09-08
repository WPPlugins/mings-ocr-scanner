<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Webhook {

	public static function send($scan_id, $scan, $webhook_url = '', $token = '') {

		if (empty($webhook_url)) {
			return false;
		}

		// USE CENTRAL JSON BUILDER
		$payload = JSON::build_payload($scan);

		$response = wp_remote_post($webhook_url, [
		    'headers' => [
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
            ],
			'body' => JSON::encode($payload),
			'timeout' => 15
		]);

		if (is_wp_error($response)) {
			Database::update_webhook_status($scan_id, 'failed');
			return false;
		}

		$code = wp_remote_retrieve_response_code($response);

		if ($code >= 200 && $code < 300) {
			Database::update_webhook_status($scan_id, 'sent');
			return true;
		}

		Database::update_webhook_status($scan_id, 'failed');
		return false;
	}

    /**
     * Build structured webhook payload
     */
    public static function build_payload($scan_id, $data) {

        return [
            'event' => 'smart_ocr.completed',
            'scan_id' => $scan_id,
            'timestamp' => current_time('mysql'),

            'file' => [
                'filename' => $data['filename'] ?? '',
                'image_path' => $data['image_path'] ?? ''
            ],

            'ocr' => [
                'raw_text' => $data['raw_text'] ?? '',
                'confidence' => $data['confidence'] ?? 0,
                'language' => $data['language'] ?? 'eng',
                'processing_time' => $data['processing_time'] ?? 0
            ],

            'fields' => [
                'field_1' => $data['field_1'] ?? '',
                'field_2' => $data['field_2'] ?? '',
                'field_3' => $data['field_3'] ?? '',
                'field_4' => $data['field_4'] ?? '',
                'field_5' => $data['field_5'] ?? '',
                'field_6' => $data['field_6'] ?? '',
            ],

            'status' => 'completed'
        ];
    }
}