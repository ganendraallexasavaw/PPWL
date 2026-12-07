@extends('layouts.app')

@section('title', 'Edit Pengguna - ' . $user->name)
@section('page_title', 'Edit Pengguna')
@section('page_subtitle', 'Perbarui data akun pengguna dan level hak akses')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Perbarui Akun Pengguna</h3>
                <p class="text-xs text-slate-500">Edit informasi identitas dan tingkat level hak akses</p>
            </div>
            <a href="{{ route('user.index') }}" class="text-xs font-semibold text-slate-600 hover:text-[#0052D4] flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali
            </a>
        </div>

        <form action="{{ route('user.update', $user->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name', $user->name) }}" 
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
                       value="{{ old('email', $user->email) }}" 
                       required 
                       placeholder="user@kmid.or.id" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none">
            </div>

            <!-- Level / Hak Akses -->
            @php
                $currentLevel = old('level', $user->level ?? $user->role ?? 'user');
            @endphp
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Level Hak Akses <span class="text-rose-500">*</span>
                </label>
                <select name="level" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none bg-white">
                    <option value="user" {{ $currentLevel === 'user' ? 'selected' : '' }}>User (Mahasiswa / Pengguna Biasa)</option>
                    <option value="admin" {{ $currentLevel === 'admin' ? 'selected' : '' }}>Admin (Administrator Perpustakaan)</option>
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Mengubah level akan memengaruhi hak akses menu pengguna secara langsung.</p>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-4">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <i class="ph-bold ph-key text-base text-[#0052D4]"></i>
                    <span>Ubah Kata Sandi (Kosongkan jika tidak ingin mengubah)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kata Sandi Baru -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Kata Sandi Baru
                        </label>
                        <input type="password" 
                               name="password" 
                               placeholder="Biarkan kosong jika tetap" 
                               class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none bg-white">
                    </div>

                    <!-- Konfirmasi Kata Sandi Baru -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input type="password" 
                               name="password_confirmation" 
                               placeholder="Ulangi kata sandi baru" 
                               class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#0052D4] focus:outline-none bg-white">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('user.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0052D4] hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-500/25 transition">
                    Perbarui Pengguna
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

