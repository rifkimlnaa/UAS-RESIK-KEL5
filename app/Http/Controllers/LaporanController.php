<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // --- HALAMAN UTAMA WARGA ---
    public function index()
    {
        $laporans = Laporan::latest()->get();
        return view('warga.lapor', compact('laporans'));
    }

    // --- PROSES KIRIM LAPORAN WARGA ---
    public function store(Request $request)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'jenis_sampah' => 'required',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'latitude' => 'required',
            'longitude' => 'required',
            'alamat_lokasi' => 'required|string',
        ]);

        $user = User::where('role', 'warga')->first();
        $path = $request->file('foto')->store('sampah', 'public');

        Laporan::create([
            'user_id' => auth()->id() ?? ($user->id ?? 1),
            'judul_laporan' => $request->judul_laporan,
            'jenis_sampah' => $request->jenis_sampah,
            'deskripsi' => $request->deskripsi,
            'foto' => $path,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat_lokasi' => $request->alamat_lokasi,
            'status' => 'menunggu'
        ]);

        return redirect()->route('warga.dashboard')->with('success', 'Laporan Anda berhasil dikirim!');
    }

    // --- UPVOTE LAPORAN ---
    public function upvote($id)
    {
        $laporan = Laporan::findOrFail($id);
        $user = User::where('role', 'warga')->first();
        $activeUserId = auth()->id() ?? ($user->id ?? 1);

        if ($laporan->upvotes()->where('user_id', $activeUserId)->exists()) {
            $laporan->upvotes()->detach($activeUserId);
        } else {
            $laporan->upvotes()->attach($activeUserId);
        }

        return redirect()->back();
    }

    // --- UPDATE LAPORAN WARGA ---
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $laporan = Laporan::findOrFail($id);
        $data = [
            'judul_laporan' => $request->judul_laporan,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('foto')) {
            if ($laporan->foto) {
                Storage::disk('public')->delete($laporan->foto);
            }
            $data['foto'] = $request->file('foto')->store('sampah', 'public');
        }

        $laporan->update($data);
        return redirect()->back()->with('success', 'Laporan Anda berhasil diperbarui!');
    }

    // --- HAPUS LAPORAN ---
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);

        if ($laporan->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus laporan ini!');
        }

        $laporan->delete();

        return redirect()->back()->with('success', 'Laporan berhasil dihapus!');
    }


    // =========================================================================
    // MENU NAVIGASI & LOGIKA KHUSUS PETUGAS
    // =========================================================================

    // 1. Dashboard Utama Petugas (Urut Upvote Tertinggi untuk Skala Prioritas)
    public function petugasDashboard()
    {
        $laporans = Laporan::withCount('upvotes')
            ->orderBy('upvotes_count', 'desc')
            ->get();

        return view('petugas.dashboard', compact('laporans'));
    }

    // 2. Menu Tugas Hari Ini
    public function petugasTugas()
    {
        $tugas = Laporan::latest()->get();
        return view('petugas.tugas', compact('tugas'));
    }

    // 3. Menu Peta Laporan
    public function petugasPeta()
    {
        $laporans = Laporan::all();
        return view('petugas.peta', compact('laporans'));
    }

    // 4. Menu Profil Petugas
    public function petugasProfil()
    {
        $petugas = Auth::user();
        return view('petugas.profil', compact('petugas'));
    }

    // 5. Update Status Laporan + Fitur Reward Poin Gamifikasi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,proses,selesai',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => $request->status]);

        if ($request->status === 'selesai') {
            $warga = User::find($laporan->user_id);
            if ($warga) {
                $warga->increment('poin', 50);
            }
        }

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

        public function show($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('petugas.detail', compact('laporan'));
    }

    public function showAdmin($id)
    {
        // Mengambil data laporan berdasarkan ID
        $laporan = \App\Models\Laporan::findOrFail($id);

        // SESUAIKAN: Tambahkan .laporan di tengah agar mengarah ke folder admin/laporan/
        return view('admin.laporan.detail', compact('laporan'));
    }


}