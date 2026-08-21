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

        return url('media/' . ltrim($path, '/'));
    }
}
