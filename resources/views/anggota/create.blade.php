@extends('layouts.app')

@section('title', 'Tambah Anggota Baru')
@section('page_title', 'Pendaftaran Anggota')
@section('page_subtitle', 'Daftarkan anggota perpustakaan baru untuk mendapatkan hak akses peminjaman')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Formulir Pendaftaran Anggota</h3>
                <p class="text-xs text-slate-500">Lengkapi data pribadi anggota</p>
            </div>
            <a href="{{ route('anggota.index') }}" class="text-xs font-semibold text-slate-600 hover:text-brand-600 flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali
            </a>
        </div>

        <form action="{{ route('anggota.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Nomor Anggota -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nomor Anggota <span class="text-slate-400 font-normal">(Otomatis jika dikosongkan)</span>
                </label>
                <input type="text" 
                       name="nomor_anggota" 
                       value="{{ old('nomor_anggota') }}" 
                       placeholder="Contoh: AGT-2026-005" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       required 
                       placeholder="Contoh: Muhammad Rizky" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>

            <!-- Program Studi / Jurusan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Program Studi / Jurusan
                </label>
                <input type="text" 
                       name="jurusan" 
                       value="{{ old('jurusan') }}" 
                       placeholder="Contoh: Teknik Informatika" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="nama@student.univ.ac.id" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- No Telp -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        No. Telepon / WhatsApp
                    </label>
                    <input type="text" 
                           name="no_telp" 
                           value="{{ old('no_telp') }}" 
                           placeholder="08123456789" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Alamat Domisili
                </label>
                <textarea name="alamat" 
                          rows="3" 
                          placeholder="Alamat lengkap tempat tinggal anggota..." 
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">{{ old('alamat') }}</textarea>
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('anggota.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    Daftarkan Anggota
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
