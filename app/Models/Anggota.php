<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'nomor_anggota',
        'nama',
        'email',
        'no_telp',
        'divisi',
        'jurusan',
        'alamat',
    ];

    /**
     * Relasi ke riwayat peminjaman oleh anggota
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'anggota_id');
    }

    /**
     * Relasi peminjaman yang masih aktif
     */
    public function peminjamanAktif()
    {
        return $this->hasMany(Peminjaman::class, 'anggota_id')->where('status', 'Dipinjam');
    }
}
