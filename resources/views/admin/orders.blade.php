@extends('layouts.dashboard')
@section('title', 'Semua Pesanan - Admin BookVerse')
@section('page-title', 'Semua Pesanan')
@section('page-subtitle', 'Manajemen seluruh pesanan dan transaksi di platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/admin/users" class="sidebar-link ">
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
<a href="/admin/orders" class="sidebar-link active">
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

{{-- Stats Row --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
    $stats = [
        ['lucide-shopping-cart', '1,284', 'Total Transaksi', 'border-blue-300 text-blue-500'],
        ['lucide-clock', '42', 'Menunggu Pembayaran', 'border-yellow-300 text-yellow-500'],
        ['lucide-package', '15', 'Sedang Diproses', 'border-orange-300 text-orange-500'],
        ['lucide-check-circle', '1,212', 'Selesai', 'border-green-300 text-green-500']
    ];
    @endphp
    @foreach($stats as $s)
    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 {{ explode(' ', $s[3])[0] }} shadow-sm flex items-center gap-3">
        <span class="text-2xl {{ explode(' ', $s[3])[1] ?? '' }}">
            <x-dynamic-component :component="$s[0]" class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-xl font-black text-gray-900 dark:text-white">{{ $s[1] }}</p>
            <p class="text-xs text-gray-400">{{ $s[2] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="relative">
            <input type="text" placeholder="Cari ID Pesanan, pembeli..." class="form-input pl-9 text-sm w-64">
            <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        </div>
        <select class="form-input text-sm w-36">
            <option>Semua Status</option>
            <option>Menunggu</option>
            <option>Diproses</option>
            <option>Dikirim</option>
            <option>Selesai</option>
            <option>Dibatalkan</option>
        </select>
    </div>
    <button class="btn-outline-primary text-sm py-2 px-4">
        <x-lucide-download class="w-4 h-4 inline-block text-current mr-1" /> Ekspor Laporan
    </button>
</div>

{{-- Orders Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="w-8 px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">ID Pesanan</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Pembeli</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Total</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @php
                $orders = [
                    ['#BV-2024-012', 'Rizky Pratama', 'Atomic Habits, Deep Work', 273000, '12 Jun 2024', 'shipped'],
                    ['#BV-2024-011', 'Sarah Ahmad', 'Sapiens', 115000, '08 Jun 2024', 'delivered'],
                    ['#BV-2024-010', 'Budi Santoso', 'Filosofi Teras, Ikigai', 144000, '01 Jun 2024', 'delivered'],
                    ['#BV-2024-009', 'John Doe', 'Zero to One', 94000, '25 Mei 2024', 'pending'],
                    ['#BV-2024-008', 'Jane Smith', 'The Midnight Library', 85000, '20 Mei 2024', 'processing'],
                    ['#BV-2024-007', 'Rizky Pratama', 'Laut Bercerita', 72000, '15 Mei 2024', 'cancelled'],
                ];
                @endphp
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></td>
                    <td class="px-4 py-3 font-mono text-sm font-bold text-blue-600 dark:text-blue-400">{{ $order[0] }}</td>
                    <td class="px-4 py-3">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $order[1] }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <p class="text-sm text-gray-600 dark:text-slate-400 line-clamp-1">{{ $order[2] }}</p>
                    </td>
                    <td class="px-4 py-3 text-sm font-bold text-red-500">Rp {{ number_format($order[3], 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $order[4] }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            @if($order[5] === 'delivered') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @elseif($order[5] === 'pending') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400
                            @elseif($order[5] === 'processing') bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400
                            @elseif($order[5] === 'shipped') bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                            @else bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 @endif">
                            @if($order[5] === 'delivered') Selesai
                            @elseif($order[5] === 'pending') Menunggu Bayar
                            @elseif($order[5] === 'processing') Diproses
                            @elseif($order[5] === 'shipped') Dikirim
                            @else Dibatalkan @endif
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Lihat Detail">
                                <x-lucide-eye class="w-3.5 h-3.5 text-current" />
                            </a>
                            <a href="#" class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors" title="Ubah Status">
                                <x-lucide-edit class="w-3.5 h-3.5 text-current" />
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        <span class="text-xs text-gray-500 dark:text-slate-400">Halaman 1 dari 129</span>
        <div class="flex gap-1">
            @foreach(['←', 1, 2, 3, '...', 129, '→'] as $p)
            <button class="w-8 h-8 rounded-lg text-xs font-medium transition-all {{ $p === 1 ? 'bg-red-500 text-white' : 'border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-500 hover:border-red-300' }}">{{ $p }}</button>
            @endforeach
        </div>
    </div>
</div>

@endsection
