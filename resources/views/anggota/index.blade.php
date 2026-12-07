@extends('layouts.app')

@section('title', 'Data Anggota Perpustakaan')
@section('page_title', 'Data Anggota')
@section('page_subtitle', 'Kelola data identitas dan status peminjaman anggota perpustakaan')

@section('content')
<div class="space-y-6">

    <!-- Top Card: Search & Action -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
        <form action="{{ route('anggota.index') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            
            <div class="relative w-full sm:w-96">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="ph-bold ph-magnifying-glass text-lg"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari nomor anggota, nama, email..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-slate-50/50">
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm transition">
                    Cari
                </button>

                @if(request()->filled('search'))
                    <a href="{{ route('anggota.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold text-sm transition">
                        Reset
                    </a>
                @endif

                <a href="{{ route('anggota.create') }}" class="ml-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    <i class="ph-bold ph-user-plus text-base"></i> Tambah Anggota
                </a>
            </div>
        </form>
    </div>

    <!-- Members Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">No. Anggota</th>
                        <th class="py-3.5 px-4">Nama Lengkap</th>
                        <th class="py-3.5 px-4">Jurusan</th>
                        <th class="py-3.5 px-4">Kontak</th>
                        <th class="py-3.5 px-4 text-center">Pinjaman Aktif</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data_anggota as $index => $anggota)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-4 px-4 text-center font-medium text-slate-400 text-xs">
                            {{ $data_anggota->firstItem() + $index }}
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-xs text-[#0F52BA]">
                            {{ $anggota->nomor_anggota }}
                        </td>
                        <td class="py-4 px-4 font-bold text-slate-900">
                            {{ $anggota->nama }}
                        </td>
                        <td class="py-4 px-4 text-xs">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-semibold text-[11px] bg-slate-100 text-slate-700">
                                {{ $anggota->jurusan ?? 'Mahasiswa' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-xs">
                            <span class="block text-slate-800 font-medium">{{ $anggota->email ?? '-' }}</span>
                            <span class="text-slate-400">{{ $anggota->no_telp ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($anggota->peminjaman_aktif_count > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $anggota->peminjaman_aktif_count }} Buku
                                </span>
                            @else
                                <span class="text-xs text-slate-400">Tidak ada</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('anggota.edit', $anggota->id) }}" 
                                   class="p-2 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-700 text-slate-600 transition"
                                   title="Edit Data Anggota">
                                    <i class="ph-bold ph-pencil-simple text-base"></i>
                                </a>

                                <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data anggota \'{{ $anggota->nama }}\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-slate-600 transition"
                                            title="Hapus Anggota">
                                        <i class="ph-bold ph-trash text-base"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            <i class="ph-duotone ph-users text-4xl text-slate-300 block mb-2"></i>
                            Tidak ada data anggota ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($data_anggota->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $data_anggota->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
