<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'kategori',
        'tahun_terbit',
        'tgl_terbit',
        'stok',
        'harga',
        'rak',
        'deskripsi',
        'foto',
    ];

    /**
     * Sesuai Modul Praktikum: Menambah $dates (class carbon) di Model
     */
    protected $dates = ['tgl_terbit'];

    /**
     * Casts untuk Laravel modern
     */
    protected $casts = [
        'tgl_terbit' => 'date',
    ];

    /**
     * Accessor URL foto / sampul buku
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        if (file_exists(public_path('uploads/buku/' . $this->foto))) {
            return asset('uploads/buku/' . $this->foto);
        }

        if (file_exists(public_path($this->foto))) {
            return asset($this->foto);
        }

        return asset('uploads/buku/' . $this->foto);
    }

    /**
     * Relasi ke riwayat peminjaman buku
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    /**
     * Relasi peminjaman yang masih aktif
     */
    public function peminjamanAktif()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id')->where('status', 'Dipinjam');
    }
}
