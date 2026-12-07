@extends('layouts.app')

@section('title', 'KMid - Komunitas Mahasiswa Inovasi Digital')
@section('page_title', 'Perpustakaan & Riset KMID')
@section('page_subtitle', 'Pusat Inovasi Teknologi, Riset Terapan, dan Perpustakaan Digital Mahasiswa')

@section('content')
<div class="space-y-10">

    <!-- Grand Hero Banner KMID -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0052D4] via-[#0b5de8] to-[#082b6b] p-8 sm:p-12 text-white shadow-xl border border-blue-400/20">
        <!-- Ambient Background Glows -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-[#FFA000]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/3 w-80 h-80 bg-[#4B8BF5]/25 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-[#FFA000] text-xs font-bold mb-5 tracking-wide">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#FFA000] animate-pulse"></span>
                    Komunitas Mahasiswa Inovasi Digital
                </div>

                <h1 class="text-3xl sm:text-5xl font-heading font-black tracking-tight leading-tight">
                    Wujudkan Inovasi <br/>
                    <span class="text-white">Teknologi</span> <span class="text-[#FFA000]">Digital</span>
                </h1>

                <p class="mt-4 text-blue-100 text-sm sm:text-base leading-relaxed font-normal">
                    Selamat datang di ekosistem resmi <strong>KMID</strong>. Wadah kolaborasi mahasiswa untuk meneliti dan membangun inovasi di bidang <em>Web Development, UI/UX Design, Artificial Intelligence</em>, dan <em>Internet of Things</em>, didukung perpustakaan digital lengkap.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('buku.index') }}" class="px-6 py-3.5 rounded-xl bg-[#FFA000] hover:bg-[#e69000] text-slate-950 font-bold text-sm shadow-lg shadow-amber-500/30 transition hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="ph-bold ph-book-open text-lg"></i>
                        Eksplorasi Katalog Buku
                    </a>
                    <a href="{{ route('anggota.pendaftaran') }}" class="px-6 py-3.5 rounded-xl bg-white hover:bg-slate-100 text-[#0052D4] font-bold text-sm shadow-md transition hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="ph-bold ph-identification-card text-lg"></i>
                        Daftar Anggota KMID
                    </a>
                    <a href="{{ route('peminjaman.create') }}" class="px-5 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-sm backdrop-blur-md border border-white/20 transition flex items-center gap-2">
                        <i class="ph-bold ph-handshake text-lg"></i>
                        Pinjam Buku
                    </a>
                </div>
            </div>

            <!-- Quick Search Card on Hero -->
            <div class="w-full lg:w-80 p-6 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl flex-shrink-0">
                <div class="flex items-center gap-2 text-[#FFA000] text-xs font-bold uppercase tracking-wider mb-2">
                    <i class="ph-bold ph-magnifying-glass text-base"></i>
                    <span>Cari Referensi Pustaka</span>
                </div>
                <p class="text-xs text-blue-100 mb-4 leading-relaxed">
                    Temukan buku acuan praktikum, materi tugas akhir, atau riset inovasi digital Anda.
                </p>
                <form action="{{ route('buku.search') }}" method="GET" class="space-y-3">
                    <div class="relative">
                        <input type="text" name="q" placeholder="Judul buku / topik riset..." class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-white text-slate-900 text-xs font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#FFA000]">
                        <i class="ph-bold ph-magnifying-glass absolute left-3 top-3 text-slate-400 text-sm"></i>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFA000] hover:bg-[#e69000] text-slate-950 font-bold text-xs transition shadow-md flex items-center justify-center gap-1.5">
                        <i class="ph-bold ph-arrow-right"></i>
                        <span>Cari di Katalog</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sistem Antrean (Laravel Queue) & Email Notifikasi Status -->
    <div class="p-4 rounded-2xl bg-gradient-to-r from-slate-900 to-indigo-950 text-white shadow-xs border border-indigo-900/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center text-xl flex-shrink-0">
                <i class="ph-bold ph-envelope-open"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-300">Laravel Queue & Mail Worker</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Siap
                    </span>
                </div>
                <p class="text-xs text-slate-300 mt-0.5">
                    Antrean Saat Ini: <strong class="text-white font-mono">{{ $total_antrean_queue }} Jobs</strong> | Driver: <code class="bg-black/30 px-1.5 py-0.5 rounded text-amber-300 font-mono text-[11px]">database</code> | Perintah Worker: <code class="bg-black/30 px-1.5 py-0.5 rounded text-cyan-300 font-mono text-[11px]">php artisan queue:work</code>
                </p>
            </div>
        </div>
        <div class="text-xs text-slate-400 flex items-center gap-2 self-end sm:self-auto">
            <span>Email bukti anggota & notifikasi diproses asinkron di background</span>
        </div>
    </div>

    <!-- Notifikasi Masuk (Laravel Notification System) -->
    @if(isset($notifikasi_list) && $notifikasi_list->count() > 0)
    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#0052D4] flex items-center justify-center text-lg">
                    <i class="ph-bold ph-bell-ringing"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Notifikasi Sistem & Pendaftaran Anggota Masuk</h3>
                    <p class="text-[11px] text-slate-500">Tersimpan di database secara otomatis melalui fitur Laravel Notification</p>
                </div>
                @if($unread_notifications_count > 0)
                    <span class="ml-2 px-2 py-0.5 text-[10px] font-bold bg-rose-500 text-white rounded-full">
                        {{ $unread_notifications_count }} Baru
                    </span>
                @endif
            </div>

            @if($unread_notifications_count > 0)
            <form action="{{ route('notifications.markRead') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-bold text-[#0052D4] hover:underline flex items-center gap-1">
                    <i class="ph-bold ph-checks"></i> Tandai Semua Dibaca
                </button>
            </form>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($notifikasi_list as $notif)
            @php
                $isUnread = is_null($notif->read_at);
            @endphp
            <div class="p-3.5 rounded-xl border {{ $isUnread ? 'bg-blue-50/40 border-blue-200' : 'bg-slate-50 border-slate-200/60' }} flex items-start gap-3 transition">
                <div class="w-8 h-8 rounded-lg {{ $isUnread ? 'bg-[#0052D4] text-white' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="ph-bold ph-user-plus text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-xs font-bold text-slate-900 truncate">{{ $notif->data['judul'] ?? 'Notifikasi Pendaftaran' }}</h4>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $notif->data['pesan'] ?? '-' }}</p>
                    <div class="mt-2 text-[10px] text-slate-500 flex items-center gap-3">
                        <span>Email: <strong class="text-slate-700">{{ $notif->data['email'] ?? '-' }}</strong></span>
                        <span>Prodi: <strong class="text-slate-700">{{ $notif->data['jurusan'] ?? '-' }}</strong></span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Card 1: Total Judul Buku -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Koleksi</span>
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="ph-bold ph-book-bookmark text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $total_buku }}</h3>
                <p class="text-xs text-slate-500 mt-1">Judul buku pustaka</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Nilai Aset:</span>
                <span class="font-bold text-slate-700">Rp {{ number_format($total_nilai_buku, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Card 2: Total Stok Fisik -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Tersedia</span>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="ph-bold ph-stack text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $total_stok }}</h3>
                <p class="text-xs text-slate-500 mt-1">Eksemplar siap dipinjam</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Ketersediaan:</span>
                <span class="font-bold text-emerald-600">Rak Terisi</span>
            </div>
        </div>

        <!-- Card 3: Peminjaman Aktif -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sedang Dipinjam</span>
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="ph-bold ph-hourglass-high text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $peminjaman_aktif }}</h3>
                <p class="text-xs text-slate-500 mt-1">Buku dalam masa pinjam</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Selesai Kembali:</span>
                <span class="font-bold text-slate-700">{{ $total_kembali }} Transaksi</span>
            </div>
        </div>

        <!-- Card 4: Total Anggota KMID -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Anggota KMID</span>
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i class="ph-bold ph-identification-card text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $total_anggota }}</h3>
                <p class="text-xs text-slate-500 mt-1">Mahasiswa terdaftar</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Pendaftaran:</span>
                <a href="{{ route('anggota.pendaftaran') }}" class="font-bold text-[#0052D4] hover:text-[#0041a8]">+ Daftar Baru</a>
            </div>
        </div>

    </div>

    <!-- 4 Pilar Divisi Inovasi & Riset KMID -->
    <div>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-heading font-extrabold text-slate-900">4 Pilar Divisi Inovasi & Riset KMID</h3>
                <p class="text-xs text-slate-500">Kolaborasi lintas bidang teknologi didukung literatur perpustakaan lengkap</p>
            </div>
            <a href="{{ route('anggota.pendaftaran') }}" class="text-xs font-bold text-[#0052D4] hover:text-[#0041a8] flex items-center gap-1">
                Daftar Anggota <i class="ph-bold ph-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($divisi_list as $divisi)
            <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-tr {{ $divisi['color'] }} text-white flex items-center justify-center text-2xl shadow-sm mb-4 group-hover:scale-105 transition-transform">
                    <i class="ph-bold {{ $divisi['icon'] }}"></i>
                </div>
                <h4 class="font-bold text-slate-900 text-sm">{{ $divisi['nama'] }}</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed line-clamp-2">{{ $divisi['desc'] }}</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Anggota Divisi:</span>
                    <span class="font-bold text-slate-700 font-mono">{{ $divisi['count'] }} Mahasiswa</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Two-Column Grid: Aktivitas Peminjaman & Koleksi Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Peminjaman Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Transaksi Peminjaman Terbaru</h3>
                    <p class="text-xs text-slate-500">Daftar sirkulasi buku yang baru saja dicatat</p>
                </div>
                <a href="{{ route('peminjaman.index') }}" class="text-xs font-bold text-[#0052D4] hover:text-[#0041a8] flex items-center gap-1">
                    Lihat Semua <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 uppercase tracking-wider font-semibold">
                            <th class="pb-3">Kode / Peminjam</th>
                            <th class="pb-3">Judul Buku</th>
                            <th class="pb-3">Tenggat Kembali</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($peminjaman_terbaru as $pinjam)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5">
                                <span class="font-bold text-slate-900 block">{{ $pinjam->kode_pinjam }}</span>
                                <span class="text-slate-500">{{ $pinjam->anggota->nama ?? '-' }}</span>
                            </td>
                            <td class="py-3.5">
                                <span class="font-medium text-slate-800 line-clamp-1">{{ $pinjam->buku->judul ?? '-' }}</span>
                                <span class="text-[11px] text-slate-400">{{ $pinjam->buku->kode_buku ?? '' }}</span>
                            </td>
                            <td class="py-3.5">
                                <span class="text-slate-600">{{ $pinjam->tanggal_kembali ? $pinjam->tanggal_kembali->format('d M Y') : '-' }}</span>
                            </td>
                            <td class="py-3.5">
                                @if($pinjam->status === 'Dipinjam')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 text-right">
                                @if($pinjam->status === 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $pinjam->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Proses pengembalian buku ini?')" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                Belum ada riwayat transaksi peminjaman.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 1 Col: Buku Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Koleksi Terbaru</h3>
                        <p class="text-xs text-slate-500">Buku yang baru ditambahkan</p>
                    </div>
                    <a href="{{ route('buku.index') }}" class="text-xs font-bold text-[#0052D4] hover:text-[#0041a8]">Katalog</a>
                </div>

                <div class="space-y-3.5">
                    @forelse($buku_terbaru as $buku)
                    <div class="p-3 rounded-xl bg-slate-50/70 border border-slate-100 flex items-center gap-3 hover:bg-slate-100/60 transition">
                        <!-- Thumbnail Sampul -->
                        <div class="w-10 h-13 rounded-lg bg-slate-100 shadow-xs flex-shrink-0 overflow-hidden border border-slate-200/80 flex items-center justify-center">
                            @if($buku->foto_url)
                                <img src="{{ $buku->foto_url }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-50 to-indigo-100 flex flex-col items-center justify-center text-blue-500 p-0.5">
                                    <i class="ph-bold ph-book text-sm"></i>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0 pr-2">
                            <span class="inline-block px-1.5 py-0.5 text-[9px] font-bold rounded-md bg-indigo-50 text-[#0052D4] mb-0.5">
                                {{ $buku->kategori }}
                            </span>
                            <h4 class="font-bold text-slate-900 text-xs line-clamp-1 leading-snug">{{ $buku->judul }}</h4>
                            <p class="text-[11px] text-slate-500 truncate">{{ $buku->penulis }}</p>
                        </div>

                        <div class="text-right flex-shrink-0">
                            <span class="text-xs font-bold {{ $buku->stok > 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                                Stok: {{ $buku->stok }}
                            </span>
                            <p class="text-[10px] text-slate-400">{{ $buku->rak ?? 'Rak Umum' }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada buku terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('buku.create') }}" class="w-full py-2.5 rounded-xl border border-dashed border-blue-300 text-[#0052D4] hover:bg-blue-50 font-semibold text-xs flex items-center justify-center gap-1.5 transition">
                    <i class="ph-bold ph-plus text-base"></i> Tambah Buku Baru
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
