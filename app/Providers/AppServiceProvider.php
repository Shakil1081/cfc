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

        // Site has no Tailwind: use Bootstrap-style pagination markup (styled in public/css/cfclub.css)
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Load Global Settings Helper
        $helperPath = app_path('Helpers/settings_helper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }
}
