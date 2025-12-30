<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\DetailTiketController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Untuk tugas ini API tidak terlalu penting, tapi kalau kamu butuh
| endpoint sederhana, bisa pakai route di bawah.
| Pastikan controllernya di namespace Admin.
*/

// Contoh route API untuk Film
Route::get('/films', [FilmController::class, 'index']);
Route::get('/films/{id}', [FilmController::class, 'show']);

// Contoh route API untuk Pemesanan
Route::get('/detail-tiket', [DetailTiketController::class, 'index']);
Route::get('/detail-tiket/{id}', [DetailTiketController::class, 'show']);
Route::post('/detail-tiket', [DetailTiketController::class, 'store']);


// API lain bisa ditambah kalau memang dibutuhkan
