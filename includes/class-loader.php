<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Loader
{
    private static $instance;

    public static function instance()
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        Admin::instance();
        Ajax::instance();
        REST::instance();
        Shortcode::instance();
		Settings::init();
    }
}