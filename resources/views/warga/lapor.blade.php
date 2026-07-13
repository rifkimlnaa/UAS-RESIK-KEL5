<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resik - Laporkan Sampah, Bantu Bumi Jadi Lebih Bersih</title>

    <!-- Memuat Google Fonts untuk kemiripan tipografi premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Comfortaa:wght@500;700&display=swap" rel="stylesheet">

    <!-- Memuat Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Memuat FontAwesome Icons untuk simbol navigasi -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Memuat Leaflet.js untuk Peta Interaktif -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            green: '#00a859',      // Warna hijau utama Resik
                            greenHover: '#008e4a', // Hover hijau
                            greenLight: '#f3fbf6', // Background hijau muda
                            dark: '#1e293b',       // Teks gelap
                            grayText: '#64748b'    // Deskripsi abu-abu
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        rounded: ['Comfortaa', 'cursive']
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .leaflet-container {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
    </style>
</head>
<body class="bg-[#FCFDFD] text-brand-dark font-sans antialiased">

    <!-- 1. HEADER / NAVIGATION BAR (Sesuai Referensi Gambar) -->
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center space-x-2 text-brand-green font-extrabold text-2xl">
                <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24">
                    <path d="M17 8C14.24 8 12 10.24 12 13C12 13.38 12.04 13.75 12.13 14.11L12.03 14.12C10.74 14.12 9.62 14.83 9 15.88C8.38 14.83 7.26 14.12 5.97 14.12L5.87 14.11C5.96 13.75 6 13.38 6 13C6 10.24 3.76 8 1 8C1 14.08 5.92 19 12 19C18.08 19 23 14.08 23 8H17Z"/>
                    <path d="M12 2C10.5 4.5 10.5 7.5 12 10C13.5 7.5 13.5 4.5 12 2Z"/>
                </svg>
                <span class="font-rounded font-bold tracking-tight text-[#13a450]">Resik</span>
            </a>

            <!-- Menu Navigation Links (Hanya menyisakan Beranda, Riwayat, Poin, Tentang Kami) -->
            <nav class="hidden md:flex items-center space-x-8 font-semibold text-sm">
                <a href="#" id="nav-beranda" class="text-brand-green border-b-2 border-brand-green pb-1 tracking-wide transition-all duration-200">Beranda</a>
                <a href="#riwayat-laporan" id="nav-riwayat" class="text-brand-grayText hover:text-brand-green pb-1 tracking-wide transition-all duration-200">Riwayat</a>
                <a href="#tentang-kami" id="nav-tentang" class="text-brand-grayText hover:text-brand-green pb-1 tracking-wide transition-all duration-200">
                    Tentang Kami
                </a>
            </nav>

            <!-- Authentication Buttons -->
            <div class="flex items-center space-x-4">
                @auth
                    <div class="flex items-center space-x-3 bg-slate-50 border border-slate-100 rounded-full py-1.5 pl-3 pr-4">
                        <div class="w-8 h-8 bg-[#00a859] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-bold text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-semibold text-slate-400 capitalize tracking-wide mt-0.5">{{ Auth::user()->role }}</p>
                        </div>
                        <span class="h-4 w-px bg-slate-200 mx-1"></span>
                        <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-red-500 p-1 rounded-lg transition" title="Keluar">
                                <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                            </button>
                        </form>
                    </div>
                @endauth

                @guest
                    <a href="/login" class="px-6 py-2.5 bg-brand-green text-white rounded-full font-bold text-sm hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="border border-[#00a859] text-[#00a859] px-6 py-2.5 rounded-full font-bold text-sm hover:bg-[#f3fbf6] transition">
                        Daftar
                    </a>
                @endguest
            </div>
        </div>
    </header>


    <!-- 2. HERO SECTION -->
    <section class="max-w-7xl mx-auto px-6 py-12 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Teks Hero (Kiri) -->
        <div class="lg:col-span-6 space-y-6">
            <div class="inline-flex items-center space-x-2 text-brand-green font-bold text-sm bg-brand-greenLight px-4 py-1.5 rounded-full border border-green-100">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-green opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-green"></span>
                </span>
                <span>Yuk, jaga lingkungan bersama Resik!</span>
            </div>

            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                Laporkan Sampah,<br>
                Bantu Bumi Jadi <span class="text-brand-green">Lebih Bersih</span>
            </h1>

            <p class="text-brand-grayText text-base md:text-lg leading-relaxed max-w-lg font-normal">
                Ajukan laporan sampah liar dengan mudah. Petugas kami siap menjemput dan memilahnya dengan bertanggung jawab.
            </p>

            <div>
                <a href="#buat-laporan" class="inline-flex items-center space-x-3 bg-brand-green hover:bg-brand-greenHover text-white font-bold px-6 py-4 rounded-2xl shadow-lg shadow-green-100 hover:shadow-green-200 transition transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-plus text-base"></i>
                    <span>Ajukan Laporan Sampah</span>
                </a>
            </div>
        </div>

        <!-- Ilustrasi Hero (Kanan) -->
        <div class="lg:col-span-6 flex justify-center">
            <div class="relative w-full max-w-lg md:max-w-xl">
                <img src="{{ asset('storage/sampah/wowo.png')}}"
                     alt="Resik Hero Illustration"
                     class="w-full h-auto object-contain">
            </div>
        </div>
    </section>

    <!-- 3. FEATURE CARDS (4 Kolom Sesuai Referensi Gambar) -->
    <section class="max-w-6xl mx-auto px-6 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-md shadow-slate-50 flex items-start space-x-4">
                <div class="bg-brand-greenLight text-brand-green p-4 rounded-2xl border border-green-50">
                    <i class="fa-solid fa-file-signature text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Ajukan Laporan</h3>
                    <p class="text-brand-grayText text-xs mt-1 leading-relaxed">
                        Pilih lokasi, jenis, dan waktu penjemputan
                    </p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-md shadow-slate-50 flex items-start space-x-4">
                <div class="bg-blue-50 text-blue-500 p-4 rounded-2xl border border-blue-100/50">
                    <i class="fa-solid fa-truck-ramp-box text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Petugas Datang</h3>
                    <p class="text-brand-grayText text-xs mt-1 leading-relaxed">
                        Petugas kami akan menjemput sampahmu
                    </p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-md shadow-slate-50 flex items-start space-x-4">
                <div class="bg-green-50 text-green-600 p-4 rounded-2xl border border-green-100/50">
                    <i class="fa-solid fa-recycle text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Sampah Dikelola</h3>
                    <p class="text-brand-grayText text-xs mt-1 leading-relaxed">
                        Sampah diolah dan dikelola secara bertanggung jawab
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. FORM LAPORAN & MAP INTERAKTIF (2 Kolom Seimbang) -->
    <section class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch" id="buat-laporan">
        <!-- Kolom Formulir (Kiri) -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-lg shadow-slate-50/50 flex flex-col justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-6">Buat Laporan</h2>

                <form action="{{ route('laporan.kirim') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <!-- Input Lokasi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Lokasi Penjemputan</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-brand-green">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <input type="text" id="alamat_lokasi" name="alamat_lokasi"
                                   class="w-full bg-[#f8fafc] border border-slate-200/80 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                                   placeholder="Pencarian GPS atau klik peta di samping..." readonly required>
                        </div>
                    </div>

                    <!-- Input Hidden Koordinat -->
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <!-- Jenis Sampah -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenis Sampah</label>
                        <div class="flex items-center space-x-6 text-sm font-semibold text-slate-700">
                            <label class="flex items-center space-x-2 cursor-pointer group">
                                <input type="radio" name="jenis_sampah" value="organik" class="w-4 h-4 text-brand-green border-slate-300 focus:ring-brand-green focus:ring-2" checked>
                                <span class="group-hover:text-brand-green transition">Organik</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer group">
                                <input type="radio" name="jenis_sampah" value="anorganik" class="w-4 h-4 text-brand-green border-slate-300 focus:ring-brand-green focus:ring-2">
                                <span class="group-hover:text-brand-green transition">Anorganik</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer group">
                                <input type="radio" name="jenis_sampah" value="campur" class="w-4 h-4 text-brand-green border-slate-300 focus:ring-brand-green focus:ring-2">
                                <span class="group-hover:text-brand-green transition">Campur</span>
                            </label>
                        </div>
                    </div>

                    <!-- Perkiraan Jumlah -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Laporan</label>
                        <input type="text" name="judul_laporan"
                               class="w-full bg-[#f8fafc] border border-slate-200/80 rounded-xl py-3 px-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                               placeholder="Judul laporan" required>
                    </div>

                    <!-- Catatan Opsional -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Catatan</label>
                        <textarea name="deskripsi" rows="3"
                                  class="w-full bg-[#f8fafc] border border-slate-200/80 rounded-xl py-3 px-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition resize-none"
                                  placeholder="Tambahkan detail atau instruksi khusus untuk petugas..." required></textarea>
                    </div>

                    <!-- Input Tanggal & Waktu -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Tanggal Lapor</label>
                            <div class="relative">
                                <input type="date" name="tanggal_lapor" value="{{ date('Y-m-d') }}"
                                       class="w-full bg-[#f8fafc] border border-slate-200/80 rounded-xl py-3 px-4 pr-10 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition">
                            </div>
                        </div>
                    </div>

                    <!-- Upload Foto Pendukung -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Unggah Foto Bukti Sampah</label>
                        <input type="file" name="foto" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-greenLight file:text-brand-green hover:file:bg-green-100 transition" required>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#00a859] hover:bg-brand-greenHover text-white font-bold py-3.5 rounded-xl transition flex items-center justify-center space-x-2 shadow-lg shadow-green-100">
                            <span>Ajukan Laporan Sampah</span>
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Peta (Kanan) -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-lg shadow-slate-50/50 flex flex-col h-[680px]" id="peta-lokasi">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Lokasi Sampah</h2>
            <div class="flex-1 w-full rounded-[24px] overflow-hidden border border-slate-200/80 relative z-10">
                <div id="map" class="w-full h-full"></div>
                <!-- Tombol GPS Melayang -->
                <button type="button" onclick="getLocation()" class="absolute bottom-5 right-5 z-[1000] bg-white hover:bg-slate-50 text-brand-green w-12 h-12 rounded-full shadow-md border border-slate-200/80 flex items-center justify-center transition-all duration-200 hover:scale-105" title="Gunakan Lokasi Saya">
                    <i id="gps-icon" class="fa-solid fa-location-crosshairs text-lg"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- 5. RIWAYAT LAPORAN (Bagian Bawah yang Sesuai Referensi) -->
    <section class="max-w-7xl mx-auto px-6 py-12" id="riwayat-laporan">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Riwayat Laporan Terakhir</h2>
                <p class="text-brand-grayText text-sm mt-1">Daftar tumpukan sampah yang dilaporkan oleh warga sekitar.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($laporans as $laporan)
            <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-md shadow-slate-50 flex flex-col justify-between relative group">
                <!-- Dropdown Tombol Manajemen Laporan (Kanan Atas Card) -->
                <div class="absolute top-6 right-6 flex items-center space-x-2 z-20">
                    @auth<button onclick="openEditModal({{ json_encode($laporan) }})" class="w-8 h-8 rounded-full bg-slate-50 hover:bg-green-50 text-slate-400 hover:text-brand-green flex items-center justify-center transition border border-slate-100" title="Edit Laporan">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </button>
                    <form action="{{ route('laporan.destroy', $laporan->id) }}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                      @csrf
                      @method('DELETE')

                      <button type="submit"
                          class="w-8 h-8 rounded-full bg-slate-50 hover:bg-red-50 text-slate-400 hover:text-red-500 flex items-center justify-center transition border border-slate-100"
                          title="Hapus Laporan">

                          <i class="fa-solid fa-trash-can text-xs"></i>
                      </button>
                      @endauth

                  </form>
                </div>

                <div>
                    <!-- Status Badge & Timestamp (Ditempatkan bersebelahan agar bebas dari tabrakan tombol kanan) -->
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full
                            {{ $laporan->status == 'menunggu' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                            {{ $laporan->status == 'proses' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                            {{ $laporan->status == 'selesai' ? 'bg-green-50 text-green-700 border border-green-100' : '' }}">
                            {{ $laporan->status }}
                        </span>
                        <span class="text-xs text-slate-400 font-medium">• {{ $laporan->created_at->diffForHumans() }}</span>
                    </div>

                    <!-- Judul Laporan (Diberi padding-right agar tulisan panjang meluncur ke bawah dengan aman) -->
                    <h4 class="font-bold text-lg text-slate-900 mb-3 pr-20">{{ $laporan->judul_laporan }}</h4>

                    <p class="text-brand-grayText text-sm mb-4 leading-relaxed">{{ $laporan->deskripsi }}</p>
                    <p class="text-xs font-semibold text-slate-600 mb-4 flex items-center space-x-1.5">
                        <i class="fa-solid fa-location-dot text-brand-green"></i>
                        <span>{{ $laporan->alamat_lokasi }}</span>
                    </p>

                    @if($laporan->foto)
                    <div class="w-full h-48 rounded-xl overflow-hidden mb-4 border border-slate-100 bg-slate-50">
                        <img src="{{ asset('storage/' . $laporan->foto) }}" class="w-full h-full object-cover" alt="Foto Sampah">
                    </div>
                    @endif
                </div>

                <div class="flex justify-between items-center border-t border-slate-50 pt-4 mt-2">
                    <form action="{{ route('laporan.upvote', $laporan->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 bg-brand-greenLight hover:bg-green-100/80 text-brand-green px-4 py-2.5 rounded-xl text-xs font-bold border border-green-50 transition">
                            <i class="fa-solid fa-arrow-up-long"></i>
                            <span>Sujutui / Upvote ({{ $laporan->upvotes_count }})</span>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-16 bg-white rounded-3xl border border-slate-100 text-brand-grayText shadow-sm">
                <div class="text-4xl mb-3">🍃</div>
                <p class="font-semibold text-sm">Belum ada laporan sampah masuk.</p>
                <p class="text-xs text-slate-400">Terima kasih telah menjaga kebersihan lingkungan bersama Resik!</p>
            </div>
            @endforelse
        </div>
    </section>

        <!-- TENTANG KAMI -->
    <section id="tentang-kami" class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <!-- Gambar -->
            <div>
                <img src="{{ asset('storage/sampah/wowo.png') }}"
                    alt="Tentang Resik"
                    class="w-full max-w-md mx-auto">
            </div>

            <!-- Isi -->
            <div>
                <span class="inline-block bg-green-100 text-brand-green px-4 py-2 rounded-full font-semibold text-sm mb-4">
                    Tentang Resik
                </span>

                <h2 class="text-4xl font-extrabold text-slate-900 mb-6">
                    Bersama Menjaga Lingkungan Lebih Bersih
                </h2>

                <p class="text-brand-grayText leading-8 mb-5">
                    <strong>Resik</strong> merupakan platform pelaporan sampah liar yang
                    membantu masyarakat melaporkan lokasi sampah secara cepat kepada
                    petugas kebersihan.
                </p>

                <p class="text-brand-grayText leading-8 mb-5">
                    Dengan sistem pelaporan berbasis lokasi, proses penjemputan menjadi
                    lebih efektif sehingga lingkungan tetap bersih dan sehat.
                </p>

                <div class="grid grid-cols-3 gap-4 mt-8">

                    <div class="bg-white rounded-2xl p-5 shadow border text-center">
                        <h3 class="text-3xl font-bold text-brand-green">500+</h3>
                        <p class="text-sm text-slate-500 mt-2">Laporan</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 shadow border text-center">
                        <h3 class="text-3xl font-bold text-brand-green">19JT</h3>
                        <p class="text-sm text-slate-500 mt-2">Petugas</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 shadow border text-center">
                        <h3 class="text-3xl font-bold text-brand-green">20+</h3>
                        <p class="text-sm text-slate-500 mt-2">Wilayah</p>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- MODAL EDIT LAPORAN KUSTOM -->
    <div id="editModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[9999] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-[32px] max-w-lg w-full p-8 shadow-2xl border border-slate-100 transform scale-95 transition-all relative">
            <button onclick="closeEditModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <h3 class="text-2xl font-bold text-slate-900 mb-6">Ubah Data Laporan</h3>

            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Perkiraan Jumlah Baru</label>
                    <input type="text" id="edit_judul_laporan" name="judul_laporan" class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Deskripsi / Catatan Baru</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="4" class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green resize-none" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Ganti Foto Sampah (Opsional)</label>
                    <input type="file" name="foto" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-greenLight file:text-brand-green hover:file:bg-green-100">
                </div>

                <div class="flex items-center space-x-3 pt-4">
                    <button type="button" onclick="closeEditModal()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3.5 rounded-xl transition">Batal</button>
                    <button type="submit" class="flex-1 bg-brand-green hover:bg-brand-greenHover text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-green-100">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>


    <!-- MODAL LOGIN INTERAKTIF (Role Segregation) -->
    <div id="loginModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[9999] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-[32px] max-w-md w-full p-8 shadow-2xl border border-slate-100 transform scale-95 transition-all relative">
            <button onclick="closeLoginModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-brand-greenLight text-brand-green mb-3">
                    <i class="fa-solid fa-shield-halved text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-900">Masuk ke Resik</h3>
                <p class="text-brand-grayText text-xs mt-1">Silakan pilih peran Anda untuk melanjutkan ke sistem</p>
            </div>

            <div class="space-y-4">
                <a href="/" class="flex items-center justify-between p-4 rounded-2xl border-2 border-slate-100 hover:border-brand-green hover:bg-brand-greenLight/30 transition group">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-xl bg-green-100 text-brand-green flex items-center justify-center font-bold">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-sm text-slate-900">Masuk sebagai Warga</p>
                            <p class="text-[11px] text-brand-grayText">Laporkan sampah & kumpulkan poin</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-brand-grayText group-hover:text-brand-green transition"></i>
                </a>

                <a href="/petugas/dashboard" class="flex items-center justify-between p-4 rounded-2xl border-2 border-slate-100 hover:border-blue-500 hover:bg-blue-50/50 transition group">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-sm text-slate-900">Masuk sebagai Petugas</p>
                            <p class="text-[11px] text-brand-grayText">Kelola tugas & pantau wilayah</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-brand-grayText group-hover:text-blue-500 transition"></i>
                </a>

                <a href="{{ route('login', ['role' => 'admin']) }}" class="flex items-center p-4 bg-purple-50 border border-purple-100 rounded-2xl hover:border-purple-500 hover:bg-purple-100/50 transition group">
                    <div class="w-10 h-10 bg-purple-600 text-white rounded-xl flex items-center justify-center text-lg shadow-md shadow-purple-100">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <div class="ml-4 text-left">
                        <p class="text-sm font-bold text-slate-800 group-hover:text-purple-600 transition">Masuk sebagai Admin</p>
                        <p class="text-[11px] text-slate-500 font-medium">Kendali penuh sistem, manajemen user & monitoring data</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-white py-8 mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm text-slate-400">
            <p>© 2026 Resik App. Hak Cipta Dilindungi.</p>
            <p>Dibuat oleh Tim Pengembang Resik Profesional 🍃</p>
        </div>
    </footer>

    <!-- Script Integrasi Peta Leaflet Berwarna Terang & Sistem Interaktif -->
    <script>
        // Inisialisasi awal peta (menggunakan default Solo sebagai cadangan sementara memuat GPS)
        const map = L.map('map', {
            zoomControl: true
        }).setView([-7.5666, 110.8242], 14);

        // Menggunakan tile minimalist CartoDB Positron agar peta terlihat bersih seperti pada mockup gambar
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker;

        // Custom Icon Marker Resik (Berwarna Hijau Brand)
        const customIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        // Fungsi terpusat untuk memperbarui penanda koordinat & mengambil alamat nyata (Nominatim API)
        function updateLocationAndAddress(lat, lng) {
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng], { icon: customIcon }).addTo(map);
            }

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            document.getElementById('alamat_lokasi').value = 'Mencari nama jalan dan lokasi...';

            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.display_name) {
                        document.getElementById('alamat_lokasi').value = data.display_name;
                    } else {
                        document.getElementById('alamat_lokasi').value = `Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                    }
                })
                .catch(error => {
                    console.error('Error Reverse Geocoding:', error);
                    document.getElementById('alamat_lokasi').value = `Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                });
        }

        // Event listener saat peta diklik manual oleh warga
        map.on('click', function(e) {
            updateLocationAndAddress(e.latlng.lat, e.latlng.lng);
        });

        // Deteksi Otomatis Lokasi Pengguna (HTML5 Geolocation API) dengan Tombol Manual & Status
        function getLocation() {
            const gpsIcon = document.getElementById('gps-icon');
            gpsIcon.classList.add('fa-spin', 'text-amber-500');

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;

                        map.setView([userLat, userLng], 16);
                        updateLocationAndAddress(userLat, userLng);

                        gpsIcon.classList.remove('fa-spin', 'text-amber-500');
                        gpsIcon.classList.add('text-brand-green');
                    },
                    function(error) {
                        gpsIcon.classList.remove('fa-spin', 'text-amber-500');
                        console.warn('Akses lokasi ditolak atau gagal dideteksi, beralih ke lokasi bawaan Solo.', error);

                        let pesanError = 'Mencari lokasi gagal. Silakan klik manual pada peta.';
                        if (error.code === error.PERMISSION_DENIED) {
                            pesanError = 'Akses GPS ditolak browser. Izinkan akses lokasi atau pilih langsung pada peta.';
                        } else if (error.code === error.TIMEOUT) {
                            pesanError = 'Waktu pencarian lokasi habis (Timeout). Silakan pilih langsung pada peta.';
                        }

                        document.getElementById('alamat_lokasi').placeholder = pesanError;
                        document.getElementById('alamat_lokasi').value = '';
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                gpsIcon.classList.remove('fa-spin', 'text-amber-500');
                document.getElementById('alamat_lokasi').placeholder = 'Browser tidak mendukung deteksi lokasi otomatis.';
            }
        }

        // Jalankan secara otomatis ketika halaman selesai memuat komponen Leaflet
        window.addEventListener('load', function() {
            setTimeout(getLocation, 500);
        });

        // Fungsi kontrol Modal Login
        function openLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.firstElementChild.classList.remove('scale-95');
                modal.firstElementChild.classList.add('scale-100');
            }, 50);
        }

        function closeLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.firstElementChild.classList.remove('scale-100');
            modal.firstElementChild.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 150);
        }

        // Fungsi kontrol Modal Edit Laporan
        function openEditModal(laporan) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');

            document.getElementById('edit_judul_laporan').value = laporan.judul_laporan;
            document.getElementById('edit_deskripsi').value = laporan.deskripsi;

            // Set dynamic action URL
            form.action = `/laporan/update/${laporan.id}`;

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.firstElementChild.classList.remove('scale-95');
                modal.firstElementChild.classList.add('scale-100');
            }, 50);
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.firstElementChild.classList.remove('scale-100');
            modal.firstElementChild.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 150);
        }


        // Memindahkan fokus indikator menu hijau di navbar secara aktif mengikuti Hash URL
        function updateActiveNav() {

        const currentHash = window.location.hash;

        const navBeranda = document.getElementById('nav-beranda');
        const navRiwayat = document.getElementById('nav-riwayat');
        const navTentang = document.getElementById('nav-tentang');

        // Reset semua menu
        [navBeranda, navRiwayat, navTentang].forEach(nav => {
            nav.classList.remove('text-brand-green', 'border-b-2', 'border-brand-green');
            nav.classList.add('text-brand-grayText', 'hover:text-brand-green');
        });

        if (currentHash === '#riwayat-laporan') {

            navRiwayat.classList.remove('text-brand-grayText', 'hover:text-brand-green');
            navRiwayat.classList.add('text-brand-green', 'border-b-2', 'border-brand-green');

        } else if (currentHash === '#tentang-kami') {

            navTentang.classList.remove('text-brand-grayText', 'hover:text-brand-green');
            navTentang.classList.add('text-brand-green', 'border-b-2', 'border-brand-green');

        } else {

            navBeranda.classList.remove('text-brand-grayText', 'hover:text-brand-green');
            navBeranda.classList.add('text-brand-green', 'border-b-2', 'border-brand-green');

        }
        }

        window.addEventListener('hashchange', updateActiveNav);
        window.addEventListener('load', updateActiveNav);
    </script>
</body>
</html>