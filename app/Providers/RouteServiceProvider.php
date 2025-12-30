<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Setelah login, kalau pakai RouteServiceProvider::HOME
     * bisa diarahkan ke dashboard customer (opsional).
     */
    public const HOME = '/dashboard/customer';

    /**
     * Daftarkan semua route aplikasi.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Route web (pakai session, view, csrf, dll)
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Route API (kalau dipakai)
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
