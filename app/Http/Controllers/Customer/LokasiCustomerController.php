<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;

class LokasiCustomerController extends Controller
{
    public function index()
    {
        // Mengambil semua data lokasi dari database
        $lokasi = Lokasi::all();

        // Mengirimkan data lokasi ke view
        return view('customer.lokasi.index', compact('lokasi'));
    }
}
