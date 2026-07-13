@extends('petugas.layout')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <a href="{{ route('petugas.dashboard') }}" class="text-sm text-slate-500 hover:text-slate-800 mb-4 block">&larr; Kembali ke Dashboard</a>

    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">{{ $laporan->judul_laporan }}</h1>
        <p class="text-slate-500 text-sm mt-1">{{ $laporan->alamat_lokasi }}</p>

        {{-- TAMBAHAN BARU: Informasi Jenis Sampah & Tanggal Laporan --}}
        <div class="mt-4 grid grid-cols-2 gap-4 border-t border-b border-slate-100 py-3 text-sm">
            <div>
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Jenis Sampah</span>
                <span class="font-medium text-slate-700">
                    {{ $laporan->jenis_sampah ?? 'Tidak Ditentukan' }}
                </span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Masuk</span>
                <span class="font-medium text-slate-700">
                    {{ $laporan->created_at->translatedFormat('d F Y - H:i') }} WIB
                </span>
            </div>
        </div>

        <div class="mt-6">
            <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Sampah" class="w-full h-80 object-cover rounded-2xl">
        </div>

        <div class="mt-8">
            <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Catatan Warga</h3>
            <p class="text-slate-600 mt-2 leading-relaxed bg-slate-50 p-4 rounded-xl">{{ $laporan->deskripsi }}</p>
        </div>
    </div>
</div>
@endsection