<?php

namespace App\Http\Controllers;

use App\Models\Laporan; // Pastikan Model Laporan Anda sudah ada
use Illuminate\Http\Request;

class AdminLaporanController extends Controller
{
    public function index()
    {
        // Mengambil semua data laporan terbaru dari database
        $laporans = Laporan::latest()->get();

        // Mengirim data ke halaman view admin
        return view('admin.laporan.index', compact('laporans'));
    }
}