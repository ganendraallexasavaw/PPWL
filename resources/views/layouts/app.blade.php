<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAFBFD]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KMid - Komunitas Mahasiswa Inovasi Digital')</title>
    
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
                            blue: '#0052D4',      /* Royal Blue KMid */
                            light: '#4B8BF5',     /* Light Blue KMid */
                            orange: '#FFA000',    /* Vibrant Orange KMid */
                            darkblue: '#0F2C59',  /* Deep Navy Text */
                            bg: '#FAFBFD',        /* Luminous White/Ice BG */
                        },
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#4B8BF5',
                            500: '#1E6BFF',
                            600: '#0052D4',       /* Royal Blue KMid */
                            700: '#0041a8',
                            800: '#003387',
                            900: '#0F2C59',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Phosphor Icons CDN -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Bootstrap Datepicker CSS (Panduan Praktikum BAB VI) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFBFD;
        }
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        
        /* Ambient Light Glows seperti pada gambar referensi */
        .ambient-glow-orange-top {
            position: fixed;
            top: -120px;
            right: 5%;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(255, 160, 0, 0.12) 0%, rgba(255, 160, 0, 0) 70%);
            border-radius: 50%;
            z-index: -1;
            pointer-events: none;
        }
        .ambient-glow-blue-top {
            position: fixed;
            top: -100px;
            left: 20%;
            width: 440px;
            height: 440px;
            background: radial-gradient(circle, rgba(75, 139, 245, 0.12) 0%, rgba(75, 139, 245, 0) 70%);
            border-radius: 50%;
            z-index: -1;
            pointer-events: none;
        }
        .ambient-glow-orange-bottom {
            position: fixed;
            bottom: -150px;
            left: 5%;
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(255, 160, 0, 0.10) 0%, rgba(255, 160, 0, 0) 70%);
            border-radius: 50%;
            z-index: -1;
            pointer-events: none;
        }
    </style>
