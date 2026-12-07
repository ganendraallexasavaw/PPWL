@extends('layouts.app')

@section('title', 'Kelola Pengguna - Praktikum Bab VIII Middleware')
@section('page_title', 'Kelola Pengguna')
@section('page_subtitle', 'Manajemen data akun pengguna dan pembatasan level hak akses sistem (Admin & User)')

@section('content')
<div class="space-y-6">

    <!-- Ringkasan Statistik Pengguna -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#0052D4] flex items-center justify-center text-2xl flex-shrink-0">
                <i class="ph-bold ph-users"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pengguna</span>
                <h3 class="text-2xl font-heading font-extrabold text-slate-900 leading-tight">{{ $total_users }} Akun</h3>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl flex-shrink-0">
                <i class="ph-bold ph-shield-check"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Administrator</span>
                <h3 class="text-2xl font-heading font-extrabold text-slate-900 leading-tight">{{ $total_admin }} Akun</h3>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl flex-shrink-0">
                <i class="ph-bold ph-user"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">User Biasa</span>
                <h3 class="text-2xl font-heading font-extrabold text-slate-900 leading-tight">{{ $total_regular }} Akun</h3>
            </div>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
        <form action="{{ route('user.index') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            
            <div class="relative w-full sm:w-96">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="ph-bold ph-magnifying-glass text-lg"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari nama, email, atau level..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0052D4] bg-slate-50/50">
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm transition">
                    Cari
                </button>

                @if(request()->filled('search'))
                    <a href="{{ route('user.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold text-sm transition">
                        Reset
                    </a>
                @endif

                <a href="{{ route('user.create') }}" class="ml-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0052D4] hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-500/25 transition">
                    <i class="ph-bold ph-user-plus text-base"></i> Tambah Pengguna
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Lengkap</th>
                        <th class="py-3.5 px-4">Alamat Email</th>
                        <th class="py-3.5 px-4 text-center">Level / Hak Akses</th>
                        <th class="py-3.5 px-4">Terdaftar</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $index => $u)
                    @php
                        $userLevel = $u->level ?? $u->role ?? 'user';
                        $isCurrent = auth()->id() === $u->id;
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors {{ $isCurrent ? 'bg-blue-50/30' : '' }}">
                        <td class="py-4 px-4 text-center font-medium text-slate-400 text-xs">
                            {{ $users->firstItem() + $index }}
                        </td>
                        <td class="py-4 px-4 font-bold text-slate-900">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl {{ $userLevel === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }} flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="block text-slate-800 font-semibold">{{ $u->name }}</span>
                                    @if($isCurrent)
                                        <span class="inline-flex items-center gap-1 text-[10px] text-[#0052D4] font-bold">
                                            <i class="ph-bold ph-check-circle"></i> Akun Anda
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-slate-600 text-xs font-mono">
                            {{ $u->email }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($userLevel === 'admin')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    <i class="ph-bold ph-shield-check"></i> Administrator
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="ph-bold ph-user"></i> User Biasa
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-500">
                            {{ $u->created_at ? $u->created_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('user.edit', $u->id) }}" 
                                   title="Edit Data User" 
                                   class="p-2 rounded-xl text-amber-600 hover:bg-amber-50 border border-amber-200 transition">
                                    <i class="ph-bold ph-pencil-simple text-base"></i>
                                </a>

                                @if(!$isCurrent)
                                <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $u->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            title="Hapus User" 
                                            class="p-2 rounded-xl text-rose-600 hover:bg-rose-50 border border-rose-200 transition">
                                        <i class="ph-bold ph-trash text-base"></i>
                                    </button>
                                </form>
                                @else
                                <span title="Akun yang sedang aktif tidak dapat dihapus" class="p-2 rounded-xl text-slate-300 border border-slate-200 cursor-not-allowed">
                                    <i class="ph-bold ph-trash text-base"></i>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <i class="ph-bold ph-user-circle-dashed text-4xl mb-2 block mx-auto text-slate-300"></i>
                            Tidak ada data pengguna ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>
@endsection

