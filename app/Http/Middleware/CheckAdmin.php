<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = strtolower(trim(Auth::user()->role));

        if ($role !== 'admin') {
            // Jika bukan admin, arahkan ke dashboard customer
            return redirect()->route('customer.dashboard');
        }

        return $next($request);
    }
}
