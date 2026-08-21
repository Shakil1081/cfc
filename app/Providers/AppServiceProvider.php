<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Load Global Settings Helper
        $helperPath = app_path('Helpers/settings_helper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }
}
