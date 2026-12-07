<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Anggota;
use App\Mail\LoginNotificationMail;

class AuthController extends Controller
{
    /**
     * Menampilkan form login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi login pengguna.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email atau nama pengguna wajib diisi.',
            'password.required' => 'Kata sandi / password wajib diisi.',
        ]);

        $loginField = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $credentials = [
            $loginField => $request->email,
            'password' => $request->password,
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Antrikan email notifikasi login ke email pengguna via Laravel Queue
            if (!empty($user->email) && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                // Hindari pengiriman ke domain fiktif kmid.or.id/.test agar Google tidak menolak/mental
                if (!str_ends_with($user->email, 'kmid.or.id') && !str_ends_with($user->email, '.test') && !str_ends_with($user->email, '.local')) {
                    try {
                        Mail::to($user->email)->queue(new LoginNotificationMail(
                            $user,
                            $request->ip() ?? '127.0.0.1',
                            $request->userAgent() ?? 'Peramban Web',
                            now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s') . ' WIB'
                        ));
                    } catch (\Throwable $e) {
                        \Log::warning('Gagal antrikan email notifikasi login: ' . $e->getMessage());
                    }
                }
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '! Pemberitahuan berhasil login telah dikirimkan ke email Anda (' . $user->email . ').');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    /**
     * Menampilkan form pendaftaran akun baru.
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun pengguna baru.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'level' => 'user',
        ]);

        // Otomatis sinkronisasi ke tabel Anggota agar langsung resmi menjadi anggota perpustakaan KMID
        $nextId = (Anggota::max('id') ?? 0) + 1;
        $nomor_anggota = 'KMID-' . date('Y') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        $anggota = Anggota::firstOrCreate(
            ['email' => $user->email],
            [
                'nomor_anggota' => $nomor_anggota,
                'nama' => $user->name,
                'email' => $user->email,
                'divisi' => 'Riset & Pustaka Digital',
            ]
        );

        // Kirim email Kartu Tanda Anggota Resmi via Laravel Queue
        if (!empty($anggota->email) && filter_var($anggota->email, FILTER_VALIDATE_EMAIL)) {
            if (!str_ends_with($anggota->email, 'kmid.or.id') && !str_ends_with($anggota->email, '.test') && !str_ends_with($anggota->email, '.local')) {
                try {
                    Mail::to($anggota->email)->queue(new \App\Mail\PendaftaranAnggotaMail($anggota));
                } catch (\Throwable $e) {
                    \Log::warning('Gagal antrikan email bukti pendaftaran anggota: ' . $e->getMessage());
                }
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Akun berhasil didaftarkan! Selamat datang di Perpustakaan KMID, ' . $user->name . '. Kartu tanda anggota resmi sedang dikirimkan ke email Anda via antrean (Queue).');
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem Perpustakaan Digital.');
    }
}

