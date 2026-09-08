<?php
/**
 * Plugin Name: Ming's OCR Scanner
 * Plugin URI: 
 * Description: Scan documents using tesseract.min.js or server side tesseract, extract text, convert to structured JSON, save to WordPress or send to a webhook.
 * Version: 1.0.1
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: v20202020
 * License: GPL v2 or later
 * Text Domain: mings-ocr-scanner
 */

defined('ABSPATH') || exit;

define('SMART_OCR_VERSION', '1.0.1');
define('SMART_OCR_FILE', __FILE__);
define('SMART_OCR_PATH', plugin_dir_path(__FILE__));
define('SMART_OCR_URL', plugin_dir_url(__FILE__));

require_once SMART_OCR_PATH . 'includes/class-plugin.php';

SmartOCR\Plugin::instance();