<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Aplikasi Resik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Comfortaa:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: { green: '#00a859', greenHover: '#008e4a', dark: '#1e293b' } },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], rounded: ['Comfortaa', 'cursive'] }
                }
            }
        }
    </script>
</head>
<body class="bg-[#FCFDFD] text-brand-dark font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-[32px] max-w-md w-full p-8 shadow-xl border border-slate-100">

        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center space-x-2 text-brand-green font-extrabold text-2xl mb-2">
                <span class="font-rounded font-bold tracking-tight text-[#13a450]">Resik</span>
            </a>
            <h3 class="text-xl font-bold text-slate-900">Selamat Datang Kembali</h3>
            <p class="text-slate-500 text-xs mt-1 font-medium">Silakan masuk menggunakan akun Anda yang telah terdaftar</p>
        </div>

        @if ($errors->any())
        <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-xl text-xs font-medium mb-4">
            @foreach ($errors->all() as $error)
                <p><i class="fa-solid fa-circle-exclamation mr-1.5"></i> {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
            @csrf


            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                           placeholder="contoh@email.com" required autocomplete="email">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password"
                           class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                           placeholder="Masukkan kata sandi" required>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-brand-green hover:bg-brand-greenHover text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-green-100 flex items-center justify-center space-x-2">
                    <span>Masuk</span>
                    <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                </button>
            </div>
        </form>

        <div class="text-center mt-6 border-t border-slate-100 pt-4 text-xs text-slate-500">
            Belum memiliki akun warga? <a href="{{ route('register') }}" class="text-brand-green font-bold hover:underline">Daftar di sini</a>
        </div>
    </div>

</body>
</html>