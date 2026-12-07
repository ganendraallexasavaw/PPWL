@extends('layouts.app')

@section('title', 'Sirkulasi Peminjaman Buku')
@section('page_title', 'Sirkulasi Peminjaman & Pengembalian')
@section('page_subtitle', 'Pantau status transaksi peminjaman, batas pengembalian, dan riwayat sirkulasi')

@section('content')
<div class="space-y-6">

    <!-- Status Stats Card -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                    <i class="ph-bold ph-hourglass-medium text-xl"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500">Sedang Dipinjam (Aktif)</span>
                    <h4 class="text-xl font-extrabold text-slate-900 leading-tight">{{ $count_dipinjam }} Transaksi</h4>
                </div>
            </div>
            <a href="{{ route('peminjaman.index', ['status' => 'Dipinjam']) }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-200">
                Filter Aktif
            </a>
        </div>

        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <i class="ph-bold ph-check-circle text-xl"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500">Telah Dikembalikan</span>
                    <h4 class="text-xl font-extrabold text-slate-900 leading-tight">{{ $count_dikembalikan }} Selesai</h4>
                </div>
            </div>
            <a href="{{ route('peminjaman.index', ['status' => 'Dikembalikan']) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                Filter Selesai
            </a>
        </div>
    </div>

    <!-- Filter & Action Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-4">
            
            <div class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="ph-bold ph-magnifying-glass text-lg"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari kode transaksi, peminjam, buku..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-slate-50/50">
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <select name="status" 
                        onchange="this.form.submit()" 
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-slate-50/50 text-slate-700">
                    <option value="Semua" {{ request('status') == 'Semua' ? 'selected' : '' }}>-- Semua Status --</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                </select>

                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm transition">
                    Filter
                </button>

                @if(request()->filled('search') || (request()->filled('status') && request('status') !== 'Semua'))
                    <a href="{{ route('peminjaman.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold text-sm transition">
                        Reset
                    </a>
                @endif

                <a href="{{ route('peminjaman.create') }}" class="ml-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    <i class="ph-bold ph-plus-circle text-base"></i> Transaksi Pinjam
                </a>
            </div>
        </form>
    </div>

    <!-- Circulation Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Kode Transaksi</th>
                        <th class="py-3.5 px-4">Peminjam</th>
                        <th class="py-3.5 px-4">Buku Dipinjam</th>
                        <th class="py-3.5 px-4">Tgl Pinjam</th>
                        <th class="py-3.5 px-4">Tenggat Kembali</th>
                        <th class="py-3.5 px-4">Tgl Aktual Kembali</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data_peminjaman as $index => $pinjam)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-4 px-4 text-center font-medium text-slate-400 text-xs">
                            {{ $data_peminjaman->firstItem() + $index }}
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-xs text-brand-600">
                            {{ $pinjam->kode_pinjam }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-bold text-slate-900 block">{{ $pinjam->anggota->nama ?? '-' }}</span>
                            <span class="text-xs text-slate-400 font-mono">{{ $pinjam->anggota->nomor_anggota ?? '' }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-medium text-slate-800 block line-clamp-1">{{ $pinjam->buku->judul ?? '-' }}</span>
                            <span class="text-xs text-brand-600 font-mono">{{ $pinjam->buku->kode_buku ?? '' }}</span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-600">
                            {{ $pinjam->tanggal_pinjam ? $pinjam->tanggal_pinjam->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-4 px-4 text-xs font-semibold {{ $pinjam->status === 'Dipinjam' && $pinjam->tanggal_kembali < now() ? 'text-rose-600' : 'text-slate-700' }}">
                            {{ $pinjam->tanggal_kembali ? $pinjam->tanggal_kembali->format('d/m/Y') : '-' }}
                            @if($pinjam->status === 'Dipinjam' && $pinjam->tanggal_kembali < now())
                                <span class="block text-[10px] text-rose-500 font-bold uppercase">Terlambat</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-500">
                            {{ $pinjam->tanggal_pengembalian ? $pinjam->tanggal_pengembalian->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($pinjam->status === 'Dipinjam')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                    Dipinjam
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="ph-bold ph-check text-xs mr-1"></i>
                                    Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                @if($pinjam->status === 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $pinjam->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah buku ini sudah dikembalikan oleh peminjam?');">
                                        @csrf
                                        <button type="submit" 
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition">
                                            <i class="ph-bold ph-arrow-u-up-left"></i> Kembalikan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('peminjaman.destroy', $pinjam->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan transaksi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-slate-600 transition"
                                            title="Hapus Transaksi">
                                        <i class="ph-bold ph-trash text-base"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-slate-400">
                            <i class="ph-duotone ph-handshake text-4xl text-slate-300 block mb-2"></i>
                            Tidak ada transaksi peminjaman yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($data_peminjaman->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $data_peminjaman->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
