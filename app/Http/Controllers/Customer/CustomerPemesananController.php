<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Lokasi;
use App\Models\DetailTiket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerPemesananController extends Controller
{
    // Halaman pemesanan film
    public function show($id_film)
    {
        $film = Film::findOrFail($id_film);
        $jadwals = Jadwal::where('id_film', $id_film)->get();
        $lokasis = Lokasi::all();

        return view('customer.pemesanan.create', compact('film', 'jadwals', 'lokasis'));
    }

    // Simpan pemesanan + generate tiket
    public function store(Request $request)
    {
        $request->validate([
            'id_film'       => 'required|exists:film,id_film',
            'id_jadwal'     => 'required|exists:jadwal,id_jadwal',
            'id_lokasi'     => 'required|exists:lokasi,id_lokasi',
            'jumlah_tiket'  => 'required|integer|min:1',
        ]);

        // ✅ GENERATE KODE TIKET (UNTUK QR CODE)
        $kodeTiket = 'TKT-' . strtoupper(Str::random(10));

        $detailTiket = DetailTiket::create([
            'id_user'       => auth()->id(),
            'id_film'       => $request->id_film,
            'id_jadwal'     => $request->id_jadwal,
            'id_lokasi'     => $request->id_lokasi,
            'jumlah_tiket'  => $request->jumlah_tiket,
            'total_harga'   => $totalHarga = Film::find($request->id_film)->harga_tiket * $request->jumlah_tiket, 
            'kode_tiket'    => $kodeTiket,
        ]);

        // 🔁 Redirect ke halaman pembayaran
        return redirect()->route('customer.pembayaran.show', $detailTiket->id);
    }

    // Halaman pembayaran
    public function showPayment($id)
    {
        $pemesanan = DetailTiket::with('film')->findOrFail($id);

        $total_harga = $pemesanan->jumlah_tiket * $pemesanan->film->harga_tiket;

        return view('customer.pembayaran.index', compact('pemesanan', 'total_harga'));
    }

    // Simpan pembayaran
    public function storePayment(Request $request)
    {
        $request->validate([
            'id_detail_tiket' => 'required|exists:detail_tiket,id_detail_tiket',
            'metode'          => 'required|string',
        ]);

        return redirect()->route('customer.tiket.index')
            ->with('success', 'Pembayaran berhasil, tiket siap digunakan');
    }
}
