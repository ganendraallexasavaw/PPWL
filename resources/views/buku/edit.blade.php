@extends('layouts.app')

@section('title', 'Edit Data Buku')
@section('page_title', 'Perbarui Data Buku')
@section('page_subtitle', 'Ubah data dan rincian informasi koleksi buku')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Formulir Edit Buku: {{ $buku->judul }}</h3>
                <p class="text-xs text-slate-500">Perbarui kolom yang ingin diubah</p>
            </div>
            <a href="{{ route('buku.index') }}" class="text-xs font-semibold text-slate-600 hover:text-brand-600 flex items-center gap-1">
                <i class="ph-bold ph-arrow-left text-sm"></i> Kembali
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

        <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Kode Buku -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kode Buku
                    </label>
                    <input type="text" 
                           name="kode_buku" 
                           value="{{ old('kode_buku', $buku->kode_buku) }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kategori Buku <span class="text-rose-500">*</span>
                    </label>
                    <select name="kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        @foreach($kategori_pilihan as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $buku->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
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
                           value="{{ old('judul', $buku->judul) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Penulis -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Penulis / Pengarang <span class="text-rose-500">*</span> <span class="text-slate-400 font-normal">(Maks. 30 karakter)</span>
                    </label>
                    <input type="text" 
                           name="penulis" 
                           value="{{ old('penulis', $buku->penulis) }}" 
                           maxlength="30"
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Harga Buku (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           name="harga" 
                           value="{{ old('harga', $buku->harga) }}" 
                           min="0" 
                           required 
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
                           value="{{ old('tgl_terbit', $buku->tgl_terbit ? $buku->tgl_terbit->format('Y/m/d') : '') }}" 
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
                           value="{{ old('stok', $buku->stok) }}" 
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
                           value="{{ old('rak', $buku->rak) }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <!-- Deskripsi -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Deskripsi / Sinopsis Singkat
                    </label>
                    <textarea name="deskripsi" 
                              rows="3" 
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                </div>

                <!-- Foto Sampul Buku (Cover Image) -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto Sampul Buku (Cover Image)
                    </label>
                    <div class="p-5 border-2 border-dashed border-slate-200 hover:border-brand-400 rounded-2xl bg-slate-50/60 transition group">
                        <div class="flex flex-col sm:flex-row items-center gap-5">
                            
                            <!-- Box Pratinjau Foto -->
                            <div id="preview-wrapper" class="w-28 h-36 rounded-xl bg-white border border-slate-200 shadow-xs flex flex-col items-center justify-center overflow-hidden flex-shrink-0 relative">
                                <img id="cover-preview" 
                                     src="{{ $buku->foto_url ?? '' }}" 
                                     alt="Sampul {{ $buku->judul }}" 
                                     class="w-full h-full object-cover {{ $buku->foto_url ? '' : 'hidden' }}">
                                
                                <div id="preview-placeholder" class="flex flex-col items-center justify-center p-2 text-center text-slate-400 {{ $buku->foto_url ? 'hidden' : '' }}">
                                    <i class="ph-duotone ph-image text-3xl mb-1 text-slate-300"></i>
                                    <span class="text-[10px] font-semibold leading-tight">Belum Ada Foto</span>
                                </div>
                            </div>

                            <!-- Tombol & Opsi Upload -->
                            <div class="flex-1 space-y-3 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                    <label for="foto-input" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:border-brand-500 hover:text-brand-600 text-slate-700 font-bold text-xs shadow-xs transition">
                                        <i class="ph-bold ph-upload-simple text-sm text-brand-600"></i>
                                        <span>{{ $buku->foto ? 'Ganti Foto Sampul' : 'Unggah Foto Sampul' }}</span>
                                    </label>

                                    <button type="button" id="batal-ganti-btn" onclick="resetEditFoto()" class="hidden px-3 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-xs transition">
                                        Batal Ganti
                                    </button>
                                </div>

                                <input type="file" 
                                       id="foto-input" 
                                       name="foto" 
                                       accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                                       class="hidden"
                                       onchange="handleEditFotoPreview(this)">

                                @if($buku->foto)
                                <div class="pt-1">
                                    <label class="inline-flex items-center gap-2 text-xs text-rose-600 font-semibold cursor-pointer">
                                        <input type="checkbox" name="hapus_foto" value="1" class="rounded border-rose-300 text-rose-600 focus:ring-rose-400">
                                        <span>Hapus foto sampul saat ini (Gunakan sampul bawaan/default)</span>
                                    </label>
                                </div>
                                @endif

                                <p class="text-xs text-slate-500">
                                    Format berkas: <strong>JPG, JPEG, PNG, WEBP, GIF</strong> (Maks. <strong>2 MB</strong>).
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
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    const originalFotoUrl = "{{ $buku->foto_url ?? '' }}";

    function handleEditFotoPreview(input) {
        const preview = document.getElementById('cover-preview');
        const placeholder = document.getElementById('preview-placeholder');
        const batalBtn = document.getElementById('batal-ganti-btn');

        if (input.files && input.files[0]) {
            const file = input.files[0];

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
                batalBtn.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }

    function resetEditFoto() {
        const input = document.getElementById('foto-input');
        const preview = document.getElementById('cover-preview');
        const placeholder = document.getElementById('preview-placeholder');
        const batalBtn = document.getElementById('batal-ganti-btn');

        input.value = '';
        batalBtn.classList.add('hidden');

        if (originalFotoUrl) {
            preview.src = originalFotoUrl;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }
</script>
@endsection
