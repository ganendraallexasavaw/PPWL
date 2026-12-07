<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // 2. Cek apakah level/role pengguna adalah admin
        $user = auth()->user();
        $userLevel = $user->level ?? $user->role ?? 'user';

        if ($userLevel !== 'admin') {
            return redirect()->route('buku.index')
                ->with('error', 'Akses ditolak! Halaman ini hanya dapat diakses oleh Administrator.');
        }

        return $next($request);
    }
}
