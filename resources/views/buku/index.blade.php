@extends('layouts.app')

@section('title', 'Katalog Data Buku')
@section('page_title', 'Katalog Data Buku')
@section('page_subtitle', 'Manajemen data koleksi buku perpustakaan (CRUD Lengkap)')

@section('content')
<div class="space-y-6">

    <!-- Flash Message Sesuai Panduan Praktikum BAB VI (Halaman 4 & 7) -->
    @if(Session::has('pesan'))
        <div class="alert alert-success p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm flex items-center gap-3">
            <i class="ph-bold ph-check-circle text-2xl text-emerald-600"></i>
            <div class="font-semibold text-sm">{{ Session::get('pesan') }}</div>
        </div>
    @endif

    <!-- Practical Assignment Summary Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center flex-shrink-0">
                <i class="ph-bold ph-books text-2xl"></i>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Jumlah Data Buku</span>
                <h4 class="text-xl font-extrabold text-slate-900 leading-tight">{{ $jumlah_buku }} Judul</h4>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <i class="ph-bold ph-stack text-2xl"></i>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Total Stok Fisik</span>
                <h4 class="text-xl font-extrabold text-slate-900 leading-tight">{{ $total_stok }} Eksemplar</h4>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <i class="ph-bold ph-coins text-2xl"></i>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Total Harga / Nilai Aset</span>
                <h4 class="text-xl font-extrabold text-slate-900 leading-tight">Rp {{ number_format($total_harga, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <!-- Filter & Action Card dengan Search Box Sesuai Tugas Praktikum 6.4 No 3 -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            
            <!-- Search Form Sesuai Modul: route('buku.search'), name="kata" -->
            <form action="{{ route('buku.search') }}" method="get" class="w-full md:w-auto flex-1 max-w-lg">
                @csrf
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <i class="ph-bold ph-magnifying-glass text-lg"></i>
                    </span>
                    <input type="text" 
                           name="kata" 
                           class="form-control w-full pl-10 pr-24 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-slate-50/50" 
                           placeholder="Cari ..." 
                           value="{{ request('kata') }}">
                    <button type="submit" class="absolute inset-y-1 right-1 px-3.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-semibold text-xs transition">
                        Cari
                    </button>
                </div>
            </form>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                @auth
                    @if(Auth::user()->isAdmin() || (Auth::user()->level ?? Auth::user()->role) === 'admin')
                    <a href="{{ route('buku.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                        <i class="ph-bold ph-plus text-base"></i> Tambah Buku
                    </a>
                    @else
                    <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                        <i class="ph-bold ph-handshake text-base"></i> Pinjam Buku
                    </a>
                    @endif
                @else
                <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    <i class="ph-bold ph-handshake text-base"></i> Pinjam Buku
                </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Books Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm table table-striped">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Judul & Penulis</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-center">Tgl. Terbit</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-4 text-right">Harga</th>
                        <th class="py-3.5 px-4">Rak</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data_buku as $index => $buku)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-4 px-4 text-center font-medium text-slate-400 text-xs">
                            {{ ++$no }}
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-xs text-brand-600">
                            {{ $buku->kode_buku ?? 'BK-' . $buku->id }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <!-- Thumbnail Sampul Buku -->
                                <div class="w-11 h-14 rounded-lg bg-slate-100 shadow-xs flex-shrink-0 overflow-hidden border border-slate-200/80 flex items-center justify-center">
                                    @if($buku->foto_url)
                                        <img src="{{ $buku->foto_url }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-50 to-indigo-100 flex flex-col items-center justify-center text-blue-500 p-1">
                                            <i class="ph-bold ph-book text-base"></i>
                                            <span class="text-[8px] font-extrabold uppercase mt-0.5 tracking-tighter text-blue-600">KMID</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-900 block">{{ $buku->judul }}</span>
                                    <span class="text-xs text-slate-500">Penulis: {{ $buku->penulis }}</span>
                                    @if($buku->deskripsi)
                                        <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1 italic">{{ $buku->deskripsi }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-brand-700 border border-indigo-100">
                                {{ $buku->kategori }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center text-xs text-slate-600 font-medium">
                            {{-- Format tanggal tgl_terbit sesuai Modul BAB VI: $buku->tgl_terbit->format('d/m/Y') --}}
                            {{ $buku->tgl_terbit ? $buku->tgl_terbit->format('d/m/Y') : ($buku->tahun_terbit ?? '-') }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($buku->stok > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $buku->stok }} Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    Habis
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right font-medium text-slate-700">
                            {{-- Format harga rupiah number_format($buku->harga, 0, ',', '.') --}}
                            Rp {{ number_format($buku->harga, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-600 font-medium">
                            <span class="px-2 py-1 rounded bg-slate-100 text-slate-700">
                                {{ $buku->rak ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @auth
                                @if(Auth::user()->isAdmin() || (Auth::user()->level ?? Auth::user()->role) === 'admin')
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('buku.edit', $buku->id) }}" 
                                       class="p-2 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-700 text-slate-600 transition"
                                       title="Edit Data Buku">
                                        <i class="ph-bold ph-pencil-simple text-base"></i>
                                    </a>

                                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku \'{{ $buku->judul }}\'?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-slate-600 transition"
                                                title="Hapus Buku">
                                            <i class="ph-bold ph-trash text-base"></i>
                                        </button>
                                    </form>
                                </div>
                                @else
                                <a href="{{ route('peminjaman.create') }}" 
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-[#0052D4] hover:bg-blue-100 text-xs font-bold transition">
                                    <i class="ph-bold ph-handshake"></i> Pinjam
                                </a>
                                @endif
                            @else
                            <a href="{{ route('peminjaman.create') }}" 
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-[#0052D4] hover:bg-blue-100 text-xs font-bold transition">
                                <i class="ph-bold ph-handshake"></i> Pinjam
                            </a>
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-slate-400">
                            <i class="ph-duotone ph-book-open text-4xl text-slate-300 block mb-2"></i>
                            Tidak ada data buku yang tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                <!-- Table Footer Summary (Preserves Tugas Praktikum requirements) -->
                <tfoot>
                    <tr class="bg-slate-50 border-t-2 border-slate-200 text-xs font-bold text-slate-700">
                        <td colspan="5" class="py-3 px-4 text-right">Jumlah Total Data Koleksi Buku:</td>
                        <td class="py-3 px-4 text-center text-brand-600 font-extrabold">{{ $jumlah_buku }} Judul</td>
                        <td class="py-3 px-4 text-right text-emerald-600 font-extrabold">Rp {{ number_format($total_harga, 0, ',', '.') }}</td>
                        <td colspan="2" class="py-3 px-4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Pagination & Jumlah Buku Sesuai Modul BAB VI Halaman 6 -->
        <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                {{ $data_buku->links() }}
            </div>
            <div class="text-sm font-semibold text-slate-700">
                <strong>Jumlah Buku: {{ $jumlah_buku }}</strong>
            </div>
        </div>
    </div>

</div>
@endsection
