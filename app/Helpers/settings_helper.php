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
