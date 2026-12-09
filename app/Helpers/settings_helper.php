<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Retrieve site setting value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('storage_asset')) {
    /**
     * Return safe public media URL for uploaded files (works across all hosting environments)
     *
     * @param string|null $path
     * @return string|null
     */
    function storage_asset(?string $path)
    {
        if (empty($path)) {
            return null;
        }

        // Built-in images shipped with the site (e.g. images/events/winter-picnic.png)
        if (str_starts_with(ltrim($path, '/'), 'images/')) {
            return asset(ltrim($path, '/'));
        }

        return url('media/' . ltrim($path, '/'));
    }
}

if (!function_exists('bn_num')) {
    /** English digits → Bangla digits: "12/05/2026" → "১২/০৫/২০২৬". */
    function bn_num($value): string
    {
        return strtr((string) $value, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    }
}
