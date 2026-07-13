<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah total berdasarkan role dan tabel masing-masing
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalWarga = User::where('role', 'warga')->count();
        $totalLaporan = Laporan::count(); // Sesuaikan nama model laporan Anda

        // Mengambil 5 aktivitas laporan terbaru untuk tabel bawah
        $laporans = Laporan::latest()->take(5)->get();

        // Ganti baris return lama Anda menjadi seperti ini
        return view('admin.index', compact('totalPetugas', 'totalWarga', 'totalLaporan', 'laporans'));
    }
}