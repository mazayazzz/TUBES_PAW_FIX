<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Ke mana user guest diarahkan kalau belum login.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Kalau request bukan JSON, arahkan ke route login
        return $request->expectsJson() ? null : route('login');
    }
}