</head>
<body class="h-full flex flex-col md:flex-row text-slate-800 antialiased selection:bg-[#0052D4] selection:text-white relative">

    <!-- Ambient Glows -->
    <div class="ambient-glow-orange-top"></div>
    <div class="ambient-glow-blue-top"></div>
    <div class="ambient-glow-orange-bottom"></div>

    <!-- Sidebar Desktop Modern Bersih -->
    <aside class="w-full md:w-72 bg-white/90 backdrop-blur-xl text-slate-700 flex-shrink-0 flex flex-col justify-between border-r border-slate-200/80 shadow-xs z-30">
        <div>
            <!-- Brand Logo KMid (Persis Gambar Referensi) -->
            <a href="{{ route('dashboard') }}" class="h-24 flex items-center px-6 border-b border-slate-100 bg-white/80 group">
                <x-kmid-logo size="md" :showText="true" />
            </a>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1.5">
                <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Portal Pustaka & Komunitas</div>

                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                    <i class="ph-bold ph-chart-polar text-xl {{ request()->routeIs('dashboard') ? 'text-white' : 'text-[#0052D4]' }}"></i>
                    <span>Dashboard Pustaka KMID</span>
                </a>

                <a href="{{ route('buku.index') }}" 
                   class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('buku.*') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                    <i class="ph-bold ph-book-open-text text-xl {{ request()->routeIs('buku.*') ? 'text-white' : 'text-[#0052D4]' }}"></i>
                    <span>Katalog Buku</span>
                </a>

                <a href="{{ route('anggota.pendaftaran') }}" 
                   class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('anggota.pendaftaran') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                    <i class="ph-bold ph-student text-xl {{ request()->routeIs('anggota.pendaftaran') ? 'text-white' : 'text-[#FFA000]' }}"></i>
                    <span>Daftar Anggota KMID</span>
                </a>

                <a href="{{ route('peminjaman.create') }}" 
                   class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('peminjaman.create') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                    <i class="ph-bold ph-handshake text-xl {{ request()->routeIs('peminjaman.create') ? 'text-white' : 'text-[#0052D4]' }}"></i>
                    <span>Peminjaman Buku</span>
                </a>

                {{-- Proteksi Menu Navbar Sesuai Praktikum Bab VIII.3.B --}}
                {{-- Hanya tampil jika user sudah login dan memiliki level/role 'admin' --}}
                @auth
                    @if(Auth::user()->isAdmin() || (Auth::user()->level ?? Auth::user()->role) === 'admin')
                    <div class="px-3 pt-5 pb-2 text-[11px] font-bold uppercase tracking-wider text-indigo-500 flex items-center gap-1.5">
                        <i class="ph-bold ph-shield-check"></i>
                        <span>Panel Administrator</span>
                    </div>

                    <a href="{{ route('peminjaman.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('peminjaman.index') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                        <i class="ph-bold ph-arrows-left-right text-xl {{ request()->routeIs('peminjaman.index') ? 'text-white' : 'text-[#0052D4]' }}"></i>
                        <span>Sirkulasi & Pengembalian</span>
                    </a>

                    <a href="{{ route('anggota.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('anggota.index') || request()->routeIs('anggota.create') || request()->routeIs('anggota.edit') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                        <i class="ph-bold ph-users-three text-xl {{ request()->routeIs('anggota.index') ? 'text-white' : 'text-[#0052D4]' }}"></i>
                        <span>Data Anggota KMID</span>
                    </a>

                    <a href="{{ route('user.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs('user.*') ? 'bg-gradient-to-r from-[#0052D4] to-[#1E6BFF] text-white shadow-md shadow-blue-500/25 font-semibold' : 'text-slate-600 hover:text-[#0052D4] hover:bg-blue-50/70' }}">
                        <i class="ph-bold ph-user-gear text-xl {{ request()->routeIs('user.*') ? 'text-white' : 'text-indigo-600' }}"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    @endif
                @endauth
            </nav>
        </div>

        <!-- Community Badge Box KMID -->
        <div class="p-4 m-4 rounded-2xl bg-gradient-to-br from-blue-50/80 via-white to-amber-50/60 border border-blue-100 text-xs shadow-xs">
            <div class="flex items-center gap-2 text-[#0052D4] font-bold mb-1">
                <span class="w-2 h-2 rounded-full bg-[#FFA000] animate-pulse"></span>
                <span>Ekosistem Digital KMID</span>
            </div>
            <p class="text-slate-500 leading-relaxed text-[11px]">
                Wadah riset mahasiswa di bidang UI/UX, Web Dev, AI, dan IoT didukung perpustakaan digital lengkap.
            </p>
            <div class="mt-3 pt-2.5 border-t border-slate-200/60 flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-semibold text-slate-500">Pustaka KMID 2.0</span>
                <span class="inline-flex items-center gap-1 text-emerald-600 font-bold text-[11px]">
                    <i class="ph-fill ph-check-circle"></i> Terhubung
                </span>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        
        <!-- Topbar Header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-40">
            <div>
                <h2 class="text-xl font-heading font-extrabold text-[#0F2C59] leading-tight">@yield('page_title', 'Perpustakaan KMID')</h2>
                <p class="text-xs text-slate-500 font-medium">@yield('page_subtitle', 'Komunitas Mahasiswa Inovasi Digital')</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('anggota.pendaftaran') }}" 
                   class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FFA000] hover:bg-[#e69000] text-slate-950 font-bold text-xs transition shadow-sm shadow-amber-500/20">
                    <i class="ph-bold ph-identification-card text-base"></i>
                    <span>Daftar Anggota</span>
                </a>
                <a href="{{ route('peminjaman.create') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0052D4] font-bold text-xs transition border border-blue-200">
                    <i class="ph-bold ph-handshake text-base"></i>
                    <span>Pinjam Buku</span>
                </a>

                @auth
                    @if(Auth::user()->isAdmin() || (Auth::user()->level ?? Auth::user()->role) === 'admin')
                    <a href="{{ route('buku.create') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0052D4] hover:bg-[#0041a8] text-white font-bold text-xs shadow-md shadow-blue-600/25 transition hover:-translate-y-0.5">
                        <i class="ph-bold ph-plus text-base"></i>
                        <span>Tambah Buku</span>
                    </a>
                    @endif
                @endauth

                @auth
                <!-- User Profile & Logout -->
                <div class="h-6 w-px bg-slate-200 mx-1 hidden sm:block"></div>
                <div class="flex items-center gap-2">
                    <div class="hidden lg:flex flex-col text-right">
                        <span class="text-xs font-bold text-slate-800 leading-none">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] {{ Auth::user()->isAdmin() ? 'text-[#0052D4]' : 'text-emerald-600' }} font-bold mt-0.5">
                            {{ Auth::user()->isAdmin() ? 'Administrator' : 'User Mahasiswa' }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                title="Keluar dari akun" 
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 font-semibold text-xs transition border border-slate-200/80 hover:border-rose-200">
                            <i class="ph-bold ph-sign-out text-base"></i>
                            <span class="hidden md:inline">Keluar</span>
                        </button>
                    </form>
                </div>
                @else
                <!-- Login Link -->
                <div class="h-6 w-px bg-slate-200 mx-1 hidden sm:block"></div>
                <a href="{{ route('login') }}" 
                   title="Masuk ke Akun Anda"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-blue-50 hover:text-[#0052D4] text-slate-700 font-bold text-xs transition border border-slate-200/80">
                    <i class="ph-bold ph-sign-in text-base text-[#0052D4]"></i>
                    <span class="hidden md:inline">Masuk Akun</span>
                </a>
                @endauth
            </div>
        </header>

        <!-- Flash Notification Alert (Praktikum BAB VI - Flash Message) -->
        <div class="px-6 sm:px-8 pt-6">
            @if(Session::has('pesan'))
                <div class="alert alert-success mb-4 flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm animate-fade-in">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                        <i class="ph-bold ph-check text-lg"></i>
                    </div>
                    <div class="flex-1 font-medium text-sm">
                        {{ Session::get('pesan') }}
                    </div>
                </div>
            @elseif(session('success'))
                <div class="alert alert-success mb-4 flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm animate-fade-in">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                        <i class="ph-bold ph-check text-lg"></i>
                    </div>
                    <div class="flex-1 font-medium text-sm">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm animate-fade-in">
                    <div class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center flex-shrink-0">
                        <i class="ph-bold ph-warning-circle text-lg"></i>
                    </div>
                    <div class="flex-1 font-medium text-sm">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 flex items-center gap-3 p-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 shadow-sm animate-fade-in">
                    <div class="w-8 h-8 rounded-lg bg-sky-500 text-white flex items-center justify-center flex-shrink-0">
                        <i class="ph-bold ph-info text-lg"></i>
                    </div>
                    <div class="flex-1 font-medium text-sm">
                        {{ session('info') }}
                    </div>
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <div class="flex items-center gap-2 font-semibold text-sm mb-2">
                        <i class="ph-bold ph-x-circle text-lg text-rose-600"></i>
                        <span>Terdapat beberapa kesalahan pengisian form:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-rose-700 ml-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Dynamic Body -->
        <main class="flex-1 px-6 sm:px-8 py-4">
            @yield('content')
        </main>

        <!-- Footer KMID -->
        <footer class="mt-auto border-t border-slate-200/80 bg-white/70 backdrop-blur py-5 px-6 sm:px-8 text-center text-xs text-slate-500">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 max-w-7xl mx-auto">
                <div class="flex items-center gap-3">
                    <x-kmid-logo size="sm" :showText="true" />
                </div>
                <div>
                    &copy; {{ date('Y') }} <strong>KMID</strong> &bull; Komunitas Mahasiswa Inovasi Digital & Pusat Referensi Pustaka.
                </div>
            </div>
        </footer>
    </div>

    <!-- jQuery & Bootstrap Datepicker JS (Panduan Praktikum BAB VI) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.date').datepicker({
                format: 'yyyy/mm/dd',
                autoclose: 'true',
                todayHighlight: true
            });
        });
    </script>
</body>
</html>
