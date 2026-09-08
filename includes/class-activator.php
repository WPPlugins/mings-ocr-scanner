<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Activator {

    public static function activate() {

        // 1. Create / upgrade database tables
        Database::install();

        // 2. Create API token (only once)
        if (!get_option('smart_ocr_api_token')) {
            update_option('smart_ocr_api_token', wp_generate_password(32, false));
        }

        // 3. Default webhook URL
        if (!get_option('smart_ocr_webhook_url')) {
            add_option('smart_ocr_webhook_url', '');
        }
    }
}