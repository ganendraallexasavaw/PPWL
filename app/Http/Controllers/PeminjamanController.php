<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Menerapkan middleware:
     * - Wajib login (auth) untuk seluruh transaksi peminjaman.
     * - Khusus admin untuk melihat daftar sirkulasi, pengembalian, dan penghapusan data.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin')->except(['create', 'store']);
    }

    /**
     * Menampilkan daftar sirkulasi peminjaman buku
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['buku', 'anggota']);

        // Filter status peminjaman (Dipinjam / Dikembalikan)
        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan kode transaksi, nama anggota, atau judul buku
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_pinjam', 'like', "%{$search}%")
                  ->orWhereHas('buku', function ($qb) use ($search) {
                      $qb->where('judul', 'like', "%{$search}%")
                         ->orWhere('kode_buku', 'like', "%{$search}%");
                  })
                  ->orWhereHas('anggota', function ($qa) use ($search) {
                      $qa->where('nama', 'like', "%{$search}%")
                         ->orWhere('nomor_anggota', 'like', "%{$search}%");
                  });
            });
        }

        $data_peminjaman = $query->latest('id')->paginate(10)->withQueryString();

        $count_dipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $count_dikembalikan = Peminjaman::where('status', 'Dikembalikan')->count();

        return view('peminjaman.index', compact(
            'data_peminjaman',
            'count_dipinjam',
            'count_dikembalikan'
        ));
    }

    /**
     * Menampilkan form peminjaman buku baru
     */
    public function create()
    {
        // Hanya tampilkan buku yang stoknya tersedia (> 0)
        $buku_tersedia = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        $daftar_anggota = Anggota::orderBy('nama')->get();

        // Default tanggal pinjam hari ini & kembali 7 hari kemudian
        $default_pinjam = Carbon::today()->toDateString();
        $default_kembali = Carbon::today()->addDays(7)->toDateString();

        return view('peminjaman.create', compact(
            'buku_tersedia',
            'daftar_anggota',
            'default_pinjam',
            'default_kembali'
        ));
    }

    /**
     * Menyimpan transaksi peminjaman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ], [
            'buku_id.required' => 'Pilih buku yang akan dipinjam.',
            'anggota_id.required' => 'Pilih anggota perpustakaan peminjam.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali.required' => 'Batas tanggal pengembalian wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal batas kembali harus sama atau setelah tanggal pinjam.',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // Validasi ketersediaan stok
        if ($buku->stok < 1) {
            return back()->withInput()->with('error', 'Maaf, stok buku "' . $buku->judul . '" sedang kosong.');
        }

        // Generate nomor transaksi unik
        $kode_pinjam = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        Peminjaman::create([
            'kode_pinjam' => $kode_pinjam,
            'buku_id' => $buku->id,
            'anggota_id' => $request->anggota_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam',
            'catatan' => $request->catatan,
        ]);

        // Kurangi stok buku
        $buku->decrement('stok');

        if (auth()->check()) {
            return redirect()->route('peminjaman.index')
                ->with('success', 'Transaksi peminjaman ' . $kode_pinjam . ' berhasil dicatat!');
        }

        return redirect()->route('buku.index')
            ->with('pesan', 'Peminjaman buku "' . $buku->judul . '" berhasil dicatat dengan Kode Transaksi: ' . $kode_pinjam . '. Silakan ambil buku di perpustakaan.')
            ->with('success', 'Peminjaman buku "' . $buku->judul . '" berhasil dicatat dengan Kode Transaksi: ' . $kode_pinjam . '. Silakan ambil buku di perpustakaan.');
    }

    /**
     * Memproses pengembalian buku (1-klik kembalikan)
     */
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        if ($peminjaman->status === 'Dikembalikan') {
            return back()->with('info', 'Buku pada transaksi ini sudah pernah dikembalikan sebelumnya.');
        }

        // Perbarui status transaksi
        $peminjaman->update([
            'status' => 'Dikembalikan',
            'tanggal_pengembalian' => Carbon::today()->toDateString(),
        ]);

        // Tambah kembali stok buku
        if ($peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Buku "' . ($peminjaman->buku->judul ?? 'Buku') . '" berhasil dikembalikan dan stok diperbarui!');
    }

    /**
     * Menghapus catatan transaksi peminjaman
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        // Jika transaksi masih berstatus dipinjam, kembalikan stok buku
        if ($peminjaman->status === 'Dipinjam' && $peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        $kode = $peminjaman->kode_pinjam;
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Catatan peminjaman ' . $kode . ' berhasil dihapus.');
    }
}
