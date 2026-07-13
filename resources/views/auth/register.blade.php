<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Resik - Bantu Bumi Jadi Lebih Bersih</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Comfortaa:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            green: '#00a859',
                            greenHover: '#008e4a',
                            greenLight: '#f3fbf6',
                            dark: '#1e293b',
                            grayText: '#64748b'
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
</head>
<body class="bg-[#FCFDFD] text-brand-dark font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-[32px] max-w-md w-full p-8 shadow-xl border border-slate-100">

        <!-- Logo Resik -->
        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center space-x-2 text-brand-green font-extrabold text-2xl mb-2">
                <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24">
                    <path d="M17 8C14.24 8 12 10.24 12 13C12 13.38 12.04 13.75 12.13 14.11L12.03 14.12C10.74 14.12 9.62 14.83 9 15.88C8.38 14.83 7.26 14.12 5.97 14.12L5.87 14.11C5.96 13.75 6 13.38 6 13C6 10.24 3.76 8 1 8C1 14.08 5.92 19 12 19C18.08 19 23 14.08 23 8H17Z"/>
                    <path d="M12 2C10.5 4.5 10.5 7.5 12 10C13.5 7.5 13.5 4.5 12 2Z"/>
                </svg>
                <span class="font-rounded font-bold tracking-tight text-[#13a450]">Resik</span>
            </a>
            <h3 class="text-xl font-bold text-slate-900">Mulai Jaga Lingkungan</h3>
            <p class="text-brand-grayText text-xs mt-1">Buat akun warga Anda untuk melaporkan sampah liar</p>
        </div>

        <!-- Tampilan Pesan Eror Validasi -->
        @if ($errors->any())
        <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-xl text-xs font-medium mb-4 space-y-1">
            @foreach ($errors->all() as $error)
                <p><i class="fa-solid fa-circle-exclamation mr-1.5"></i> {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <!-- Formulir Pendaftaran -->
        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- Input Nama -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                           placeholder="Masukkan nama lengkap Anda" required>
                </div>
            </div>

            <!-- Input Email -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                           placeholder="contoh@email.com" required>
                </div>
            </div>

            <!-- Input Password -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Kata Sandi (Min. 8 Karakter)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password"
                           class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                           placeholder="Buat kata sandi baru" required>
                </div>
            </div>

            <!-- Input Konfirmasi Password -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Ulangi Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-lock-open"></i>
                    </span>
                    <input type="password" name="password_confirmation"
                           class="w-full bg-[#f8fafc] border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition"
                           placeholder="Konfirmasikan kata sandi" required>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-2">
                <!-- KODE YANG BENAR -->
                <button type="submit" class="w-full bg-brand-green hover:bg-brand-greenHover text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-green-100 flex items-center justify-center space-x-2">
                    <span>Daftar Akun Baru</span>
                    <i class="fa-solid fa-user-plus text-xs"></i>
                </button>
            </div>
        </form>

        <div class="text-center mt-6 border-t border-slate-100 pt-4 text-xs text-brand-grayText">
            Sudah memiliki akun? <a href="/" class="text-brand-green font-bold hover:underline">Masuk di sini</a>
        </div>
    </div>
</form>

</body>
</html>