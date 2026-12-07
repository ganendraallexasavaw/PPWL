@extends('layouts.app')

@section('title', 'Pencarian Buku')
@section('page_title', 'Hasil Pencarian Katalog Buku')
@section('page_subtitle', 'Pencarian buku berdasarkan kata kunci: "' . ($cari ?? '') . '"')

@section('content')
<div class="space-y-6">

    <!-- Flash Message Sesuai Panduan Praktikum BAB VI -->
    @if(Session::has('pesan'))
        <div class="alert alert-success p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
            {{ Session::get('pesan') }}
        </div>
    @endif

    <!-- Form Search Sesuai Modul Praktikum BAB VI -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <form action="{{ route('buku.search') }}" method="get" class="w-full flex flex-col sm:flex-row items-center gap-3">
                @csrf
                <div class="relative flex-1 w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <i class="ph-bold ph-magnifying-glass text-lg"></i>
                    </span>
                    <input type="text" 
                           name="kata" 
                           value="{{ $cari ?? '' }}" 
                           class="form-control w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-slate-50/50" 
                           placeholder="Cari judul atau penulis buku...">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition shadow-sm">
                        Cari Buku
                    </button>
                    <a href="/buku" class="btn btn-warning px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition">
                        Reset / Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Potongan code tugas praktikum: cek keberadaan data pencarian --}}
    @if(count($data_buku))
        <div class="alert alert-success p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm flex items-center gap-2">
            <i class="ph-bold ph-check-circle text-xl text-emerald-600"></i>
            <div>
                Ditemukan <strong>{{ count($data_buku) }}</strong> data dengan kata: <strong>{{ $cari }}</strong>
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
                        @foreach($data_buku as $index => $buku)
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
                                Rp {{ number_format($buku->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-600 font-medium">
                                <span class="px-2 py-1 rounded bg-slate-100 text-slate-700">
                                    {{ $buku->rak ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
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
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination & Info Jumlah Buku Sesuai Modul -->
            <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div>
                    <div>{{ $data_buku->links() }}</div>
                </div>
                <div>
                    <strong>Jumlah Buku Ditemukan: {{ $jumlah_buku }}</strong>
                </div>
            </div>
        </div>

    @else
        <div class="alert alert-warning p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
            <h4 class="text-lg font-bold mb-2">Data {{ $cari }} tidak ditemukan</h4>
            <p class="text-sm text-amber-800 mb-4">Tidak ada judul buku atau nama penulis yang sesuai dengan kata kunci pencarian Anda.</p>
            <a href="/buku" class="btn btn-warning inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition shadow-sm">
                <i class="ph-bold ph-arrow-left"></i> Kembali ke Katalog Buku
            </a>
        </div>
    @endif

</div>
@endsection
