@extends('petugas.layout')

@section('content')
<h2 class="text-xl font-bold text-slate-800 mb-6">Profil Petugas</h2>
<div class="bg-white p-8 rounded-3xl border border-slate-100 max-w-lg shadow-sm">
    <div class="flex items-center space-x-4 mb-8">
        <div class="w-20 h-20 bg-brand-green text-white rounded-full flex items-center justify-center text-3xl font-bold">
            {{ strtoupper(substr($petugas->name, 0, 1)) }}
        </div>
        <div>
            <h3 class="text-lg font-bold text-slate-800">{{ $petugas->name }}</h3>
            <p class="text-sm text-slate-500">ID Petugas: #{{ $petugas->id }}</p>
        </div>
    </div>

    <div class="space-y-4">
        <div>
            <label class="text-[10px] font-bold text-slate-400 uppercase">Alamat Email</label>
            <p class="text-sm font-medium text-slate-700">{{ $petugas->email }}</p>
        </div>
        <div>
            <label class="text-[10px] font-bold text-slate-400 uppercase">Unit Kerja</label>
            <p class="text-sm font-medium text-slate-700">Dinas Kebersihan - Area Purwokerto</p>
        </div>
    </div>
</div>
@endsection