<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Deactivator {

    public static function deactivate() {

        // Optional cleanup tasks (DO NOT delete data unless user wants uninstall)

        // 1. Clear scheduled cron jobs (if you add background processing later)
        $timestamp = wp_next_scheduled('smart_ocr_cron_hook');
        if ($timestamp) {
            wp_unschedule_event($timestamp, 'smart_ocr_cron_hook');
        }

        // 2. Clear temporary caches (future use)
        delete_transient('smart_ocr_cache');

        // NOTE:
        // We do NOT delete database tables here.
        // That belongs in uninstall.php only.
    }
}