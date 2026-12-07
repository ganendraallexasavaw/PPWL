<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use App\Mail\PendaftaranAnggotaMail;
use App\Notifications\NotifikasiPendaftaranBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AnggotaController extends Controller
{
    /**
     * Menerapkan middleware auth dan admin:
     * - Form pendaftaran mandiri bersifat publik (dapat diakses siapa saja).
     * - Menu manajemen CRUD anggota khusus administrator.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->except(['pendaftaran', 'storePendaftaran']);
    }

    /**
     * Menampilkan daftar anggota perpustakaan (Khusus Admin)
     */
    public function index(Request $request)
    {
        $query = Anggota::withCount('peminjamanAktif');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nomor_anggota', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_telp', 'like', "%{$search}%");
            });
        }

        $data_anggota = $query->latest('id')->paginate(10)->withQueryString();
        $total_anggota = Anggota::count();

        return view('anggota.index', compact('data_anggota', 'total_anggota'));
    }

    /**
     * Halaman formulir pendaftaran anggota baru mandiri (Publik)
     */
    public function pendaftaran()
    {
        return view('anggota.pendaftaran');
    }

    /**
     * Memproses pendaftaran anggota mandiri
     */
    public function storePendaftaran(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:anggota,email',
            'no_telp' => 'required|string|max:20',
            'divisi' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:150',
            'alamat' => 'nullable|string',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar sebagai anggota KMID.',
            'no_telp.required' => 'Nomor WhatsApp / Telepon wajib diisi.',
        ]);

        $nextId = (Anggota::max('id') ?? 0) + 1;
        $nomor_anggota = 'KMID-' . date('Y') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $anggota = Anggota::create([
            'nomor_anggota' => $nomor_anggota,
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_telp' => $validated['no_telp'],
            'divisi' => $validated['divisi'] ?? 'Riset & Pustaka Digital',
            'jurusan' => $validated['jurusan'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
        ]);

        // Buat akun user otomatis agar pengguna langsung terotentikasi untuk meminjam buku
        $user = User::firstOrCreate(
            ['email' => $anggota->email],
            [
                'name' => $anggota->nama,
                'password' => Hash::make('password123'),
                'role' => 'user',
                'level' => 'user',
            ]
        );

        // 1. Antrikan email konfirmasi pendaftaran anggota via Queue
        try {
            Mail::to($anggota->email)->queue(new PendaftaranAnggotaMail($anggota));
        } catch (\Throwable $e) {
            \Log::warning('Gagal antrikan email pendaftaran anggota: ' . $e->getMessage());
        }

        // 2. Antrikan notifikasi ke admin perpustakaan via Queue (Database & Email)
        try {
            $admins = User::where('level', 'admin')->orWhere('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new NotifikasiPendaftaranBaru($anggota));
            }
        } catch (\Throwable $e) {
            \Log::warning('Gagal antrikan notifikasi pendaftaran admin: ' . $e->getMessage());
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('peminjaman.create')
            ->with('success', 'Selamat ' . $anggota->nama . '! Pendaftaran anggota KMID (' . $nomor_anggota . ') berhasil. Kartu tanda bukti anggota sedang dikirimkan ke email (' . $anggota->email . ') melalui antrean background (Laravel Queue). Anda kini telah otomatis login!');
    }

    /**
     * Menampilkan form pendaftaran anggota baru oleh Admin
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Menyimpan data anggota baru oleh Admin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_anggota' => 'nullable|string|max:50|unique:anggota,nomor_anggota',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_telp' => 'nullable|string|max:20',
            'jurusan' => 'nullable|string|max:150',
            'alamat' => 'nullable|string',
        ], [
            'nama.required' => 'Nama lengkap anggota wajib diisi.',
            'nomor_anggota.unique' => 'Nomor anggota ini sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
        ]);

        if (empty($validated['nomor_anggota'])) {
            $nextId = (Anggota::max('id') ?? 0) + 1;
            $validated['nomor_anggota'] = 'LIB-' . date('Y') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        }

        $validated['divisi'] = null;
        Anggota::create($validated);

        return redirect()->route('anggota.index')->with('success', 'Anggota baru "' . $validated['nama'] . '" berhasil didaftarkan!');
    }

    /**
     * Menampilkan form edit data anggota
     */
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Memperbarui data anggota
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $validated = $request->validate([
            'nomor_anggota' => 'required|string|max:50|unique:anggota,nomor_anggota,' . $id,
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_telp' => 'nullable|string|max:20',
            'jurusan' => 'nullable|string|max:150',
            'alamat' => 'nullable|string',
        ]);

        $validated['divisi'] = null;
        $anggota->update($validated);

        return redirect()->route('anggota.index')->with('success', 'Data anggota "' . $anggota->nama . '" berhasil diperbarui!');
    }

    /**
     * Menghapus data anggota
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        // Cek jika anggota masih memiliki buku yang sedang dipinjam
        if ($anggota->peminjamanAktif()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus anggota ini karena masih memiliki buku pinjaman yang belum dikembalikan!');
        }

        $nama = $anggota->nama;
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota "' . $nama . '" berhasil dihapus dari perpustakaan.');
    }
}
