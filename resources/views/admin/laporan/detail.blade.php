@extends('admin.dashboard')

@section('content')
<div class="p-6 bg-slate-50 min-h-screen">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('admin.laporan') }}" class="text-slate-500 hover:text-slate-700">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Detail Pengaduan Laporan</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-6xl">
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-600 border border-amber-100 uppercase">
                    {{ $laporan->status }}
                </span>
                <h2 class="text-xl font-bold text-slate-800 mt-2">{{ $laporan->judul ?? $laporan->judul_laporan }}</h2>
                <p class="text-slate-400 text-xs mt-1">Diterima pada: {{ \Carbon\Carbon::parse($laporan->created_at)->format('d M Y H:i') }}</p>
            </div>

            <div class="space-y-4">
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</h4>
                    <p class="text-slate-700 text-sm mt-1">{{ $laporan->kategori ?? 'Umum' }}</p>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat / Lokasi Kejadian</h4>
                    <p class="text-slate-700 text-sm mt-1 font-medium">
                        {{ $laporan->alamat ?? $laporan->lokasi ?? $laporan->lokasi_spesifik ?? 'Banyumas' }}
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Isi Deskripsi Laporan</h4>
                    <p class="text-slate-600 text-sm mt-1 leading-relaxed">{{ $laporan->deskripsi ?? $laporan->isi_laporan }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm h-fit">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Foto Bukti</h4>

            @if($laporan->foto || $laporan->gambar)
                <div class="overflow-hidden rounded-xl border border-slate-100 shadow-inner bg-slate-50">
                    <img src="{{ asset('storage/' . ($laporan->foto ?? $laporan->gambar)) }}"
                         alt="Foto Bukti Laporan"
                         class="w-full h-auto object-cover max-h-64 hover:scale-105 transition duration-300">
                </div>
            @else
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-8 text-center text-slate-400">
                    <i class="fa-solid fa-image text-3xl mb-2 block text-slate-300"></i>
                    <span class="text-xs">Tidak ada lampiran foto bukti.</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection