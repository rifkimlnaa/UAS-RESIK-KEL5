@extends('petugas.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat pagi, {{ Auth::user()->name }}!</h1>
    <p class="text-slate-500 text-sm mt-0.5">Berikut adalah ringkasan laporan sampah hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Laporan</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">1.250</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Belum Verifikasi</p>
        <p class="text-3xl font-extrabold text-amber-500 mt-2">8</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Dalam Proses</p>
        <p class="text-3xl font-extrabold text-blue-500 mt-2">5</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Selesai</p>
        <p class="text-3xl font-extrabold text-emerald-500 mt-2">1.137</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-4">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-base font-bold text-slate-800">Tugas Selanjutnya</h3>
            <a href="{{ route('petugas.tugas') }}" class="text-xs font-bold text-[#00703c] hover:underline">Lihat Semua</a>
        </div>

        @foreach($laporans as $item)
<div class="bg-white p-5 rounded-2xl border border-slate-100 flex items-center justify-between shadow-sm mb-4">
    <div class="flex items-start space-x-4">
        <div class="w-10 h-10 bg-slate-50 text-slate-600 rounded-xl flex items-center justify-center font-bold text-sm border border-slate-100">
            {{ $loop->iteration }}
        </div>
        <div>
            <a href="{{ route('petugas.detail', $item->id) }}" class="font-bold text-slate-800 text-sm hover:text-green-600 transition">
                {{ $item->judul_laporan }}
            </a>

            <p class="text-xs text-slate-400 mt-1 font-medium">
                <i class="fa-solid fa-location-dot mr-1 text-[#00703c]"></i> {{ $item->alamat_lokasi }}
            </p>
        </div>
    </div>
</div>
@endforeach
    </div>

    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-800">Aktivitas Terbaru</h3>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <div class="border-l-2 border-emerald-500 pl-4">
                <p class="text-xs font-bold text-slate-800">Laporan Baru Diterima</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Rancamaya, Banyumas</p>
            </div>
            <div class="border-l-2 border-emerald-500 pl-4">
                <p class="text-xs font-bold text-slate-800">Laporan Baru Diterima</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Jl. Melati No. 10, Purwokerto</p>
            </div>
        </div>
    </div>
</div>
@endsection