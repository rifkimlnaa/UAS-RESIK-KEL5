<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class PetugasTugasController extends Controller
{
    public function index()
    {
        // Mengambil data laporan terbaru langsung dari database
        $tugasHariIni = Laporan::latest()->get();

        // Mengirimkan data dengan jaminan variabel bernama $tugasHariIni
        return view('petugas.tugas', compact('tugasHariIni'));
    }
}