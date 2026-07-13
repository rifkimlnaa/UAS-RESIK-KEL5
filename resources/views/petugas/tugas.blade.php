@php
    // Jika variabel tidak dikirim dari rute, kita ambil datanya langsung di sini
    if (!isset($tugasHariIni)) {
        $tugasHariIni = \App\Models\Laporan::latest()->get();
    }
@endphp
@extends('petugas.layout')

@section('content')
<div class="p-6 bg-slate-50 min-h-screen">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Daftar Tugas Hari Ini</h1>
        <p class="text-slate-500 text-sm">Kelola dan update status penanganan laporan sampah di bawah ini.</p>
    </div>

    <div class="space-y-4">
        @forelse($tugasHariIni as $item)
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between transition hover:shadow-md">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold border border-emerald-100">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div>
                        <a href="{{ route('petugas.detail', $item->id) }}" class="font-bold text-slate-800 text-base hover:text-emerald-600 transition">
                            {{ $item->judul ?? $item->judul_laporan ?? 'Laporan Tanpa Judul' }}
                        </a>
                        <p class="text-slate-400 text-xs mt-1">
                            <i class="fa-solid fa-map-marker-alt mr-1"></i> Lokasi: {{ $item->lokasi ?? 'Banyumas' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <form action="{{ route('laporan.status', $item->id) }}" method="POST" class="flex items-center space-x-2">
                        @csrf
                        @method('PATCH')

                        <select name="status" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="menunggu" {{ $item->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="proses" {{ $item->status == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>

                        <button type="submit" class="bg-[#0a7c43] hover:bg-emerald-700 text-white text-xs font-medium px-4 py-2 rounded-xl transition shadow-sm">
                            Simpan
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-2xl border border-slate-100 shadow-sm text-center">
                <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3 class="font-bold text-slate-700 text-lg">Tidak Ada Tugas</h3>
                <p class="text-slate-400 text-sm mt-1">Hari ini bersih! Belum ada laporan masuk yang perlu ditangani.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection