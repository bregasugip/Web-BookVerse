@extends('layouts.dashboard')
@section('title', 'Kelola User - Admin BookVerse')
@section('page-title', 'Kelola User')
@section('page-subtitle', 'Manajemen pengguna platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/admin/users" class="sidebar-link active">
    <span class="text-lg"><x-lucide-users class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola User</span>
</a>
<a href="/admin/books" class="sidebar-link ">
    <span class="text-lg"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Buku</span>
</a>
<a href="/admin/categories" class="sidebar-link ">
    <span class="text-lg"><x-lucide-tags class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Kategori</span>
</a>
<a href="/admin/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Semua Pesanan</span>
</a>
<a href="/admin/finance" class="sidebar-link ">
    <span class="text-lg"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Laporan Keuangan</span>
</a>
<a href="/admin/settings" class="sidebar-link ">
    <span class="text-lg"><x-lucide-settings class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pengaturan</span>
</a>
@endsection

@section('content')

{{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="relative">
            <input type="text" placeholder="Cari nama, email, no hp..." class="form-input pl-9 text-sm w-64">
            <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        </div>
        <select class="form-input text-sm w-36">
            <option>Semua Peran</option>
            <option>Pembeli</option>
            <option>Penjual</option>
            <option>Admin</option>
        </select>
        <select class="form-input text-sm w-36">
            <option>Semua Status</option>
            <option>Aktif</option>
            <option>Diblokir</option>
        </select>
    </div>
    <button class="btn-primary text-sm">
        + Tambah User Baru
    </button>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
    $stats = [
        ['lucide-users', '52,847', 'Total User', 'text-blue-500'],
        ['lucide-shopping-bag', '48,210', 'Pembeli Aktif', 'text-green-500'],
        ['lucide-store', '4,521', 'Penjual Terdaftar', 'text-purple-500'],
        ['lucide-ban', '116', 'Akun Diblokir', 'text-red-500']
    ];
    @endphp
    @foreach($stats as $s)
    <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center gap-3 mb-2">
            <span class="text-2xl {{ $s[3] }}">
                <x-dynamic-component :component="$s[0]" class="w-5 h-5 inline-block text-current" />
            </span>
            <span class="text-xs font-semibold text-gray-500 dark:text-slate-400">{{ $s[2] }}</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $s[1] }}</p>
    </div>
    @endforeach
</div>

{{-- Users Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="w-8 px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pengguna</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kontak</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Peran</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Bergabung</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @php
                $users = [
                    ['Rizky Pratama', 'Pembeli Setia', 'rizky@example.com', '0812-3456-7890', 'buyer', '12 Jan 2023', 'active', 'R', 'from-blue-400 to-indigo-500'],
                    ['Gramedia Official', 'Toko Resmi', 'admin@gramedia.com', '021-1234567', 'seller', '05 Mar 2022', 'active', 'G', 'from-red-400 to-orange-500'],
                    ['Sarah Ahmad', 'Pembeli', 'sarah.ahmad@example.com', '0812-9876-5432', 'buyer', '28 Feb 2024', 'active', 'S', 'from-pink-400 to-rose-500'],
                    ['Budi Santoso', 'Pembeli', 'budi.s@example.com', '0813-5555-1234', 'buyer', '15 Mei 2024', 'blocked', 'B', 'from-gray-400 to-gray-600'],
                    ['Buku Ilmu Store', 'Penjual Terverifikasi', 'bukuilmu@store.com', '0856-7777-8888', 'seller', '10 Agt 2023', 'active', 'B', 'from-emerald-400 to-green-500'],
                    ['Admin Utama', 'Super Admin', 'superadmin@bookverse.com', '-', 'admin', '01 Jan 2022', 'active', 'A', 'from-purple-500 to-violet-600'],
                ];
                @endphp
                @foreach($users as $user)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $user[8] }} flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0">
                                {{ $user[7] }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $user[0] }}</p>
                                <p class="text-xs text-gray-400">{{ $user[1] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $user[2] }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $user[3] }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $user[4] === 'admin' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400' :
                               ($user[4] === 'seller' ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400' :
                               'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400') }}">
                            {{ $user[4] === 'admin' ? 'Admin' : ($user[4] === 'seller' ? 'Penjual' : 'Pembeli') }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $user[5] }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $user[6] === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' }}">
                            {{ $user[6] === 'active' ? '● Aktif' : '● Diblokir' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Lihat Profil">
                                <x-lucide-eye class="w-3.5 h-3.5 inline-block text-current" />
                            </button>
                            <button class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors" title="Edit">
                                <x-lucide-edit class="w-3.5 h-3.5 inline-block text-current" />
                            </button>
                            @if($user[6] === 'active')
                            <button class="w-7 h-7 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-500 flex items-center justify-center hover:bg-red-100 transition-colors" title="Blokir">
                                <x-lucide-ban class="w-3.5 h-3.5 inline-block text-current" />
                            </button>
                            @else
                            <button class="w-7 h-7 rounded-lg bg-green-50 dark:bg-green-900/20 text-green-500 flex items-center justify-center hover:bg-green-100 transition-colors" title="Buka Blokir">
                                <x-lucide-unlock class="w-3.5 h-3.5 inline-block text-current" />
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- Pagination --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        <span class="text-xs text-gray-500">Halaman 1 dari 529</span>
        <div class="flex gap-1">
            @foreach(['←', 1, 2, 3, '...', 529, '→'] as $p)
            <button class="w-8 h-8 rounded-lg text-xs font-medium transition-all {{ $p === 1 ? 'bg-red-500 text-white' : 'border border-gray-200 dark:border-slate-700 text-gray-500 hover:bg-red-50 hover:text-red-500 hover:border-red-300' }}">{{ $p }}</button>
            @endforeach
        </div>
    </div>
</div>

@endsection
