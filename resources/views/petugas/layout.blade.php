<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resik - Dashboard Petugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 flex min-h-screen antialiased">

    <aside class="w-64 bg-[#00703c] flex flex-col justify-between p-6 shrink-0 shadow-xl shadow-green-900/10 fixed h-full z-10">
        <div>
            <div class="flex items-center space-x-3 text-white mb-10 px-2">
                <div class="w-8 h-8 bg-white text-[#00703c] rounded-xl flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-leaf text-sm"></i>
                </div>
                <span class="text-xl font-bold font-rounded tracking-tight">Resik</span>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('petugas.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ Request::routeIs('petugas.dashboard') ? 'bg-white/10 text-white shadow-sm' : 'text-emerald-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('petugas.tugas') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ Request::routeIs('petugas.tugas') ? 'bg-white/10 text-white shadow-sm' : 'text-emerald-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-list-check w-5"></i>
                    <span>Tugas Hari Ini</span>
                </a>
                <a href="{{ route('petugas.peta') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ Request::routeIs('petugas.peta') ? 'bg-white/10 text-white shadow-sm' : 'text-emerald-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-map-location-dot w-5"></i>
                    <span>Peta Laporan</span>
                </a>
                <a href="{{ route('petugas.profil') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ Request::routeIs('petugas.profil') ? 'bg-white/10 text-white shadow-sm' : 'text-emerald-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-user w-5"></i>
                    <span>Profil</span>
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
            @csrf
            <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 text-emerald-100 hover:bg-red-500/20 hover:text-red-200 rounded-xl font-medium text-sm transition text-left">
                <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                <span>Keluar</span>
            </button>
        </form>
    </aside>

    <div class="flex-1 pl-64 flex flex-col min-h-screen">
        <header class="bg-white border-b border-slate-100 px-8 py-4 flex justify-between items-center sticky top-0 z-9">
            <div class="flex items-center space-x-2">
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md uppercase tracking-wider">Sistem Monitoring</span>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-semibold text-slate-400 mt-1">Dinas Kebersihan</p>
                </div>
                <div class="w-8 h-8 bg-[#00703c] text-white rounded-full flex items-center justify-center font-bold text-xs shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            </div>
        </header>

        <main class="p-8 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>