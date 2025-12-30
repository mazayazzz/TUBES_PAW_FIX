<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Controller ADMIN (namespace Admin)
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\DetailTiketController;
use App\Http\Controllers\Customer\DashboardCustomerController;
use App\Http\Controllers\Customer\CustomerFilmController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\LokasiCustomerController;
use App\Http\Controllers\Customer\CustomerPemesananController;
use App\Http\Controllers\Customer\CustomerPembayaranController;
use App\Http\Controllers\Customer\MyTicketController;


/*
|-------------------------------------------------------------------------- 
| DASHBOARD CUSTOMER
|-------------------------------------------------------------------------- 
*/

Route::middleware('auth')->group(function () {

    // Dashboard Customer
    Route::get('/dashboard/customer', [DashboardCustomerController::class, 'index'])
        ->name('customer.dashboard');

    Route::prefix('dashboard/customer')->name('customer.')->group(function () {

        // Profile
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Lokasi
        Route::get('/lokasi', [LokasiCustomerController::class, 'index'])->name('lokasi.index');

        // Film list
        Route::get('/films', [CustomerFilmController::class, 'index'])->name('film.index');

        // Pemesanan (Detail Tiket)
        Route::get('/film/{id_film}/detail-tiket', [CustomerPemesananController::class, 'show'])
            ->name('customer.pemesanan.create');

        Route::post('/detail-tiket/store', [CustomerPemesananController::class, 'store'])
            ->name('customer.pemesanan.store');

        // Pembayaran
        Route::get('/pembayaran/{id}', [\App\Http\Controllers\Customer\CustomerPembayaranController::class, 'show'])
            ->name('pembayaran.show');

        Route::post('/pembayaran/store', [\App\Http\Controllers\Customer\CustomerPembayaranController::class, 'store'])
            ->name('pembayaran.store');

        // Tiket Saya
        Route::get('/tiket-saya', [MyTicketController::class, 'index'])->name('tiket.index');
        Route::get('/tiket-saya/{id}', [MyTicketController::class, 'show'])->name('tiket.show');
    });


    // Sukses
    Route::view('/pembayaran-sukses', 'customer.pembayaran.sukses')->name('customer.pembayaran.sukses');
});


/*
|-------------------------------------------------------------------------- 
| HALAMAN LOGIN & REGISTER
|-------------------------------------------------------------------------- 
*/
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|-------------------------------------------------------------------------- 
| DASHBOARD ADMIN
|-------------------------------------------------------------------------- 
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('admin.dashboard');

    // Admin only routes (CRUD) with admin middleware
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('film', FilmController::class);
        Route::resource('pelanggan', CustomerController::class);
        Route::resource('jadwal', JadwalController::class);
        Route::resource('lokasi', LokasiController::class);
        Route::resource('detail-tiket', DetailTiketController::class);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/customer', [CustomerController::class, 'index'])
        ->name('admin.customer.index');
});

        Route::get('/film/{id_film}/jadwal', [JadwalController::class, 'indexPerFilm'])->name('film.jadwal');
    });
});
