@extends('layouts.app')

@section('title', 'Edit Data Anggota')
@section('page_title', 'Perbarui Data Anggota')
@section('page_subtitle', 'Ubah data dan kontak anggota perpustakaan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Edit Anggota: {{ $anggota->nama }}</h3>
                <p class="text-xs text-slate-500">Perbarui informasi anggota</p>
            </div>
            <a href="{{ route('anggota.index') }}" class="text-xs font-semibold text-slate-600 hover:text-brand-600 flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali
            </a>
        </div>

        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nomor Anggota -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nomor Anggota <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nomor_anggota" 
                       value="{{ old('nomor_anggota', $anggota->nomor_anggota) }}" 
                       required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nama" 
                       value="{{ old('nama', $anggota->nama) }}" 
                       required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>

            <!-- Program Studi / Jurusan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Program Studi / Jurusan
                </label>
                <input type="text" 
                       name="jurusan" 
                       value="{{ old('jurusan', $anggota->jurusan) }}" 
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
                           value="{{ old('email', $anggota->email) }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- No Telp -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        No. Telepon / WhatsApp
                    </label>
                    <input type="text" 
                           name="no_telp" 
                           value="{{ old('no_telp', $anggota->no_telp) }}" 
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
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">{{ old('alamat', $anggota->alamat) }}</textarea>
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('anggota.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    Perbarui Anggota
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
