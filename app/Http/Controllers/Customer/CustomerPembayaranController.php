<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\DetailTiket;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CustomerPembayaranController extends Controller
{
    public function show($id)
    {
        // Ambil data detail tiket dan pembayaran berdasarkan id_pemesanan
        $pemesanan = DetailTiket::with(['jadwal', 'lokasi', 'film'])->findOrFail($id);
        $total_harga = $pemesanan->jumlah_tiket * $pemesanan->jadwal->film->harga_tiket;
        
        // Jika customer sudah pernah melakukan pembayaran sebelumnya
        $pembayaran = Pembayaran::where('id_detail_tiket', $id)->first();

        return view('customer.pembayaran.index', compact('pemesanan', 'total_harga', 'pembayaran'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'id_detail_tiket' => 'required|exists:detail_tiket,id',
        'metode' => 'required',
        'nama_pembayar' => 'required|string|max:255',
        'bukti' => 'required|image|mimes:jpeg,png,jpg,gif',
    ]);

    $path = $request->file('bukti')->store('bukti_pembayaran', 'public');

    Pembayaran::updateOrCreate(
        ['id_detail_tiket' => $validated['id_detail_tiket']],
        [
            'id_user' => auth()->id(),
            'nama_pembayar' => $validated['nama_pembayar'],
            'total_harga' => $request->total_harga,
            'metode_pembayaran' => $validated['metode'],
            'tanggal_pembayaran' => now(),
            'bukti_pembayaran' => $path
        ]
    );

    return redirect()
        ->route('customer.pembayaran.show', $validated['id_detail_tiket'])
        ->with('success', 'Pembayaran berhasil');
}

}
