<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Administrator Utama
        User::updateOrCreate(
            ['email' => 'admin@kmid.or.id'],
            [
                'name' => 'Administrator Perpustakaan',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'level' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Contoh Akun User Biasa (Mahasiswa)
        User::updateOrCreate(
            ['email' => 'user@kmid.or.id'],
            [
                'name' => 'Bintang Mahasiswa',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'level' => 'user',
                'email_verified_at' => now(),
            ]
        );
    }
}
