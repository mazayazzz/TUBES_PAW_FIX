<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailTiket;

class PembayaranController extends Controller
{
    public function index()
    {
        // Ambil hanya tiket yang sudah dibayar
        $pembayaran = DetailTiket::with(['user', 'film'])
            ->where('status_tiket', 'paid')
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function show($id)
    {
        $pembayaran = DetailTiket::with(['user', 'film'])
            ->findOrFail($id);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }
}
