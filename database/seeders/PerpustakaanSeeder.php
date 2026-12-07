<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PerpustakaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data Buku
        $buku1 = Buku::create([
            'kode_buku' => 'BK-001',
            'judul' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
            'penulis' => 'Robert C. Martin',
            'kategori' => 'Teknologi',
            'tahun_terbit' => 2008,
            'stok' => 4,
            'harga' => 275000,
            'rak' => 'Rak B-01',
            'deskripsi' => 'Panduan standar industri menulis kode yang bersih, mudah dipahami, dan teruji.'
        ]);

        $buku2 = Buku::create([
            'kode_buku' => 'BK-002',
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'kategori' => 'Sastra',
            'tahun_terbit' => 2005,
            'stok' => 5,
            'harga' => 85000,
            'rak' => 'Rak A-01',
            'deskripsi' => 'Kisah inspiratif perjuangan 10 murid di Pulau Belitung dalam menempuh pendidikan.'
        ]);

        $buku3 = Buku::create([
            'kode_buku' => 'BK-003',
            'judul' => 'Filosofi Teras',
            'penulis' => 'Henry Manampiring',
            'kategori' => 'Pengembangan Diri',
            'tahun_terbit' => 2018,
            'stok' => 3,
            'harga' => 98000,
            'rak' => 'Rak C-01',
            'deskripsi' => 'Penerapan prinsip filsafat Stoisisme untuk ketenangan pikiran dan mental tangguh.'
        ]);

        $buku4 = Buku::create([
            'kode_buku' => 'BK-004',
            'judul' => 'Laravel: Up & Running (3rd Edition)',
            'penulis' => 'Matt Stauffer',
            'kategori' => 'Teknologi',
            'tahun_terbit' => 2023,
            'stok' => 2,
            'harga' => 320000,
            'rak' => 'Rak B-02',
            'deskripsi' => 'Eksplorasi lengkap arsitektur dan fitur modern framework Laravel 10/11.'
        ]);

        $buku5 = Buku::create([
            'kode_buku' => 'BK-005',
            'judul' => 'Bumi Manusia',
            'penulis' => 'Pramoedya Ananta Toer',
            'kategori' => 'Sejarah',
            'tahun_terbit' => 1980,
            'stok' => 4,
            'harga' => 110000,
            'rak' => 'Rak A-02',
            'deskripsi' => 'Karya sastra legendaris perjuangan Minke di era kolonial Hindia Belanda.'
        ]);

        $buku6 = Buku::create([
            'kode_buku' => 'BK-006',
            'judul' => 'Sapiens: Riwayat Singkat Umat Manusia',
            'penulis' => 'Yuval Noah Harari',
            'kategori' => 'Sains',
            'tahun_terbit' => 2014,
            'stok' => 5,
            'harga' => 145000,
            'rak' => 'Rak D-01',
            'deskripsi' => 'Evolusi biologi dan budaya manusia purba hingga menjadi penguasa bumi.'
        ]);

        // 2. Data Anggota Perpustakaan Digital
        $agt1 = Anggota::create([
            'nomor_anggota' => 'LIB-2026-001',
            'nama' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@student.univ.ac.id',
            'no_telp' => '081234567890',
            'divisi' => null,
            'jurusan' => 'Teknik Informatika',
            'alamat' => 'Jl. Merdeka No. 12, Jakarta Pusat'
        ]);

        $agt2 = Anggota::create([
            'nomor_anggota' => 'LIB-2026-002',
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@student.univ.ac.id',
            'no_telp' => '082198765432',
            'divisi' => null,
            'jurusan' => 'Sistem Informasi',
            'alamat' => 'Jl. Dago Asri No. 45, Bandung'
        ]);

        $agt3 = Anggota::create([
            'nomor_anggota' => 'LIB-2026-003',
            'nama' => 'Budi Pratama',
            'email' => 'budi.pratama@student.univ.ac.id',
            'no_telp' => '085712349876',
            'divisi' => null,
            'jurusan' => 'Ilmu Komputer',
            'alamat' => 'Jl. Gejayan No. 8, Yogyakarta'
        ]);

        $agt4 = Anggota::create([
            'nomor_anggota' => 'LIB-2026-004',
            'nama' => 'Dewi Safitri',
            'email' => 'dewi.safitri@student.univ.ac.id',
            'no_telp' => '087812345678',
            'divisi' => null,
            'jurusan' => 'Teknik Elektro',
            'alamat' => 'Jl. Pemuda No. 23, Semarang'
        ]);

        // 3. Data Peminjaman
        // Peminjaman 1: Aktif
        Peminjaman::create([
            'kode_pinjam' => 'PINJAM-2026-001',
            'buku_id' => $buku1->id,
            'anggota_id' => $agt1->id,
            'tanggal_pinjam' => Carbon::now()->subDays(3)->toDateString(),
            'tanggal_kembali' => Carbon::now()->addDays(4)->toDateString(),
            'status' => 'Dipinjam',
            'catatan' => 'Untuk tugas akhir matakuliah pemrograman'
        ]);
        $buku1->decrement('stok');

        // Peminjaman 2: Aktif
        Peminjaman::create([
            'kode_pinjam' => 'PINJAM-2026-002',
            'buku_id' => $buku3->id,
            'anggota_id' => $agt2->id,
            'tanggal_pinjam' => Carbon::now()->subDays(1)->toDateString(),
            'tanggal_kembali' => Carbon::now()->addDays(6)->toDateString(),
            'status' => 'Dipinjam',
            'catatan' => 'Bacaan akhir pekan'
        ]);
        $buku3->decrement('stok');

        // Peminjaman 3: Sudah Dikembalikan
        Peminjaman::create([
            'kode_pinjam' => 'PINJAM-2026-003',
            'buku_id' => $buku2->id,
            'anggota_id' => $agt3->id,
            'tanggal_pinjam' => Carbon::now()->subDays(10)->toDateString(),
            'tanggal_kembali' => Carbon::now()->subDays(3)->toDateString(),
            'tanggal_pengembalian' => Carbon::now()->subDays(3)->toDateString(),
            'status' => 'Dikembalikan',
            'catatan' => 'Buku dikembalikan dalam kondisi sangat baik'
        ]);
    }
}
