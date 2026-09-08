<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class JSON {

    /**
     * Convert DB row into standardized Smart OCR payload
     */
    public static function build_payload(array $scan) {

        return [
            'event' => 'smart_ocr.completed',

            'scan' => [
                'id' => (int) ($scan['id'] ?? 0),
                'filename' => $scan['filename'] ?? '',
                'image_path' => $scan['image_path'] ?? '',
                'created_at' => $scan['created_at'] ?? '',
            ],

            'ocr' => [
                'raw_text' => $scan['raw_text'] ?? '',
                'confidence' => (float) ($scan['confidence'] ?? 0),
                'language' => $scan['language'] ?? 'eng',
                'processing_time' => (int) ($scan['processing_time'] ?? 0),
            ],

            'fields' => [
                'field_1' => $scan['field_1'] ?? '',
                'field_2' => $scan['field_2'] ?? '',
                'field_3' => $scan['field_3'] ?? '',
                'field_4' => $scan['field_4'] ?? '',
                'field_5' => $scan['field_5'] ?? '',
                'field_6' => $scan['field_6'] ?? '',
            ],

            'status' => $scan['webhook_status'] ?? 'pending',
        ];
    }

    /**
     * Encode safely for database storage
     */
    public static function encode($data) {
        return wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Decode safely from database
     */
    public static function decode($json) {
        return json_decode($json, true);
    }
}