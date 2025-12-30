<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        // Mengambil data film dari database
        $film = Film::all();

        // Menampilkan data film ke halaman index.blade.php
        return view('admin.film.index', compact('film'));
    }

    public function create()
    {
        // Menampilkan form untuk menambah film baru
        return view('admin.film.form');
    }

    public function store(Request $request)
    {
        // Validasi input dari admin
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'durasi'  => 'required|integer|min:1',
            'genre'   => 'required|string|max:100',
            'rating'  => 'required|numeric|min:0|max:10',
            'harga_tiket' => 'required|numeric|min:0', // Validasi harga tiket
            'poster'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // Validasi gambar
            'trailer_link' => 'nullable|url',
        ]);

        // Cek jika ada file gambar yang diupload
        if ($request->hasFile('poster')) {
            $image = $request->file('poster');
            $imageName = $image->getClientOriginalName(); // Mendapatkan nama asli file
            $image->move(public_path('images'), $imageName); // Menyimpan gambar di public/images
            $validated['poster'] = 'images/' . $imageName; // Menyimpan path gambar di database
        } else {
            $validated['poster'] = 'images/no-poster.jpg'; // Jika tidak ada gambar, simpan default
        }

        // Menyimpan film baru ke database
        Film::create($validated);

        // Redirect ke halaman daftar film dengan pesan sukses
        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Film berhasil ditambahkan');
    }

    public function show(Film $film)
    {
        // Menampilkan detail film pada halaman show.blade.php
        return view('admin.film.show', compact('film'));
    }

    public function edit(Film $film)
    {
        // Menampilkan form untuk mengedit film
        return view('admin.film.form', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        // Validasi input dari admin
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'durasi'  => 'required|integer|min:1',
            'genre'   => 'required|string|max:100',
            'rating'  => 'required|numeric|min:0|max:10',
            'harga_tiket' => 'required|numeric|min:0', // Validasi harga tiket
            'poster'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // Validasi gambar
            'trailer_link' => 'nullable|url',
            'status' => 'required|string|max:255',
        ]);

        // Cek jika ada file gambar yang diupload
        if ($request->hasFile('poster')) {
            // Hapus gambar lama jika ada
            if (file_exists(public_path($film->poster)) && $film->poster != 'images/no-poster.jpg') {
                unlink(public_path($film->poster));
            }

            // Upload gambar baru
            $image = $request->file('poster');
            $imageName = $image->getClientOriginalName(); // Mendapatkan nama asli file
            $image->move(public_path('images'), $imageName); // Menyimpan gambar di public/images
            $validated['poster'] = 'images/' . $imageName; // Menyimpan path gambar di database
        }

        // Update data film
        $film->update($validated);

        // Redirect ke halaman daftar film dengan pesan sukses
        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Film berhasil diperbarui');
    }

    public function destroy(Film $film)
    {
        // Hapus gambar terkait jika ada
        if (file_exists(public_path($film->poster)) && $film->poster != 'images/no-poster.jpg') {
            unlink(public_path($film->poster));
        }

        // Hapus film dari database
        $film->delete();

        // Redirect ke halaman daftar film dengan pesan sukses
        return redirect()
            ->route('admin.film.index')
            ->with('success', 'Film berhasil dihapus');
    }
}
