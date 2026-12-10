<?php

namespace App\Providers;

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
        // Zona horaria de la pizzeria (APP_TIMEZONE en el .env)
        $timezone = config('yeyos.timezone');
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
    }
}
