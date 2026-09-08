<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Plugin
{
    private static $instance = null;

    public static function instance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        $this->load_files();

        register_activation_hook(
            SMART_OCR_FILE,
            ['SmartOCR\\Activator', 'activate']
        );

        register_deactivation_hook(
            SMART_OCR_FILE,
            ['SmartOCR\\Deactivator', 'deactivate']
        );

        add_action('plugins_loaded', [$this, 'init']);
		
		// export history to csv file
        add_action('admin_post_smart_ocr_export', [$this, 'export_csv']);
    }

    private function load_files()
    {
        require_once SMART_OCR_PATH . 'includes/class-loader.php';
        require_once SMART_OCR_PATH . 'includes/class-activator.php';
        require_once SMART_OCR_PATH . 'includes/class-deactivator.php';
        require_once SMART_OCR_PATH . 'includes/class-database.php';
        require_once SMART_OCR_PATH . 'includes/class-admin.php';
        require_once SMART_OCR_PATH . 'includes/class-ajax.php';
        require_once SMART_OCR_PATH . 'includes/class-rest.php';
        require_once SMART_OCR_PATH . 'includes/class-shortcode.php';
        require_once SMART_OCR_PATH . 'includes/class-webhook.php';
        require_once SMART_OCR_PATH . 'includes/class-json.php';
        require_once SMART_OCR_PATH . 'includes/class-settings.php';
    }

    public function init()
    {
        Loader::instance();
    }
	
	public function export_csv() {

		check_admin_referer('export_csv');
		
		$original_errors = error_reporting();
		$original_display_errors = ini_get('display_errors');
		
		// Prevent PHP warnings from breaking CSV output
		error_reporting(0);
		ini_set('display_errors', 0);

		$search = isset($_POST['s'])
			? sanitize_text_field(wp_unslash($_POST['s']))
			: '';

		$results = Database::get_scans_for_export($search);

		if (empty($results)) {
			wp_die('No data found');
		}

		$filename = 'export' . wp_date('YmdHis') . '.csv';

		header('Content-Type: text/csv');
		header("Content-Disposition: attachment; filename=\"{$filename}\"");

		$output = fopen('php://output', 'w');

		fputcsv($output, array_keys($results[0]));

		foreach ($results as $row) {
			fputcsv($output, $row);
		}

		fclose($output);
		
		error_reporting($original_errors);
		if ($original_display_errors !== false) {
			ini_set('display_errors', $original_display_errors);
		}
		exit;
	}
	
}