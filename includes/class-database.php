<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Database {

    /**
     * Install or upgrade database table
     */
    public static function install() {

        global $wpdb;

        $table_name = $wpdb->prefix . 'smart_ocr';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (

            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

            filename VARCHAR(255) NOT NULL,
            image_path TEXT NULL,

            raw_text LONGTEXT NULL,
            json_data LONGTEXT NULL,

            confidence FLOAT DEFAULT 0,
            language VARCHAR(20) DEFAULT 'eng',
            processing_time INT DEFAULT 0,

            webhook_status VARCHAR(20) DEFAULT 'pending',

            field_1 VARCHAR(255) DEFAULT '',
            field_2 VARCHAR(255) DEFAULT '',
            field_3 VARCHAR(255) DEFAULT '',
            field_4 VARCHAR(255) DEFAULT '',
            field_5 VARCHAR(255) DEFAULT '',
            field_6 VARCHAR(255) DEFAULT '',

            created_at DATETIME NOT NULL,

            PRIMARY KEY  (id)

        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta($sql);

        self::maybe_add_version();
    }

    /**
     * Store plugin version for future migrations
     */
    private static function maybe_add_version() {

        $installed_version = get_option('smart_ocr_db_version');

        if ($installed_version !== SMART_OCR_VERSION) {
            update_option('smart_ocr_db_version', SMART_OCR_VERSION);
        }
    }

    /**
     * Insert a scan record
     */
    public static function insert_scan($data) {

        global $wpdb;

        $table_name = $wpdb->prefix . 'smart_ocr';

        $wpdb->insert(
            $table_name,
            [
                'filename'         => $data['filename'] ?? '',
                'image_path'       => $data['image_path'] ?? '',
                'raw_text'         => $data['raw_text'] ?? '',
                'json_data'        => isset($data['json_data']) ? wp_json_encode($data['json_data']) : null,
                'confidence'       => $data['confidence'] ?? 0,
                'language'         => $data['language'] ?? 'eng',
                'processing_time'  => $data['processing_time'] ?? 0,
                'webhook_status'   => $data['webhook_status'] ?? 'pending',

                'field_1' => $data['field_1'] ?? '',
                'field_2' => $data['field_2'] ?? '',
                'field_3' => $data['field_3'] ?? '',
                'field_4' => $data['field_4'] ?? '',
                'field_5' => $data['field_5'] ?? '',
                'field_6' => $data['field_6'] ?? '',

                'created_at' => current_time('mysql')
            ],
            [
                '%s','%s','%s','%s',
                '%f','%s','%d','%s',
                '%s','%s','%s','%s','%s','%s',
                '%s'
            ]
        );

        return $wpdb->insert_id;
    }

    /**
     * Get latest scans
     */
    public static function get_scans($limit = 20) {

        global $wpdb;

        $table_name = $wpdb->prefix . 'smart_ocr';

        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table_name} ORDER BY id DESC LIMIT %d",
                $limit
            ),
            ARRAY_A
        );
    }

    /**
     * Update webhook status
     */
    public static function update_webhook_status($id, $status) {

        global $wpdb;

        $table_name = $wpdb->prefix . 'smart_ocr';

        return $wpdb->update(
            $table_name,
            [ 'webhook_status' => $status ],
            [ 'id' => $id ],
            [ '%s' ],
            [ '%d' ]
        );
    }
	
	public static function get_scans_paginated($limit = 20, $offset = 0, $search = '') {

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		$where = "WHERE 1=1";

		if (!empty($search)) {
			$like = '%' . $wpdb->esc_like($search) . '%';
			$where .= $wpdb->prepare(
				" AND (filename LIKE %s OR field_1 LIKE %s OR field_2 LIKE %s OR field_3 LIKE %s OR field_4 LIKE %s OR field_5 LIKE %s OR field_6 LIKE %s)",
				$like, $like, $like, $like, $like, $like, $like
			);
		}

		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table}
				 {$where}
				 ORDER BY id DESC
				 LIMIT %d OFFSET %d",
				$limit,
				$offset
			),
			ARRAY_A
		);
	}
	
	public static function get_scans_count($search = '') {
		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		if ($search !== '') {

			$like = '%' . $wpdb->esc_like($search) . '%';

			return (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*)
					 FROM $table
					 WHERE filename LIKE %s
						OR field_1 LIKE %s
						OR field_2 LIKE %s
						OR field_3 LIKE %s
						OR field_4 LIKE %s
						OR field_5 LIKE %s
						OR field_6 LIKE %s",
					$like, $like, $like, $like, $like, $like, $like
				)
			);

		}

		return (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
	}
	
	public static function get_scans_for_export($search = '') {

		global $wpdb;

		$table = $wpdb->prefix . 'smart_ocr';

		$where = "WHERE 1=1";

		if (!empty($search)) {
			$like = '%' . $wpdb->esc_like($search) . '%';
			$where .= $wpdb->prepare(
				" AND (filename LIKE %s OR field_1 LIKE %s OR field_2 LIKE %s OR field_3 LIKE %s OR field_4 LIKE %s OR field_5 LIKE %s OR field_6 LIKE %s)",
				$like, $like, $like, $like, $like, $like, $like
			);
		}

		return $results = $wpdb->get_results(
			"SELECT * FROM {$table}
			 {$where}
			 ORDER BY id ASC",
			ARRAY_A
		);
		
		/*if (!empty($results)) {
			$filename = 'export' . date('YmdHis') . '.csv';
			header('Content-Type: text/csv');
			header("Content-Disposition: attachment; filename=\"{$filename}\"");

			$output = fopen('php://output', 'w');

			// Write column headers
			fputcsv($output, array_keys($results[0]));

			// Write data rows
			foreach ($results as $row) {
				fputcsv($output, $row);
			}

			fclose($output);
			exit;
		}*/
	}
	
}