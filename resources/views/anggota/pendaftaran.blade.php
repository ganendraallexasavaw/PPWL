@extends('layouts.app')

@section('title', 'Pendaftaran Anggota KMID - Perpustakaan Digital')
@section('page_title', 'Pendaftaran Anggota KMID')
@section('page_subtitle', 'Daftarkan diri Anda untuk mendapatkan nomor anggota dan hak akses peminjaman koleksi buku perpustakaan digital')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">

        <!-- Header Card Gradient KMID -->
        <div class="bg-gradient-to-r from-[#0052D4] via-[#1E6BFF] to-[#0052D4] p-8 text-white relative">
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#FFA000]/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-3xl flex-shrink-0">
                        <i class="ph-bold ph-identification-card"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-heading font-extrabold text-white">Formulir Pendaftaran Anggota KMID</h3>
                        <p class="text-blue-100 text-xs mt-0.5">Komunitas Mahasiswa Inovasi Digital & Pustaka</p>
                    </div>
                </div>
                <div class="px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[#FFA000] text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-[#FFA000] inline-block mr-1 animate-pulse"></span>
                    ID: KMID-{{ date('Y') }}-xxx
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <form action="{{ route('anggota.pendaftaran.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <!-- Info Box -->
            <div class="p-4 rounded-xl bg-blue-50/80 border border-blue-200 text-xs text-blue-900 flex items-start gap-2.5">
                <i class="ph-bold ph-info text-[#0052D4] text-base flex-shrink-0 mt-0.5"></i>
                <span>Setelah formulir dikirim, sistem akan membuatkan akun anggota, mengirimkan tanda bukti keanggotaan ke email Anda via <strong>Laravel Queue</strong>, dan Anda dapat langsung meminjam buku pustaka.</span>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Lengkap Mahasiswa <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       required 
                       placeholder="Contoh: Muhammad Bintang Pratama" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
            </div>

            <!-- Email & No Telp -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="nama@email.com" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
                    <span class="text-[10px] text-slate-400 mt-1 block">Tanda bukti anggota & notifikasi peminjaman akan dikirim ke email ini.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        No. WhatsApp / Telepon <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="no_telp" 
                           value="{{ old('no_telp') }}" 
                           required 
                           placeholder="08123456789" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
                </div>
            </div>

            <!-- Program Studi / Jurusan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Program Studi / Jurusan
                </label>
                <input type="text" 
                       name="jurusan" 
                       value="{{ old('jurusan') }}" 
                       placeholder="Contoh: Teknologi Rekayasa Perangkat Lunak / Teknik Informatika" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Alamat Domisili
                </label>
                <textarea name="alamat" 
                          rows="3" 
                          placeholder="Alamat tempat tinggal / kost mahasiswa..." 
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">{{ old('alamat') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
                    &larr; Kembali ke Dashboard
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#0052D4] hover:bg-blue-800 text-white font-bold text-sm shadow-md shadow-blue-700/30 transition flex items-center gap-2">
                    <span>Daftar Anggota KMID Sekarang</span>
                    <i class="ph-bold ph-paper-plane-tilt"></i>
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
