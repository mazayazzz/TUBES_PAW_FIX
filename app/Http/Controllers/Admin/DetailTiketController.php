<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailTiket;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class DetailTiketController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi detail tiket + relasi yang diperlukan
        $detailTikets = DetailTiket::with([
            'user',
            'jadwal.film',   // film lewat jadwal
            'lokasi'
        ])->latest()->get();

        return view('admin.detail-tiket.index', compact('detailTikets'));
    }

    public function create()
    {
        $users   = User::orderBy('name')->get();
        $jadwals = Jadwal::with('film')->orderBy('waktu_pemutaran')->get();
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.detail-tiket.form', compact('users', 'jadwals', 'lokasis'));
    }

    public function store(Request $request)
    {
        // SESUAIKAN nama tabel di exists: jika tabel Anda singular (film/jadwal/lokasi), pakai itu.
        $validated = $request->validate([
            'id_user'      => ['required', 'exists:users,id'],
            'id_jadwal'    => ['required', 'exists:jadwal,id_jadwal'],
            'id_lokasi'    => ['required', 'exists:lokasi,id_lokasi'],
            'jumlah_tiket' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        DetailTiket::create($validated);

        return redirect()
            ->route('admin.detail-tiket.index')
            ->with('success', 'Detail tiket berhasil disimpan.');
    }

    public function show($id)
    {
        $detailTiket = DetailTiket::with([
            'user',
            'jadwal.film',
            'lokasi'
        ])->findOrFail($id);

        return view('admin.detail-tiket.show', compact('detailTiket'));
    }

    public function edit($id)
    {
        $detailTiket = DetailTiket::findOrFail($id);

        $users   = User::orderBy('name')->get();
        $jadwals = Jadwal::with('film')->orderBy('waktu_pemutaran')->get();
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.detail-tiket.form', compact('detailTiket', 'users', 'jadwals', 'lokasis'));
    }

    public function update(Request $request, $id)
    {
        $detailTiket = DetailTiket::findOrFail($id);

        $validated = $request->validate([
            'id_user'      => ['required', 'exists:users,id'],
            'id_jadwal'    => ['required', 'exists:jadwal,id_jadwal'],
            'id_lokasi'    => ['required', 'exists:lokasi,id_lokasi'],
            'jumlah_tiket' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $detailTiket->update($validated);

        return redirect()
            ->route('admin.detail-tiket.index')
            ->with('success', 'Detail tiket berhasil diupdate.');
    }

    public function destroy($id)
    {
        $detailTiket = DetailTiket::findOrFail($id);
        $detailTiket->delete();

        return redirect()
            ->route('admin.detail-tiket.index')
            ->with('success', 'Detail tiket berhasil dihapus.');
    }
}
