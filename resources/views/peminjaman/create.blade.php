@extends('layouts.app')

@section('title', 'Catat Peminjaman Buku')
@section('page_title', 'Form Peminjaman Buku')
@section('page_subtitle', 'Catat transaksi peminjaman buku oleh anggota perpustakaan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Formulir Sirkulasi Peminjaman</h3>
                <p class="text-xs text-slate-500">Stok buku akan otomatis berkurang setelah transaksi dicatat</p>
            </div>
            <a href="{{ route('buku.index') }}" class="text-xs font-semibold text-slate-600 hover:text-brand-600 flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali
            </a>
        </div>

        <!-- Banner Informasi Syarat Peminjaman Buku -->
        <div class="mb-6 p-4 rounded-2xl bg-amber-50/90 border border-amber-200 flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-xl bg-[#FFA000] text-slate-950 flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs font-bold">
                <i class="ph-bold ph-identification-badge text-xl"></i>
            </div>
            <div class="flex-1 text-xs">
                <p class="font-bold text-slate-900 text-sm">Syarat Peminjaman Buku</p>
                <p class="text-slate-600 leading-relaxed mt-0.5">
                    Hanya mahasiswa yang telah terdaftar sebagai <strong>Anggota KMID</strong> yang dapat meminjam koleksi buku perpustakaan digital.
                </p>
                <div class="mt-2.5 flex items-center gap-2">
                    <span class="text-slate-500">Belum memiliki ID Anggota?</span>
                    <a href="{{ route('anggota.pendaftaran') }}" class="inline-flex items-center gap-1 font-bold text-[#0052D4] hover:text-[#0041a8] bg-white px-3 py-1 rounded-lg border border-blue-200 shadow-xs hover:bg-blue-50 transition">
                        <i class="ph-bold ph-user-plus text-xs"></i>
                        Daftar Anggota KMID Di Sini &rarr;
                    </a>
                </div>
            </div>
        </div>

        <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Pilih Anggota -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Pilih Anggota Peminjam <span class="text-rose-500">*</span>
                </label>
                <select name="anggota_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="">-- Pilih Anggota Terdaftar (Cari Berdasarkan Nama / ID) --</option>
                    @foreach($daftar_anggota as $anggota)
                        @php
                            $isUserMatch = auth()->check() && (auth()->user()->email === $anggota->email || auth()->user()->name === $anggota->nama);
                            $isSelected = old('anggota_id') ? (old('anggota_id') == $anggota->id) : $isUserMatch;
                        @endphp
                        <option value="{{ $anggota->id }}" {{ $isSelected ? 'selected' : '' }}>
                            {{ $anggota->nomor_anggota }} - {{ $anggota->nama }}{{ $anggota->jurusan ? ' (' . $anggota->jurusan . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="mt-1.5 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Total anggota terdaftar: {{ $daftar_anggota->count() }} orang</span>
                    <a href="{{ route('anggota.pendaftaran') }}" class="text-[#0052D4] hover:underline font-bold flex items-center gap-1">
                        <i class="ph-bold ph-plus-circle"></i> Anggota belum terdaftar? Klik di sini
                    </a>
                </div>
            </div>

            <!-- Pilih Buku -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Pilih Buku yang Dipinjam <span class="text-rose-500">*</span>
                </label>
                <select name="buku_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="">-- Pilih Koleksi Buku (Stok Tersedia) --</option>
                    @forelse($buku_tersedia as $buku)
                        <option value="{{ $buku->id }}" {{ old('buku_id', request('buku_id')) == $buku->id ? 'selected' : '' }}>
                            [{{ $buku->kode_buku ?? 'BK-'.$buku->id }}] {{ $buku->judul }} &bull; Sisa Stok: {{ $buku->stok }} ({{ $buku->rak ?? 'Rak Umum' }})
                        </option>
                    @empty
                        <option value="" disabled>Semua buku sedang habis stoknya.</option>
                    @endforelse
                </select>
            </div>

            <!-- Rentang Tanggal Pinjam -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Tanggal Pinjam <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" 
                           name="tanggal_pinjam" 
                           value="{{ old('tanggal_pinjam', $default_pinjam) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Batas Tanggal Pengembalian <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" 
                           name="tanggal_kembali" 
                           value="{{ old('tanggal_kembali', $default_kembali) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Catatan / Keperluan Peminjaman
                </label>
                <textarea name="catatan" 
                          rows="3" 
                          placeholder="Contoh: Keperluan referensi skripsi / praktikum..." 
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">{{ old('catatan') }}</textarea>
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('peminjaman.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    Simpan Transaksi Pinjam
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
