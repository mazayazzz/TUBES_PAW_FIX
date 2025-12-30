<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;      // ✅ WAJIB
use App\Models\Film;              // ✅ WAJIB jika pakai Film::...

class CustomerFilmController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'lagi_tayang');
        $films = Film::where('status', $status)->get();

        return view('customer.film.index', compact('films', 'status'));
    }
}
