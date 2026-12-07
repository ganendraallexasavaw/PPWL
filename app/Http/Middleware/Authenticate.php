<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            if ($request->is('peminjaman/create') || $request->is('peminjaman*')) {
                session()->flash('info', 'Untuk meminjam buku, Anda harus masuk (login) atau mendaftar akun terlebih dahulu.');
            } else {
                session()->flash('info', 'Silakan masuk (login) terlebih dahulu untuk mengakses halaman ini.');
            }
            return route('login');
        }

        return null;
    }
}
