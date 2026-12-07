<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Terapkan middleware auth dan admin di constructor controller
     * (Sesuai panduan praktikum Bab VIII.3.A)
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Menampilkan daftar semua data pengguna (Hanya dapat diakses oleh Admin)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = User::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('level', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $users = $query->latest('id')->paginate(10)->withQueryString();

        $total_users = User::count();
        $total_admin = User::where(function ($q) {
            $q->where('level', 'admin')->orWhere('role', 'admin');
        })->count();
        $total_regular = User::where(function ($q) {
            $q->where('level', 'user')->orWhere('role', 'user');
        })->count();

        return view('user.index', compact('users', 'total_users', 'total_admin', 'total_regular', 'search'));
    }

    /**
     * Menampilkan formulir pendaftaran pengguna baru oleh Admin
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Menyimpan data pengguna baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'level' => 'required|in:admin,user',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'level.required' => 'Pilih level hak akses pengguna.',
            'level.in' => 'Level pengguna harus berupa admin atau user.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'level' => $validated['level'],
            'role' => $validated['level'],
        ]);

        return redirect()->route('user.index')
            ->with('success', 'Pengguna baru "' . $validated['name'] . '" dengan level [' . $validated['level'] . '] berhasil ditambahkan!');
    }

    /**
     * Menampilkan formulir edit data pengguna
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    /**
     * Memperbarui data pengguna
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'level' => 'required|in:admin,user',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh pengguna lain.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'level.required' => 'Pilih level hak akses pengguna.',
            'level.in' => 'Level pengguna harus berupa admin atau user.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->level = $validated['level'];
        $user->role = $validated['level'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user.index')
            ->with('success', 'Data pengguna "' . $user->name . '" berhasil diperbarui!');
    }

    /**
     * Menghapus data pengguna dari database
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Pencegahan: Admin tidak boleh menghapus akunnya sendiri yang sedang aktif
        if (auth()->id() === $user->id) {
            return redirect()->route('user.index')
                ->with('error', 'Tindakan ditolak! Anda tidak dapat menghapus akun Anda sendiri saat sedang login.');
        }

        // Pencegahan: Jangan sampai admin terakhir di sistem terhapus
        if ($user->isAdmin()) {
            $adminCount = User::where('level', 'admin')->orWhere('role', 'admin')->count();
            if ($adminCount <= 1) {
                return redirect()->route('user.index')
                    ->with('error', 'Tindakan ditolak! Sistem memerlukan minimal 1 Administrator aktif.');
            }
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Pengguna "' . $name . '" berhasil dihapus dari sistem!');
    }
}

