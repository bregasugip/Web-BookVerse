@extends('layouts.dashboard')
@section('title', 'Laporan Keuangan - Admin BookVerse')
@section('page-title', 'Laporan Keuangan')
@section('page-subtitle', 'Informasi pendapatan, transaksi, dan riwayat keuangan platform BookVerse')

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
<a href="/admin/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Semua Pesanan</span>
</a>
<a href="/admin/finance" class="sidebar-link active">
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
        ['lucide-circle-dollar-sign', 'Rp 142.840.000', 'Total Pendapatan', 'border-green-300 text-green-500'],
        ['lucide-trending-up', 'Rp 12.450.000', 'Pendapatan Bulan Ini', 'border-blue-300 text-blue-500'],
        ['lucide-percent', 'Rp 1.428.400', 'Biaya Layanan (1%)', 'border-purple-300 text-purple-500'],
        ['lucide-wallet', 'Rp 8.210.000', 'Dana Siap Tarik', 'border-orange-300 text-orange-500']
    ];
    @endphp
    @foreach($stats as $s)
    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 {{ explode(' ', $s[3])[0] }} shadow-sm flex items-center gap-3">
        <span class="text-2xl {{ explode(' ', $s[3])[1] ?? '' }}">
            <x-dynamic-component :component="$s[0]" class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-base md:text-lg font-black text-gray-900 dark:text-white">{{ $s[1] }}</p>
            <p class="text-xs text-gray-400">{{ $s[2] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <select class="form-input text-sm w-36">
            <option>Semua Jenis</option>
            <option>Penjualan</option>
            <option>Penarikan Dana</option>
            <option>Pengembalian Dana</option>
        </select>
        <select class="form-input text-sm w-36">
            <option>Semua Status</option>
            <option>Berhasil</option>
            <option>Diproses</option>
            <option>Gagal</option>
        </select>
    </div>
    <button class="btn-primary text-sm py-2 px-4">
        <x-lucide-download class="w-4 h-4 inline-block text-current mr-1" /> Ekspor File Excel
    </button>
</div>

{{-- Finance Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="w-8 px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">ID Transaksi</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Detail</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Jenis</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Jumlah</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @php
                $transactions = [
                    ['TX-908123', 'Penjualan Buku (Atomic Habits, dll)', 'income', 273000, '12 Jun 2024', 'success'],
                    ['TX-908122', 'Penarikan Dana Toko (Gramedia Official)', 'withdraw', 1500000, '11 Jun 2024', 'success'],
                    ['TX-908121', 'Penjualan Buku (Sapiens)', 'income', 115000, '08 Jun 2024', 'success'],
                    ['TX-908120', 'Penjualan Buku (Filosofi Teras, dll)', 'income', 144000, '01 Jun 2024', 'success'],
                    ['TX-908119', 'Penarikan Dana Toko (Buku Ilmu Store)', 'withdraw', 750000, '30 Mei 2024', 'processing'],
                    ['TX-908118', 'Pengembalian Dana Pembeli (Refund #BV-2024-007)', 'refund', 72000, '16 Mei 2024', 'success'],
                ];
                @endphp
                @foreach($transactions as $tx)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                    <td class="px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></td>
                    <td class="px-4 py-3 font-mono text-sm font-bold text-gray-700 dark:text-slate-300">{{ $tx[0] }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white font-medium">{{ $tx[1] }}</td>
                    <td class="px-4 py-3 text-xs">
                        <span class="font-semibold px-2 py-0.5 rounded-lg
                            @if($tx[2] === 'income') bg-green-50 dark:bg-green-950/30 text-green-600 dark:text-green-400
                            @elseif($tx[2] === 'withdraw') bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400
                            @else bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 @endif">
                            @if($tx[2] === 'income') Penjualan
                            @elseif($tx[2] === 'withdraw') Penarikan
                            @else Refund @endif
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm font-bold @if($tx[2] === 'income') text-green-600 dark:text-green-400 @else text-red-500 @endif">
                        {{ $tx[2] === 'income' ? '+' : '-' }} Rp {{ number_format($tx[3], 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $tx[4] }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            @if($tx[5] === 'success') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @elseif($tx[5] === 'processing') bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                            @else bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 @endif">
                            @if($tx[5] === 'success') Berhasil
                            @elseif($tx[5] === 'processing') Diproses
                            @else Gagal @endif
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        <span class="text-xs text-gray-500 dark:text-slate-400">Halaman 1 dari 84</span>
        <div class="flex gap-1">
            @foreach(['←', 1, 2, 3, '...', 84, '→'] as $p)
            <button class="w-8 h-8 rounded-lg text-xs font-medium transition-all {{ $p === 1 ? 'bg-red-500 text-white' : 'border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-500 hover:border-red-300' }}">{{ $p }}</button>
            @endforeach
        </div>
    </div>
</div>

@endsection
