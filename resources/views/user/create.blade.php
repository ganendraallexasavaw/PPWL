@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru - Praktikum Bab VIII')
@section('page_title', 'Tambah Pengguna Baru')
@section('page_subtitle', 'Daftarkan akun pengguna baru beserta penetapan hak akses level')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Formulir Tambah Pengguna</h3>
                <p class="text-xs text-slate-500">Lengkapi data akun dan pilih tingkat akses pengguna</p>
            </div>
            <a href="{{ route('user.index') }}" class="text-xs font-semibold text-slate-600 hover:text-[#0052D4] flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali
            </a>
        </div>

        <form action="{{ route('user.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       placeholder="Contoh: Budi Santoso" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <input type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="user@kmid.or.id" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
            </div>

            <!-- Level / Hak Akses -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Level Hak Akses <span class="text-rose-500">*</span>
                </label>
                <select name="level" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none bg-white">
                    <option value="">-- Pilih Level Pengguna --</option>
                    <option value="user" {{ old('level') == 'user' ? 'selected' : '' }}>User (Mahasiswa / Pengguna Biasa)</option>
                    <option value="admin" {{ old('level') == 'admin' ? 'selected' : '' }}>Admin (Administrator Perpustakaan)</option>
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Admin memiliki akses penuh ke seluruh menu; User hanya memiliki hak akses katalog & peminjaman.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Kata Sandi -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           required 
                           placeholder="Minimal 6 karakter" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           required 
                           placeholder="Ulangi kata sandi" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('user.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0052D4] hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-500/25 transition">
                    Simpan Pengguna
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

