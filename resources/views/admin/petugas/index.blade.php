@extends('admin.dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Kelola Data Petugas</h1>
    <a href="{{ route('admin.petugas.create') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm transition font-medium inline-block">
        + Tambah Petugas
    </a>
</div>

<div class="bg-slate-800 rounded-2xl overflow-hidden shadow-xl border border-slate-700/50">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-750 text-slate-300 uppercase text-xs tracking-wider border-b border-slate-700">
                <th class="p-4">Nama</th>
                <th class="p-4">Email</th>
                <th class="p-4">Tanggal Bergabung</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700/50">
            @forelse($petugas as $p)
            <tr class="border-b border-slate-700 bg-transparent text-white">
                <td class="px-6 py-4 text-sm font-bold text-white bg-transparent">
                    {{ $p->name ?? $p->nama ?? $p->username ?? $p->email ?? 'Petugas Resik' }}
                </td>

                <td class="p-4 text-slate-200">
                    {{ $p->email }}
                </td>

                <td class="p-4 text-slate-300">
                    {{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}
                </td>

                <td class="px-6 py-4 text-sm space-x-2">
                    <a href="{{ route('admin.petugas.edit', $p->id) }}" class="text-blue-400 hover:text-blue-300 font-medium transition">
                        Edit
                    </a>

                    <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus petugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300 font-medium transition bg-transparent border-0 p-0 cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-500">Belum ada data petugas resmi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection