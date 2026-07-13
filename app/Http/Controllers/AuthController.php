<?php

namespace App\Http\Controllers; // Perbaikan di bagian ini (menggunakan \)

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman form pendaftaran
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses data pendaftaran warga baru
    public function register(Request $request)
    {
        // Validasi input data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Menyimpan data warga ke database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'warga',
        ]);

        // Otomatis membuat user langsung masuk setelah mendaftar
        Auth::login($user);

        // Alihkan halaman kembali ke beranda warga dengan pesan sukses
        return redirect('/')->with('success', 'Akun Anda berhasil didaftarkan!');
    }

        // Menampilkan halaman login
    public function showLogin(Request $request)
    {
        return view('auth.login');
    }

    // Memproses autentikasi pengguna
    public function login(Request $request)
{
    // 1. Validasi input form
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Proses pencocokan email & password ke database
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // 3. Pengalihan otomatis berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard'); // Menggunakan URL langsung agar aman
        } elseif ($user->role === 'petugas') {
            return redirect()->intended('/petugas/dashboard');
        }

        return redirect()->intended('/'); // Warga diarahkan ke halaman utama/lapor
    }

    // Jika gagal, kembalikan teks eror ke halaman login
    return back()->withErrors([
        'email' => 'Alamat email atau kata sandi yang Anda masukkan salah.',
    ])->onlyInput('email');
}
        public function logout(\Illuminate\Http\Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar sistem.');
    }
}