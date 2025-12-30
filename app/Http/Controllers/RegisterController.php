<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');  // Menampilkan form registrasi
    }

    public function register(Request $request)
{
    // Validasi inputan dari form registrasi
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|confirmed|min:8',
        'role' => 'required|string|in:admin,customer', // Validasi role
    ]);

    // Menyimpan user baru dengan role yang dipilih
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => $request->role,  // Menggunakan role yang dipilih
    ]);

    // Melakukan login otomatis setelah registrasi
    Auth::login($user);

    // Mengarahkan user ke dashboard sesuai role
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');  // Dashboard Admin
    }

    return redirect()->route('customer.dashboard');  // Dashboard Customer
}

}
