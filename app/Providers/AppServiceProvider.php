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
        // Di sini biasanya untuk binding service ke container (opsional).
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // Di sini biasanya untuk konfigurasi awal aplikasi (opsional).
    }
}
