<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Laporan;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalWarga = User::where('role', 'warga')->count();
        $totalLaporan = Laporan::count();
        $laporans = Laporan::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalPetugas', 'totalWarga', 'totalLaporan', 'laporans'));
    }

        public function indexPetugas()
    {
        // Pastikan mengambil seluruh kolom pengguna yang memiliki role petugas
        $petugas = \App\Models\User::where('role', 'petugas')->latest()->get();
        return view('admin.petugas', compact('petugas'));
    }

        // 1. Menampilkan halaman form edit
    public function editPetugas($id)
    {
        $petugas = \App\Models\User::findOrFail($id);
        return view('admin.edit_petugas', compact('petugas')); // Pastikan Anda membuat file view ini jika belum ada
    }

    // 2. Memproses pembaruan data ke database
    public function updatePetugas(Request $request, $id)
    {
        $petugas = \App\Models\User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        ]);

        $petugas->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.petugas')->with('success', 'Data petugas berhasil diperbarui.');
    }

    // 3. Memproses penghapusan data
    public function destroyPetugas($id)
    {
        $petugas = \App\Models\User::findOrFail($id);
        $petugas->delete();

        return redirect()->back()->with('success', 'Akun petugas berhasil dihapus.');
    }

        // 1. Menampilkan halaman form tambah warga
    public function createWarga()
    {
        return view('admin.warga.tambah_warga');
    }

    // 2. Menyimpan data warga baru ke database
    public function storeWarga(Request $request)
    {
        // Validasi input form
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Simpan data dengan role 'warga'
        \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'warga', // Memastikan user yang dibuat adalah warga
        ]);

        return redirect()->route('admin.warga')->with('success', 'Akun warga berhasil ditambahkan!');
    }
}
