@extends('admin.dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Kelola Data Warga</h1>
    <a href="{{ route('admin.warga.create') }}" class="bg-[#0a7c43] hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition shadow-sm">
        + Tambah Warga
    </a>
</div>

<div class="bg-slate-800 rounded-2xl overflow-hidden shadow-xl border border-slate-700/50">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-750 text-slate-300 uppercase text-xs tracking-wider border-b border-slate-700">
                <th class="p-4">Nama Warga</th>
                <th class="p-4">Email</th>
                <th class="p-4">Terdaftar Pada</th>
                <th class="p-4 text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700/50">
            @forelse($warga as $w)
                <tr class="hover:bg-slate-750/40 transition-colors">
                    <td class="p-4 text-slate-400  font-medium">{{ $w->name }}</td>
                    <td class="p-4 text-slate-400">{{ $w->email }}</td>
                    <td class="p-4 text-slate-400">{{ $w->created_at->format('d M Y') }}</td>
                    <td class="p-4 text-center">
                        <button class="text-red-400 hover:bg-red-500/10 px-3 py-1 rounded-lg border border-red-500/20 text-xs transition-all">Blokir Akun</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-500">Belum ada data warga terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection