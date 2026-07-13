@extends('admin.dashboard') {{-- Sesuaikan dengan layout utama dashboard admin Anda --}}

@section('content')
<div class="p-6 min-h-screen">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('admin.petugas') }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Tambah Akun Petugas Baru</h1>
    </div>

    <div class="bg-[#1e293b] p-6 rounded-2xl border border-slate-700 shadow-xl max-w-lg">
        <form action="{{ route('admin.petugas.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Nama Lengkap</label>
                <input type="text" name="name" placeholder="Masukkan Nama Petugas" class="w-full bg-[#0f172a] border border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Alamat Email</label>
                <input type="email" name="email" placeholder="petugas@resik.com" class="w-full bg-[#0f172a] border border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Password Akun</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full bg-[#0f172a] border border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm focus:outline-none" required>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-[#0a7c43] hover:bg-emerald-700 text-white font-medium py-2.5 rounded-xl transition shadow-sm text-sm">
                    Simpan Akun Petugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection