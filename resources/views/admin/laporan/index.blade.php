@extends('admin.dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Kelola Pengaduan Laporan</h1>
</div>

<div class="bg-slate-800 rounded-2xl overflow-hidden shadow-xl border border-slate-700/50">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-750 text-slate-300 uppercase text-xs tracking-wider border-b border-slate-700">
                <th class="p-4">Judul Laporan</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Status</th>
                <th class="p-4">Tanggal Masuk</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $item)
                <tr class="border-b border-slate-700 bg-transparent">
                    <td class="px-6 py-4 text-sm font-bold text-white bg-transparent">
                        {{ $item->judul ?? $item->judul_laporan ?? $item->nama_laporan ?? $item->isi_laporan ?? 'Laporan Tanpa Judul' }}
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $item->kategori ?? $item->kategori_laporan ?? 'Umum' }}
                    </td>

                    <td class="px-6 py-4 text-sm">
                        <form action="{{ route('laporan.status', $item->id) }}" method="POST" class="flex items-center space-x-2">
                            @csrf
                            @method('PATCH')

                            <select name="status" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl px-2 py-1 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="menunggu" {{ $item->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="proses" {{ $item->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>

                            <button type="submit" class="bg-[#0a7c43] hover:bg-emerald-700 text-white text-[10px] font-medium px-2 py-1 rounded-lg transition shadow-sm">
                                Simpan
                            </button>
                        </form>
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.detail', $item->id) }}" class="text-emerald-600 hover:text-emerald-700 font-medium transition">
                            Tinjau
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-400">
                        Belum ada pengaduan laporan yang masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection