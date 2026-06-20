@extends('layouts.dashboard')
@section('title', 'Laporan Pendapatan - Seller BookVerse')
@section('page-title', 'Laporan Pendapatan')
@section('page-subtitle', 'Pantau detail keuangan dan hasil penjualan Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/seller/books" class="sidebar-link ">
    <span class="text-lg"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Buku</span>
</a>
<a href="/seller/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Masuk</span>
</a>
<a href="/seller/revenue" class="sidebar-link active">
    <span class="text-lg"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pendapatan</span>
</a>
<a href="/seller/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan</span>
</a>
<a href="/seller/profile" class="sidebar-link ">
    <span class="text-lg"><x-lucide-store class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil Toko</span>
</a>
<a href="/seller/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@section('content')

@php
    $usesDummy = $history->isEmpty() && $dummyHistory;
@endphp

{{-- Stats Row --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border-l-4 border-green-400 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                <x-lucide-check-circle class="w-5 h-5 text-green-600 dark:text-green-400" />
            </div>
            <span class="text-xs font-bold px-2 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">+18.4%</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">Rp {{ number_format($deliveredRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-500 dark:text-slate-400">Pendapatan Bersih (Selesai)</p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border-l-4 border-yellow-400 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center">
                <x-lucide-clock class="w-5 h-5 text-yellow-600 dark:text-yellow-400" />
            </div>
            <span class="text-xs font-semibold text-yellow-600 dark:text-yellow-400">Menunggu</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">Rp {{ number_format($pendingRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-500 dark:text-slate-400">Pendapatan Tertunda (Pending)</p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border-l-4 border-purple-400 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                <x-lucide-calendar class="w-5 h-5 text-purple-600 dark:text-purple-400" />
            </div>
            <span class="text-xs font-semibold text-purple-600 dark:text-purple-400">Juni 2026</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-500 dark:text-slate-400">Pendapatan Bulan Ini</p>
    </div>
</div>

{{-- History Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-slate-700">
        <div>
            <h3 class="font-bold text-gray-900 dark:text-white text-base">Riwayat Transaksi</h3>
            <p class="text-xs text-gray-400 mt-0.5">Seluruh catatan penjualan toko Anda</p>
        </div>
        <button class="flex items-center gap-1.5 text-sm font-semibold text-blue-500 hover:text-blue-600 transition-colors">
            <x-lucide-download class="w-4 h-4" /> Ekspor
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30 border-b border-gray-100 dark:border-slate-700">
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">ID Pesanan</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Harga Satuan</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Qty</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Subtotal</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">

                @if($usesDummy)
                    {{-- DUMMY DATA --}}
                    @foreach($dummyHistory as $item)
                    @php
                        $statusLabel = match($item['status']) {
                            'delivered'  => ['Selesai',       'bg-green-100  dark:bg-green-900/30  text-green-700  dark:text-green-400'],
                            'shipped'    => ['Dikirim',       'bg-blue-100   dark:bg-blue-900/30   text-blue-700   dark:text-blue-400'],
                            'processing' => ['Diproses',      'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400'],
                            'pending'    => ['Menunggu Bayar','bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'],
                            default      => ['Dibatalkan',    'bg-red-100    dark:bg-red-900/30    text-red-700    dark:text-red-400'],
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-5 py-4 font-mono text-xs font-bold text-blue-600 dark:text-blue-400">#{{ $item['id'] }}</td>
                        <td class="px-5 py-4 text-sm font-semibold text-gray-900 dark:text-white">{{ $item['book'] }}</td>
                        <td class="px-5 py-4 text-sm text-gray-500 dark:text-slate-400">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-sm text-gray-900 dark:text-white font-semibold">{{ $item['qty'] }}</td>
                        <td class="px-5 py-4 text-sm font-bold text-green-600 dark:text-green-400">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-xs text-gray-500 dark:text-gray-400">{{ $item['date'] }}</td>
                        <td class="px-5 py-4">
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $statusLabel[1] }}">{{ $statusLabel[0] }}</span>
                        </td>
                    </tr>
                    @endforeach

                @else
                    {{-- REAL DB DATA --}}
                    @forelse($history as $item)
                    @php
                        $status = $item->order->status ?? 'pending';
                        $statusLabel = match($status) {
                            'delivered'  => ['Selesai',       'bg-green-100  dark:bg-green-900/30  text-green-700  dark:text-green-400'],
                            'shipped'    => ['Dikirim',       'bg-blue-100   dark:bg-blue-900/30   text-blue-700   dark:text-blue-400'],
                            'processing' => ['Diproses',      'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400'],
                            'pending'    => ['Menunggu Bayar','bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'],
                            default      => ['Dibatalkan',    'bg-red-100    dark:bg-red-900/30    text-red-700    dark:text-red-400'],
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-5 py-4 font-mono text-xs font-bold text-blue-600 dark:text-blue-400">#BV-ORD-{{ $item->order->id ?? $item->order_id }}</td>
                        <td class="px-5 py-4 text-sm font-semibold text-gray-900 dark:text-white">{{ $item->book->title ?? 'Buku' }}</td>
                        <td class="px-5 py-4 text-sm text-gray-500 dark:text-slate-400">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-sm text-gray-900 dark:text-white font-semibold">{{ $item->quantity }}</td>
                        <td class="px-5 py-4 text-sm font-bold text-green-600 dark:text-green-400">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-xs text-gray-600 dark:text-gray-400">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4">
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $statusLabel[1] }}">{{ $statusLabel[0] }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-500 dark:text-slate-400">
                            <x-lucide-circle-dollar-sign class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                            <p class="font-semibold">Belum ada transaksi yang tercatat</p>
                        </td>
                    </tr>
                    @endforelse
                @endif

            </tbody>
        </table>
    </div>

    @if(!$usesDummy && $history->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $history->links() }}
    </div>
    @endif
</div>

@endsection


