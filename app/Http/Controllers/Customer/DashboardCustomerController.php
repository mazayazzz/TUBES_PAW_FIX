<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class DashboardCustomerController extends Controller
{
    public function index()
    {
        // Mengambil semua film dari database
        $films = Film::where('status', 'lagi_tayang')->get();

        // Mengirimkan data film ke view dashboard customer
        return view('dashboard.customer', compact('films')); // Mengirimkan data film ke dashboard
    }
}
