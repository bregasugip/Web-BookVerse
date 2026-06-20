@extends('layouts.dashboard')
@section('title', 'Pesanan Masuk - Seller BookVerse')
@section('page-title', 'Pesanan Masuk')
@section('page-subtitle', 'Manajemen pesanan buku yang masuk ke toko Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/seller/books" class="sidebar-link ">
    <span class="text-lg"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Buku</span>
</a>
<a href="/seller/orders" class="sidebar-link active">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Masuk</span>
</a>
<a href="/seller/revenue" class="sidebar-link ">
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

{{-- Stats Row --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
        $stats = [
            ['lucide-shopping-cart', $orders->total() ?? 0, 'Total Pesanan Toko', 'border-blue-300 text-blue-500'],
            ['lucide-clock', $orders->where('order.status', 'pending')->count(), 'Pemesanan Pending', 'border-yellow-300 text-yellow-500'],
            ['lucide-package', $orders->where('order.status', 'processing')->count(), 'Sedang Diproses', 'border-orange-300 text-orange-500'],
            ['lucide-check-circle', $orders->where('order.status', 'delivered')->count(), 'Telah Diterima', 'border-green-300 text-green-500']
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
            <input type="text" placeholder="Cari pesanan..." class="form-input pl-9 text-sm w-64 rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
            <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        </div>
    </div>
    <button class="btn-outline-primary text-sm py-2 px-4 rounded-xl">
        <x-lucide-download class="w-4 h-4 inline-block text-current mr-1" /> Ekspor Laporan
    </button>
</div>

{{-- Orders Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30 border-b border-gray-100 dark:border-slate-700">
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">ID Pesanan</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Pembeli</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Qty</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Subtotal</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($orders as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-5 py-4 font-mono text-xs font-bold text-blue-600 dark:text-blue-400">#BV-ORD-{{ $item->order->id ?? $item->order_id }}</td>
                    <td class="px-5 py-4">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $item->order->user->name ?? 'Pembeli' }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-sm text-gray-600 dark:text-slate-400 font-medium">{{ $item->book->title ?? 'Buku' }}</p>
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-900 dark:text-white font-semibold">{{ $item->quantity }}</td>
                    <td class="px-5 py-4 text-sm font-bold text-red-500">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-xs text-gray-600 dark:text-gray-400">{{ $item->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        @php
                            $status = $item->order->status ?? 'pending';
                        @endphp
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full
                            @if($status === 'delivered') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @elseif($status === 'pending') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400
                            @elseif($status === 'processing') bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400
                            @elseif($status === 'shipped') bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                            @else bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 @endif">
                            @if($status === 'delivered') Selesai
                            @elseif($status === 'pending') Menunggu Bayar
                            @elseif($status === 'processing') Diproses
                            @elseif($status === 'shipped') Dikirim
                            @else Dibatalkan @endif
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Lihat">
                                <x-lucide-eye class="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-500 dark:text-slate-400">
                        <x-lucide-shopping-cart class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        Belum ada pesanan masuk untuk toko Anda.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $orders->links() }}
    </div>
    @endif
</div>

@endsection
