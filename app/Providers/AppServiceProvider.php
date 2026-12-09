<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Defined here rather than in routes/web.php: with a route cache
        // (php artisan optimize) the routes file isn't loaded at runtime.
        if (! defined('DEFAULT_VERSION')) {
            define('DEFAULT_VERSION', 'main');
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
