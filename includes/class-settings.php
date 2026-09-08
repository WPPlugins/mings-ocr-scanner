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

		register_setting(
			'smart_ocr_settings_group',
			'smart_ocr_webhook_bearer_token',
			[
				'sanitize_callback' => 'sanitize_text_field',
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
		
		add_settings_field(
            'smart_ocr_webhook_bearer_token',
            'Webhook Bearer Token',
            [__CLASS__, 'webhook_field_token'],
            'smart-ocr-settings',
            'smart_ocr_main'
        );
    }

    public static function webhook_field() {
        $value = get_option('smart_ocr_webhook_url', '');

        echo '<input type="text" style="width:100%" name="smart_ocr_webhook_url" value="' . esc_attr($value) . '" />';
        echo '<p class="description">Webhook endpoint to receive OCR JSON payloads.</p><br/><br/>';		
    }
	
	public static function webhook_field_token() {
		$value2 = get_option('smart_ocr_webhook_bearer_token', '');		
		
		echo '<input type="text" style="width:100%" name="smart_ocr_webhook_bearer_token" value="' . esc_attr($value2) . '" />';
        echo '<p class="description">Webhook bearer token sent to endpoint to receive OCR JSON payloads.</p>';
    }
}