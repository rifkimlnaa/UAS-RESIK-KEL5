@extends('admin.dashboard')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Sistem Monitoring</span>
        <h1 class="text-2xl font-bold text-slate-800 mt-2">Selamat Pagi, Admin!</h1>
        <p class="text-slate-500 text-sm">Berikut adalah ringkasan laporan dan aktivitas sistem hari ini.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Petugas</p>
            <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalPetugas ?? 0 }}</h3>
        </div>
        <div class="bg-blue-50 text-blue-500 p-4 rounded-xl">
            <i class="fa-solid fa-user-shield text-xl"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Warga</p>
            <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalWarga ?? 0 }}</h3>
        </div>
        <div class="bg-emerald-50 text-emerald-500 p-4 rounded-xl">
            <i class="fa-solid fa-users text-xl"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Laporan</p>
            <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalLaporan ?? 0 }}</h3>
        </div>
        <div class="bg-amber-50 text-amber-500 p-4 rounded-xl">
            <i class="fa-solid fa-file-invoice text-xl"></i>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex justify-between items-center">
        <h2 class="font-bold text-lg text-slate-800">Aktivitas Laporan Terbaru</h2>
    </div>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider border-b border-slate-100">
                <th class="p-4">Judul Laporan</th>
                <th class="p-4">Status</th>
                <th class="p-4">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
            @forelse($laporans ?? [] as $laporan)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="p-4 font-medium text-slate-400">{{ $laporan->judul_laporan }}</td>
                    <td class="p-4">
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-amber-50 text-amber-600 border border-amber-100">
                            {{ $laporan->status }}
                        </span>
                    </td>
                    <td class="p-4 text-slate-400">{{ $laporan->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="p-8 text-center text-slate-400">Belum ada aktivitas laporan terbaru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection