@extends('petugas.layout')

@section('content')
<h2 class="text-xl font-bold text-slate-800 mb-6">Peta Sebaran Laporan</h2>
<div id="map" class="w-full h-[500px] rounded-2xl border border-slate-200"></div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([-7.4314, 109.2478], 13); // Koordinat Purwokerto
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    @foreach($laporans as $laporan)
    L.marker([{{ $laporan->latitude }}, {{ $laporan->longitude }}])
        .addTo(map)
        .bindPopup("<b>{{ $laporan->judul }}</b><br>{{ $laporan->status }}");
    @endforeach
</script>
@endsection