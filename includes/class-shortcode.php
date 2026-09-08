<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Shortcode {

    public static function instance() {
        return new self();
    }

    public function __construct() {

        // Register shortcode (optional future UI embedding)
        add_shortcode('smart_ocr_upload', [$this, 'upload_shortcode']);
    }

    public function upload_shortcode($atts) {

        ob_start();
        ?>

        <div class="smart-ocr-shortcode">
            <p>Smart OCR is available in admin panel.</p>
        </div>

        <?php
        return ob_get_clean();
    }
}