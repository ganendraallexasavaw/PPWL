<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAFBFD]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan Digital</title>
    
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
            Masuk ke Akun Anda
        </h2>
        <p class="mt-2 text-sm text-slate-500 font-medium">
            Silakan masuk untuk meminjam buku atau mengelola perpustakaan digital
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        <div class="bg-white/95 backdrop-blur-xl py-8 px-6 sm:px-10 shadow-xl shadow-slate-200/60 rounded-3xl border border-slate-200/80">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    <i class="ph-bold ph-check-circle text-xl text-emerald-600 flex-shrink-0"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 flex items-center gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <i class="ph-bold ph-warning-circle text-xl text-rose-600 flex-shrink-0"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <i class="ph-bold ph-x-circle text-lg text-rose-600"></i>
                        <span>Gagal Masuk</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 ml-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Input Email / Nama Pengguna -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email atau Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ph-bold ph-envelope-simple text-lg"></i>
                        </div>
                        <input id="email" 
                               name="email" 
                               type="text" 
                               autocomplete="username" 
                               required 
                               value="{{ old('email') }}"
                               placeholder="admin@kmid.or.id" 
                               class="block w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4]/20 focus:border-[#0052D4] transition" />
                    </div>
                </div>

                <!-- Input Kata Sandi -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                            Kata Sandi
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="ph-bold ph-lock-key text-lg"></i>
                        </div>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               autocomplete="current-password" 
                               required 
                               placeholder="Masukkan kata sandi" 
                               class="block w-full pl-11 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4]/20 focus:border-[#0052D4] transition" />
                        <button type="button" 
                                onclick="togglePasswordVisibility()" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                                title="Lihat/Sembunyikan sandi">
                            <i id="eye-icon" class="ph-bold ph-eye text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" 
                               name="remember" 
                               id="remember"
                               class="w-4 h-4 rounded border-slate-300 text-[#0052D4] focus:ring-[#0052D4]/30 cursor-pointer">
                        <span class="text-xs font-medium text-slate-600">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Tombol Submit Masuk -->
                <div>
                    <button type="submit" 
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] hover:from-[#0041a8] hover:to-[#0052D4] text-white font-bold text-sm shadow-lg shadow-blue-500/25 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0">
                        <span>Masuk ke Website</span>
                        <i class="ph-bold ph-arrow-right text-base"></i>
                    </button>
                </div>
            </form>

            <!-- Link Pendaftaran Akun Baru (User Mahasiswa) -->
            <div class="mt-5 text-center">
                <p class="text-xs text-slate-600 font-medium">
                    Belum punya akun untuk meminjam buku?
                    <a href="{{ route('register') }}" class="font-bold text-[#0052D4] hover:text-[#FFA000] underline ml-1">
                        Daftar Akun User Baru
                    </a>
                </p>
            </div>

            <!-- Box Akun Demo / Uji Coba Cepat -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="p-3.5 rounded-2xl bg-gradient-to-br from-amber-50/80 via-white to-blue-50/60 border border-amber-200/70 text-xs">
                    <div class="flex items-center justify-between font-bold text-slate-800 mb-2">
                        <span class="flex items-center gap-1.5 text-[#0F2C59]">
                            <i class="ph-fill ph-key text-[#FFA000] text-sm"></i>
                            Pilihan Akun Uji Coba
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" 
                                    onclick="fillGmailCredentials()" 
                                    class="text-[10px] font-bold text-emerald-700 hover:underline bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-200 shadow-xs">
                                Akun Saya (Gmail)
                            </button>
                            <button type="button" 
                                    onclick="fillAdminCredentials()" 
                                    class="text-[10px] font-bold text-[#0052D4] hover:underline bg-blue-50 px-2 py-1 rounded-lg border border-blue-200 shadow-xs">
                                Isi Admin
                            </button>
                        </div>
                    </div>
                    <div class="text-[11px] text-slate-600 space-y-1 font-mono">
                        <div class="flex items-center justify-between bg-emerald-50/70 p-1.5 rounded-lg border border-emerald-200">
                            <span>Gmail: <strong>ganendrasava@gmail.com</strong></span>
                            <span class="text-emerald-700">pass: <strong>password123</strong></span>
                        </div>
                        <div class="flex items-center justify-between bg-white/70 p-1.5 rounded-lg border border-slate-100">
                            <span>Admin: <strong>admin@kmid.or.id</strong></span>
                            <span class="text-slate-400">pass: <strong>admin123</strong></span>
                        </div>
                    </div>
                    <div class="mt-2.5 pt-2 border-t border-slate-200/60 text-[10px] text-slate-500 flex items-center gap-1.5">
                        <i class="ph-bold ph-shield-check text-emerald-600"></i>
                        <span>Notifikasi login berhasil akan dikirimkan otomatis ke email via <strong>Laravel Queue</strong>.</span>
                    </div>
                </div>
            </div>

            <!-- Link Kembali ke Dashboard Perpustakaan -->
            <div class="mt-5 text-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#0052D4] transition">
                    <i class="ph-bold ph-arrow-left"></i>
                    <span>Kembali ke Katalog & Dashboard Perpustakaan</span>
                </a>
            </div>

        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Komunitas Mahasiswa Inovasi Digital (KMID).
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.className = 'ph-bold ph-eye-slash text-lg';
            } else {
                passwordInput.type = 'password';
                eyeIcon.className = 'ph-bold ph-eye text-lg';
            }
        }

        function fillAdminCredentials() {
            document.getElementById('email').value = 'admin@kmid.or.id';
            document.getElementById('password').value = 'admin123';
        }

        function fillGmailCredentials() {
            document.getElementById('email').value = 'ganendrasava@gmail.com';
            document.getElementById('password').value = 'password123';
        }

        function fillUserCredentials() {
            document.getElementById('email').value = 'user@kmid.or.id';
            document.getElementById('password').value = 'user123';
        }
    </script>
</body>
</html>

