@extends('layouts.app')

@section('title', 'Tambah Buku Baru')
@section('page_title', 'Tambah Koleksi Buku')
@section('page_subtitle', 'Masukkan rincian informasi buku baru ke dalam database katalog')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Formulir Tambah Buku</h3>
                <p class="text-xs text-slate-500">Kolom bertanda (*) wajib diisi</p>
            </div>
            <a href="{{ route('buku.index') }}" class="text-xs font-semibold text-slate-600 hover:text-brand-600 flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali ke Katalog
            </a>
        </div>

        {{-- Menampilkan Error Validasi Sesuai Modul Praktikum BAB VI (Halaman 5) --}}
        @if (isset($errors) && count($errors) > 0)
            <div class="alert alert-danger mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                <div class="flex items-center gap-2 font-bold text-sm mb-2">
                    <i class="ph-bold ph-warning-circle text-lg text-rose-600"></i>
                    <span>Terjadi kesalahan pengisian form (Validasi Input):</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-rose-700 ml-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Kode Buku -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kode Buku <span class="text-slate-400 font-normal">(Otomatis jika kosong)</span>
                    </label>
                    <input type="text" 
                           name="kode_buku" 
                           value="{{ old('kode_buku') }}" 
                           placeholder="Contoh: BK-001" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kategori Buku <span class="text-rose-500">*</span>
                    </label>
                    <select name="kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori_pilihan as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Judul Buku -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Judul Lengkap Buku <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="judul" 
                           value="{{ old('judul') }}" 
                           required 
                           placeholder="Contoh: Pemrograman Web dengan Laravel" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Penulis (Maks 30 Karakter Sesuai Validasi Praktikum) -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Penulis / Pengarang <span class="text-rose-500">*</span> <span class="text-slate-400 font-normal">(Maks. 30 karakter)</span>
                    </label>
                    <input type="text" 
                           name="penulis" 
                           value="{{ old('penulis') }}" 
                           maxlength="30"
                           required 
                           placeholder="Contoh: Taylor Otwell" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Harga Buku (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           name="harga" 
                           value="{{ old('harga') }}" 
                           min="0" 
                           required 
                           placeholder="Contoh: 125000" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Tanggal Terbit (Datepicker Sesuai Panduan Praktikum BAB VI Halaman 2 & 3) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Tanggal Terbit <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="tgl_terbit" 
                           name="tgl_terbit" 
                           value="{{ old('tgl_terbit') }}" 
                           required 
                           class="date form-control w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none bg-slate-50/50" 
                           placeholder="yyyy/mm/dd">
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Jumlah Stok Buku <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           name="stok" 
                           value="{{ old('stok', 1) }}" 
                           min="0" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Lokasi Rak -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Lokasi Rak
                    </label>
                    <input type="text" 
                           name="rak" 
                           value="{{ old('rak') }}" 
                           placeholder="Contoh: Rak B-02" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Deskripsi -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Deskripsi / Sinopsis Singkat
                    </label>
                    <textarea name="deskripsi" 
                              rows="3" 
                              placeholder="Keterangan singkat tentang isi buku..." 
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- Foto Sampul Buku (Cover) -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto Sampul Buku (Cover Image)
                    </label>
                    <div class="p-5 border-2 border-dashed border-slate-200 hover:border-brand-400 rounded-2xl bg-slate-50/60 transition group">
                        <div class="flex flex-col sm:flex-row items-center gap-5">
                            <!-- Preview Box -->
                            <div id="preview-wrapper" class="w-28 h-36 rounded-xl bg-white border border-slate-200 shadow-xs flex flex-col items-center justify-center overflow-hidden flex-shrink-0 relative">
                                <img id="cover-preview" src="" alt="Pratinjau Sampul" class="w-full h-full object-cover hidden">
                                <div id="preview-placeholder" class="flex flex-col items-center justify-center p-2 text-center text-slate-400">
                                    <i class="ph-duotone ph-image text-3xl mb-1 text-slate-300"></i>
                                    <span class="text-[10px] font-semibold leading-tight">Belum Ada Foto</span>
                                </div>
                            </div>

                            <!-- Upload Info & Controls -->
                            <div class="flex-1 space-y-2 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                    <label for="foto-input" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:border-brand-500 hover:text-brand-600 text-slate-700 font-bold text-xs shadow-xs transition">
                                        <i class="ph-bold ph-upload-simple text-sm text-brand-600"></i>
                                        Pilih Berkas Foto
                                    </label>
                                    <button type="button" id="reset-foto-btn" onclick="resetFotoInput()" class="hidden px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold text-xs transition">
                                        <i class="ph-bold ph-trash"></i> Hapus
                                    </button>
                                </div>
                                <input type="file" 
                                       id="foto-input" 
                                       name="foto" 
                                       accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                                       class="hidden"
                                       onchange="handleFotoPreview(this)">
                                <p class="text-xs text-slate-500">
                                    Format berkas: <strong>JPG, JPEG, PNG, WEBP, GIF</strong> (Maks. <strong>2 MB</strong>).
                                </p>
                                <p class="text-[11px] text-slate-400">
                                    Foto sampul akan ditampilkan di katalog buku dan dashboard perpustakaan digital.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Submit Button Bar -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('buku.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/25 transition">
                    Simpan Buku
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    function handleFotoPreview(input) {
        const preview = document.getElementById('cover-preview');
        const placeholder = document.getElementById('preview-placeholder');
        const resetBtn = document.getElementById('reset-foto-btn');

        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Validasi ukuran sisi klien (maks 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal ukuran adalah 2 MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                resetBtn.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }

    function resetFotoInput() {
        const input = document.getElementById('foto-input');
        const preview = document.getElementById('cover-preview');
        const placeholder = document.getElementById('preview-placeholder');
        const resetBtn = document.getElementById('reset-foto-btn');

        input.value = '';
        preview.src = '';
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
        resetBtn.classList.add('hidden');
    }
</script>
@endsection
