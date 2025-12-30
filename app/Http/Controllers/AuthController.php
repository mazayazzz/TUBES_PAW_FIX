<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // INI KUNCI: cuma return view, TIDAK redirect
        return view('auth.login');
    }

    public function login(Request $request)
{
    // 1. Validasi input
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Coba login
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();   // user yg baru login

        // --- DEBUG SEMENTARA: cek di layar apa nilai role-nya ---
        // dd($user->role, $user);   // <- aktifkan kalau mau cek
        // --------------------------------------------------------

        // 3. CEK ROLE
        if (strtolower($user->role) === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // 4. Selain admin dianggap customer
        return redirect()->route('customer.dashboard');
    }

    // 5. Kalau gagal login
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
}


    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    // Validasi input
    $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'min:6', 'confirmed'],
        'role'     => ['required', 'in:admin,customer'],  // Validasi role
    ]);

    // Membuat user baru dengan role yang dipilih
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => $request->role,  // Mengambil role dari form
    ]);

    // Login user setelah registrasi
    Auth::login($user);

    // Setelah login, redirect ke dashboard sesuai dengan role
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
