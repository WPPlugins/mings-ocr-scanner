<?php
/**
 * Plugin Name: Ming's OCR Scanner
 * Plugin URI: 
 * Description: Scan documents using tesseract.min.js or server side tesseract, extract text, convert to structured JSON, save to WordPress or send to a webhook. No third party API is used in this plugin. Your data is safe, not shared with anyone else. Your data got its own privacy. For best privacy, create a localhost WordPress website inside your company's intranet or your home computer, install this plugin and use it to do OCR scan.
 * Version: 1.0.4
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: v20202020
 * License: GPL v2 or later
 * Text Domain: mings-ocr-scanner
 */

defined('ABSPATH') || exit;

define('SMART_OCR_VERSION', '1.0.2');
define('SMART_OCR_FILE', __FILE__);
define('SMART_OCR_PATH', plugin_dir_path(__FILE__));
define('SMART_OCR_URL', plugin_dir_url(__FILE__));

require_once SMART_OCR_PATH . 'includes/class-plugin.php';

SmartOCR\Plugin::instance();