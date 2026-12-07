<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_buku = Buku::count();
        $total_stok = Buku::sum('stok');
        $total_nilai_buku = Buku::sum('harga');
        $total_anggota = Anggota::count();
        $peminjaman_aktif = Peminjaman::where('status', 'Dipinjam')->count();
        $total_kembali = Peminjaman::where('status', 'Dikembalikan')->count();

        // 5 Transaksi Peminjaman Terbaru
        $peminjaman_terbaru = Peminjaman::with(['buku', 'anggota'])
            ->latest()
            ->take(5)
            ->get();

        // 5 Buku Terbaru
        $buku_terbaru = Buku::latest()->take(5)->get();

        // 4 Pilar Divisi Inovasi & Riset KMID
        $divisi_list = [
            [
                'nama' => 'UI/UX Design',
                'icon' => 'ph-palette',
                'color' => 'from-pink-500 to-rose-500',
                'bg_badge' => 'bg-pink-50 text-pink-700 border-pink-200',
                'desc' => 'Eksplorasi estetika antarmuka, design system, user research, dan prototyping interaktif.',
                'count' => Anggota::where('divisi', 'UI/UX Design')->count()
            ],
            [
                'nama' => 'Web Development',
                'icon' => 'ph-code',
                'color' => 'from-blue-600 to-cyan-500',
                'bg_badge' => 'bg-blue-50 text-blue-700 border-blue-200',
                'desc' => 'Pengembangan web skala industri menggunakan Laravel, React, Tailwind, dan arsitektur modern.',
                'count' => Anggota::where('divisi', 'Web Development')->count()
            ],
            [
                'nama' => 'Artificial Intelligence',
                'icon' => 'ph-brain',
                'color' => 'from-amber-500 to-orange-500',
                'bg_badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                'desc' => 'Riset implementasi machine learning, computer vision, data science, dan generative AI.',
                'count' => Anggota::where('divisi', 'Artificial Intelligence')->count()
            ],
            [
                'nama' => 'Internet of Things',
                'icon' => 'ph-cpu',
                'color' => 'from-emerald-500 to-teal-500',
                'bg_badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'desc' => 'Inovasi embedded system, mikrokontroler, smart sensor, dan otomasi industri 4.0.',
                'count' => Anggota::where('divisi', 'Internet of Things')->count()
            ],
        ];

        // Status Antrean Queue & Notifikasi Database
        $total_antrean_queue = \DB::table('jobs')->count();
        $notifikasi_list = collect();
        $unread_notifications_count = 0;

        if (auth()->check()) {
            $notifikasi_list = auth()->user()->notifications()->take(5)->get();
            $unread_notifications_count = auth()->user()->unreadNotifications()->count();
        }

        return view('dashboard', compact(
            'total_buku',
            'total_stok',
            'total_nilai_buku',
            'total_anggota',
            'peminjaman_aktif',
            'total_kembali',
            'peminjaman_terbaru',
            'buku_terbaru',
            'divisi_list',
            'total_antrean_queue',
            'notifikasi_list',
            'unread_notifications_count'
        ));
    }

    /**
     * Tandai semua notifikasi pengguna sebagai telah dibaca
     */
    public function markNotificationsRead(Request $request)
    {
        if (auth()->check()) {
            auth()->user()->unreadNotifications->markAsRead();
        }

        return back()->with('success', 'Seluruh notifikasi telah ditandai sebagai dibaca.');
    }
}
