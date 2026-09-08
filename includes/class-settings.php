<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Settings {

    public static function init() {
        add_action('admin_init', [__CLASS__, 'register']);
    }

    public static function register() {

		register_setting(
			'smart_ocr_settings_group',
			'smart_ocr_webhook_url',
			[
				'sanitize_callback' => 'esc_url_raw',
			]
		);

        add_settings_section(
            'smart_ocr_main',
            'Smart OCR Settings',
            null,
            'smart-ocr-settings'
        );

        add_settings_field(
            'smart_ocr_webhook_url',
            'Webhook URL',
            [__CLASS__, 'webhook_field'],
            'smart-ocr-settings',
            'smart_ocr_main'
        );
    }

    public static function webhook_field() {

        $value = get_option('smart_ocr_webhook_url', '');

        echo '<input type="text" style="width:100%" name="smart_ocr_webhook_url" value="' . esc_attr($value) . '" />';
        echo '<p class="description">Webhook endpoint to receive OCR JSON payloads.</p>';
    }
}