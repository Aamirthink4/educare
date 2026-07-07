<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($column, $default = null)
    {
        static $settings;

        if (!$settings) {
            $settings = Setting::first();
        }

        return $settings?->$column ?? $default;
    }
}
