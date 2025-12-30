<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // Menampilkan halaman profil customer
        $user = Auth::user();
        return view('customer.profile.index');
    }

    public function edit()
    {
        // Menampilkan halaman edit profil customer
        $user = Auth::user();
        return view('customer.profile.edit');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // Update data pengguna
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();
        $user->profile->save();

        return redirect()->route('customer.profile.index')->with('success', 'Profile updated successfully');
    }
}