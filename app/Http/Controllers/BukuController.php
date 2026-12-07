<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menerapkan middleware untuk melindungi aksi CRUD buku (Bab VIII.3.A)
     * Hanya admin yang dapat menambah, mengedit, dan menghapus buku.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->except(['index', 'search']);
    }

    /**
     * Menampilkan daftar buku dengan Pagination (Sesuai Modul BAB VI)
     */
    public function index(Request $request)
    {
        $batas = 5;
        $jumlah_buku = Buku::count();
        $data_buku = Buku::orderBy('id', 'desc')->paginate($batas);
        $no = $batas * ($data_buku->currentPage() - 1);

        // Perhitungan untuk ringkasan kartu informasi
        $total_harga = Buku::sum('harga');
        $total_stok = Buku::sum('stok');
        $list_kategori = Buku::select('kategori')->distinct()->pluck('kategori');

        return view('buku.index', compact(
            'data_buku',
            'no',
            'jumlah_buku',
            'total_harga',
            'total_stok',
            'list_kategori'
        ));
    }

    /**
     * Fitur Pencarian Buku (Tugas Praktikum 6.4 No 3)
     */
    public function search(Request $request)
    {
        $batas = 5;
        $cari = $request->kata;
        $data_buku = Buku::where('judul', 'like', "%".$cari."%")
            ->orWhere('penulis', 'like', "%".$cari."%")
            ->paginate($batas);
        
        $data_buku->appends(['kata' => $cari]);
        $jumlah_buku = $data_buku->count();
        $no = $batas * ($data_buku->currentPage() - 1);

        $total_harga = Buku::sum('harga');
        $total_stok = Buku::sum('stok');
        $list_kategori = Buku::select('kategori')->distinct()->pluck('kategori');

        return view('buku.search', compact(
            'jumlah_buku',
            'data_buku',
            'no',
            'cari',
            'total_harga',
            'total_stok',
            'list_kategori'
        ));
    }

    /**
     * Menampilkan form tambah buku baru
     */
    public function create()
    {
        $kategori_pilihan = ['Teknologi', 'Sains', 'Sastra', 'Fiksi', 'Sejarah', 'Bisnis', 'Pengembangan Diri', 'Agama', 'Umum'];
        return view('buku.create', compact('kategori_pilihan'));
    }

    /**
     * Menyimpan data buku baru dengan Validasi & Flash Message (Tugas Praktikum 6.4 No 1 & 2)
     */
    public function store(Request $request)
    {
        // Validasi input data dengan pesan Bahasa Indonesia
        $validated = $this->validate($request, [
            'judul' => 'required|string',
            'penulis' => 'required|string|max:30',
            'harga' => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'kode_buku' => 'nullable|string|max:50|unique:buku,kode_buku',
            'kategori' => 'nullable|string|max:100',
            'stok' => 'nullable|integer|min:0',
            'rak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ], [
            'foto.image' => 'File sampul buku harus berupa berkas gambar.',
            'foto.mimes' => 'Format sampul buku yang didukung: JPG, PNG, WEBP, atau GIF.',
            'foto.max' => 'Ukuran file sampul buku maksimal 2 MB (2048 KB).',
        ]);

        // Auto-generate kode buku jika kosong
        if (empty($validated['kode_buku'])) {
            $nextId = (Buku::max('id') ?? 0) + 1;
            $validated['kode_buku'] = 'BK-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        }

        $validated['kategori'] = $validated['kategori'] ?? 'Umum';
        $validated['stok'] = $validated['stok'] ?? 1;
        $validated['harga'] = $validated['harga'] ?? 0;
        if (!empty($validated['tgl_terbit'])) {
            $validated['tahun_terbit'] = date('Y', strtotime($validated['tgl_terbit']));
        }

        // Simpan upload berkas foto sampul buku jika dilampirkan
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/buku'), $filename);
            $validated['foto'] = $filename;
        }

        Buku::create($validated);

        // Flash Message aksi tambah data
        return redirect('/buku')
            ->with('pesan', 'Data Buku Berhasil di Simpan')
            ->with('success', 'Data Buku Berhasil di Simpan');
    }

    /**
     * Menampilkan form edit data buku
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori_pilihan = ['Teknologi', 'Sains', 'Sastra', 'Fiksi', 'Sejarah', 'Bisnis', 'Pengembangan Diri', 'Agama', 'Umum'];

        return view('buku.edit', compact('buku', 'kategori_pilihan'));
    }

    /**
     * Memperbarui data buku dengan Validasi & Flash Message (Tugas Praktikum 6.4 No 1 & 2)
     */
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        // Validasi input data dengan pesan Bahasa Indonesia
        $validated = $this->validate($request, [
            'judul' => 'required|string',
            'penulis' => 'required|string|max:30',
            'harga' => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'kode_buku' => 'nullable|string|max:50|unique:buku,kode_buku,' . $id,
            'kategori' => 'nullable|string|max:100',
            'stok' => 'nullable|integer|min:0',
            'rak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ], [
            'foto.image' => 'File sampul buku harus berupa berkas gambar.',
            'foto.mimes' => 'Format sampul buku yang didukung: JPG, PNG, WEBP, atau GIF.',
            'foto.max' => 'Ukuran file sampul buku maksimal 2 MB (2048 KB).',
        ]);

        $validated['kategori'] = $validated['kategori'] ?? 'Umum';
        $validated['stok'] = $validated['stok'] ?? 1;
        $validated['harga'] = $validated['harga'] ?? 0;
        if (!empty($validated['tgl_terbit'])) {
            $validated['tahun_terbit'] = date('Y', strtotime($validated['tgl_terbit']));
        }

        // Hapus foto jika checkbox hapus_foto dicentang
        if ($request->boolean('hapus_foto') && $buku->foto) {
            $oldPath = public_path('uploads/buku/' . $buku->foto);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
            $validated['foto'] = null;
        }

        // Simpan foto baru jika di-upload
        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($buku->foto) {
                $oldPath = public_path('uploads/buku/' . $buku->foto);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/buku'), $filename);
            $validated['foto'] = $filename;
        }

        $buku->update($validated);

        // Flash Message aksi update data
        return redirect('/buku')
            ->with('pesan', 'Data Buku Berhasil di Ubah')
            ->with('success', 'Data Buku Berhasil di Ubah');
    }

    /**
     * Menghapus data buku dengan Flash Message (Tugas Praktikum 6.4 No 1)
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus file foto dari disk jika ada
        if ($buku->foto) {
            $fotoPath = public_path('uploads/buku/' . $buku->foto);
            if (file_exists($fotoPath)) {
                @unlink($fotoPath);
            }
        }

        $buku->delete();

        // Flash Message aksi delete data
        return redirect('/buku')
            ->with('pesan', 'Data Buku Berhasil di Hapus')
            ->with('success', 'Data Buku Berhasil di Hapus');
    }
}