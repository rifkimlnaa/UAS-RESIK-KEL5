<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman form login kustom Anda
    public function showLoginForm()
    {
        return view('auth.login'); // Sesuaikan dengan nama file blade login Anda
    }

    // Memproses data email dan password
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Otomatis mengalihkan halaman berdasarkan role user
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->intended('admin/dashboard');
            } elseif ($user->role === 'petugas') {
                return redirect()->intended('petugas/dashboard');
            }

            return redirect()->intended('warga/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
}