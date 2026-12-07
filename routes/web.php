<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Perpustakaan Digital (DigiLib)
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. RUTE PUBLIK (Dapat Diakses Siapa Saja / Tamu / Mahasiswa)
// =========================================================================

// Halaman Utama: Dashboard Ringkasan Koleksi & Status Perpustakaan
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Katalog Koleksi Buku & Pencarian Buku
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');

// Pendaftaran Anggota Perpustakaan Baru (Mandiri)
Route::get('/pendaftaran', [AnggotaController::class, 'pendaftaran'])->name('anggota.pendaftaran');
Route::post('/pendaftaran', [AnggotaController::class, 'storePendaftaran'])->name('anggota.pendaftaran.store');

// Autentikasi Pengguna (Login & Register Akun Pengguna)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// =========================================================================
// 2. RUTE PENGGUNA TERAUTENTIKASI (Wajib Login: Anggota Perpustakaan & Admin)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Transaksi Peminjaman Buku (Wajib Terdaftar sebagai Anggota)
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    // Notifikasi Sistem (Tandai telah dibaca)
    Route::post('/notifications/mark-read', [DashboardController::class, 'markNotificationsRead'])->name('notifications.markRead');
});

// =========================================================================
// 3. RUTE KHUSUS ADMINISTRATOR (Wajib Login dengan Level 'admin')
// =========================================================================
Route::middleware(['auth', 'admin'])->group(function () {
    // Manajemen Koleksi Buku (CRUD Buku: Tambah, Upload Sampul, Edit, Hapus)
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

    // Manajemen Anggota Perpustakaan (CRUD Anggota)
    Route::resource('anggota', AnggotaController::class)->except(['create', 'store']);
    Route::get('/anggota/create', [AnggotaController::class, 'create'])->name('anggota.create');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');

    // Manajemen Pengguna & Hak Akses (CRUD Users: Admin & User)
    Route::resource('user', UserController::class);

    // Manajemen Sirkulasi & Pengembalian Buku
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
});
