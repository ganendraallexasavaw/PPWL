<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAFBFD]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Perpustakaan Digital</title>
    
    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                    },
                    colors: {
                        kmid: {
                            blue: '#0052D4',
                            light: '#4B8BF5',
                            orange: '#FFA000',
                            darkblue: '#0F2C59',
                            bg: '#FAFBFD',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Phosphor Icons CDN -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFBFD;
        }
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .ambient-glow-orange {
            position: fixed;
            top: -120px;
            right: 5%;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(255, 160, 0, 0.14) 0%, rgba(255, 160, 0, 0) 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
        .ambient-glow-blue {
            position: fixed;
            bottom: -100px;
            left: 5%;
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(0, 82, 212, 0.12) 0%, rgba(0, 82, 212, 0) 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative antialiased selection:bg-[#0052D4] selection:text-white">

    <!-- Ambient Glow Effects -->
    <div class="ambient-glow-orange"></div>
    <div class="ambient-glow-blue"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10 text-center">
        <!-- Logo KMID -->
        <div class="flex justify-center mb-6">
            <x-kmid-logo size="lg" :showText="true" />
        </div>
        
        <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-[#0F2C59] tracking-tight">
            Pendaftaran Akun Pengguna
        </h2>
        <p class="mt-2 text-sm text-slate-500 font-medium">
            Buat akun baru untuk mengakses seluruh koleksi pustaka digital
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        <div class="bg-white/95 backdrop-blur-xl py-8 px-6 sm:px-10 shadow-xl shadow-slate-200/60 rounded-3xl border border-slate-200/80">
            
            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <i class="ph-bold ph-x-circle text-lg text-rose-600"></i>
                        <span>Pendaftaran Gagal</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 ml-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Register -->
            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ph-bold ph-user text-lg"></i>
                        </div>
                        <input id="name" 
                               name="name" 
                               type="text" 
                               required 
                               value="{{ old('name') }}"
                               placeholder="Contoh: Rian Pratama" 
                               class="block w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4]/20 focus:border-[#0052D4] transition" />
                    </div>
                </div>

                <!-- Alamat Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ph-bold ph-envelope-simple text-lg"></i>
                        </div>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               autocomplete="email" 
                               required 
                               value="{{ old('email') }}"
                               placeholder="nama@kampus.ac.id" 
                               class="block w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4]/20 focus:border-[#0052D4] transition" />
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kata Sandi (Min. 6 Karakter)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ph-bold ph-lock-key text-lg"></i>
                        </div>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               autocomplete="new-password" 
                               required 
                               placeholder="Minimal 6 karakter" 
                               class="block w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4]/20 focus:border-[#0052D4] transition" />
                    </div>
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ph-bold ph-check-circle text-lg"></i>
                        </div>
                        <input id="password_confirmation" 
                               name="password_confirmation" 
                               type="password" 
                               autocomplete="new-password" 
                               required 
                               placeholder="Ulangi kata sandi" 
                               class="block w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4]/20 focus:border-[#0052D4] transition" />
                    </div>
                </div>

                <!-- Tombol Submit Daftar -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] hover:from-[#0041a8] hover:to-[#0052D4] text-white font-bold text-sm shadow-lg shadow-blue-500/25 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0">
                        <span>Daftar Sekarang</span>
                        <i class="ph-bold ph-user-plus text-base"></i>
                    </button>
                </div>
            </form>

            <!-- Link Kembali ke Login -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500 font-medium">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#0052D4] hover:text-[#FFA000] transition">
                        Masuk di Sini
                    </a>
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Komunitas Mahasiswa Inovasi Digital (KMID).
        </div>
    </div>
</body>
</html>

