<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Kendali Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans flex min-h-screen text-slate-800">

    <aside class="w-64 bg-[#0a7c43] p-6 flex flex-col justify-between text-white shrink-0">
        <div>
            <div class="flex items-center space-x-3 mb-8">
                <i class="fa-solid fa-leaf text-white text-2xl"></i>
                <span class="text-xl font-bold tracking-wider">Resik Admin</span>
            </div>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-emerald-800/50 transition">
                    <i class="fa-solid fa-chart-pie w-5"></i><span>Ringkasan</span>
                </a>
                <a href="{{ route('admin.petugas') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-emerald-800/50 transition">
                    <i class="fa-solid fa-user-shield w-5"></i><span>Kelola Petugas</span>
                </a>
                <a href="{{ route('admin.warga') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-emerald-800/50 transition">
                    <i class="fa-solid fa-users w-5"></i><span>Kelola Warga</span>
                </a>
                <a href="{{ route('admin.laporan') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-emerald-800/50 transition">
                    <i class="fa-solid fa-file-invoice w-5"></i><span>Kelola Laporan</span>
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full bg-emerald-900/40 text-emerald-100 p-3 rounded-xl hover:bg-red-600 hover:text-white transition font-medium flex items-center justify-center space-x-2">
                <i class="fa-solid fa-right-from-bracket"></i><span>Keluar</span>
            </button>
        </form>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>