@extends('layouts.dashboard')
@section('title', 'Dashboard Saya - BookVerse')
@section('page-title', 'Dashboard Pembeli')
@section('page-subtitle', 'Selamat datang kembali, {{ auth()->user()->name }}!')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link active">
    <span><x-lucide-home class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link">
    <span><x-lucide-shopping-bag class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Saya</span>
</a>
<a href="/buyer/wishlist" class="sidebar-link">
    <span><x-lucide-heart class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Wishlist</span>
</a>
<a href="/buyer/reviews" class="sidebar-link">
    <span><x-lucide-star class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan Saya</span>
</a>
<a href="/buyer/addresses" class="sidebar-link">
    <span><x-lucide-map-pin class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat</span>
</a>
<a href="/buyer/profile" class="sidebar-link">
    <span><x-lucide-user class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Profil</span>
</a>
@endsection

@section('content')
@php
    $shippedCount    = $orderCounts['shipped']    ?? 0;
    $pendingCount    = $orderCounts['pending']    ?? 0;
    $processingCount = $orderCounts['processing'] ?? 0;
    $deliveredCount  = $orderCounts['delivered']  ?? 0;
@endphp

{{-- Welcome Card --}}
<div class="bg-gradient-to-r from-slate-900 via-red-950 to-slate-900 rounded-2xl p-6 mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-black text-white mb-1">Halo, {{ auth()->user()->name }}! 👋</h2>
        <p class="text-slate-400 text-sm">
            @if($shippedCount > 0)
                Kamu punya <span class="text-red-400 font-bold">{{ $shippedCount }} pesanan</span> yang sedang dalam pengiriman.
            @elseif($processingCount > 0)
                Kamu punya <span class="text-blue-400 font-bold">{{ $processingCount }} pesanan</span> yang sedang diproses.
            @else
                Selamat berbelanja di BookVerse!
            @endif
        </p>
        <div class="flex items-center gap-4 mt-3">
            <div class="text-center">
                <p class="text-white font-black">{{ $totalOrders }}</p>
                <p class="text-slate-400 text-xs">Pesanan</p>
            </div>
            <div class="w-px h-8 bg-white/10"></div>
            <div class="text-center">
                <p class="text-white font-black">{{ $wishlistCount }}</p>
                <p class="text-slate-400 text-xs">Wishlist</p>
            </div>
            <div class="w-px h-8 bg-white/10"></div>
            <div class="text-center">
                <p class="text-white font-black">{{ $reviewCount }}</p>
                <p class="text-slate-400 text-xs">Ulasan</p>
            </div>
        </div>
    </div>
    <a href="/katalog" class="btn-primary px-6 py-3 text-sm whitespace-nowrap flex items-center gap-2">
        <x-lucide-shopping-bag class="w-4 h-4" /> Belanja Sekarang
    </a>
</div>

{{-- Status Summary --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('buyer.orders') }}?status=pending"
       class="bg-yellow-50 dark:bg-yellow-900/10 border-yellow-200 dark:border-yellow-800 text-yellow-600 dark:text-yellow-400 border rounded-2xl p-4 text-center hover:shadow-md transition-all cursor-pointer block">
        <div class="mb-2"><x-lucide-clock class="w-6 h-6 mx-auto" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $pendingCount }}</p>
        <p class="text-xs mt-1">Menunggu Bayar</p>
    </a>
    <a href="{{ route('buyer.orders') }}?status=processing"
       class="bg-blue-50 dark:bg-blue-900/10 border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400 border rounded-2xl p-4 text-center hover:shadow-md transition-all cursor-pointer block">
        <div class="mb-2"><x-lucide-package class="w-6 h-6 mx-auto" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $processingCount }}</p>
        <p class="text-xs mt-1">Diproses</p>
    </a>
    <a href="{{ route('buyer.orders') }}?status=shipped"
       class="bg-purple-50 dark:bg-purple-900/10 border-purple-200 dark:border-purple-800 text-purple-600 dark:text-purple-400 border rounded-2xl p-4 text-center hover:shadow-md transition-all cursor-pointer block">
        <div class="mb-2"><x-lucide-truck class="w-6 h-6 mx-auto" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $shippedCount }}</p>
        <p class="text-xs mt-1">Dikirim</p>
    </a>
    <a href="{{ route('buyer.orders') }}?status=delivered"
       class="bg-green-50 dark:bg-green-900/10 border-green-200 dark:border-green-800 text-green-600 dark:text-green-400 border rounded-2xl p-4 text-center hover:shadow-md transition-all cursor-pointer block">
        <div class="mb-2"><x-lucide-check class="w-6 h-6 mx-auto" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $deliveredCount }}</p>
        <p class="text-xs mt-1">Selesai</p>
    </a>
</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Recent Orders --}}
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-white">Pesanan Terbaru</h3>
                <a href="{{ route('buyer.orders') }}" class="text-red-500 text-xs font-medium hover:text-red-600">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($recentOrders as $order)
                @php
                    $statusBadges = [
                        'pending'    => 'bg-yellow-100 text-yellow-700',
                        'paid'       => 'bg-blue-100 text-blue-700',
                        'processing' => 'bg-orange-100 text-orange-700',
                        'shipped'    => 'bg-purple-100 text-purple-700',
                        'delivered'  => 'bg-green-100 text-green-700',
                        'cancelled'  => 'bg-red-100 text-red-700',
                    ];
                    $statusLabels = [
                        'pending' => 'Menunggu', 'paid' => 'Dibayar', 'processing' => 'Diproses',
                        'shipped' => 'Dikirim', 'delivered' => 'Selesai', 'cancelled' => 'Batal',
                    ];
                @endphp
                <div class="p-5 hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <span class="text-xs font-mono text-blue-600 dark:text-blue-400">{{ $order->order_number }}</span>
                            <span class="mx-2 text-gray-300 dark:text-slate-600">•</span>
                            <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $statusBadges[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-1.5 mb-3">
                        @foreach($order->items->take(2) as $item)
                        <span class="text-xs bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-gray-400 px-2 py-1 rounded-lg truncate max-w-xs">
                            {{ $item->book?->title ?? 'N/A' }}
                        </span>
                        @endforeach
                        @if($order->items->count() > 2)
                        <span class="text-xs bg-gray-100 dark:bg-slate-700 text-gray-400 px-2 py-1 rounded-lg">
                            +{{ $order->items->count() - 2 }} lagi
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-red-500">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        <a href="{{ route('buyer.orders.show', $order->id) }}"
                           class="text-xs border border-gray-200 dark:border-slate-600 text-gray-600 dark:text-gray-400 px-3 py-1.5 rounded-lg hover:border-red-300 hover:text-red-500 transition-colors font-medium">
                            Detail
                        </a>
                    </div>
                </div>
                @empty
                <div class="p-10 text-center">
                    <x-lucide-shopping-bag class="w-12 h-12 mx-auto text-gray-300 mb-3" />
                    <p class="text-gray-500 text-sm">Belum ada pesanan.</p>
                    <a href="/katalog" class="text-red-500 text-sm font-medium mt-2 inline-block hover:text-red-600">
                        Mulai belanja sekarang →
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right Sidebar --}}
    <div class="space-y-5">
        {{-- Quick Stats --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                <x-lucide-bar-chart class="w-5 h-5 text-red-500" /> Ringkasan Akun
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-slate-700">
                    <span class="text-sm text-gray-500">Total Pesanan</span>
                    <span class="font-bold text-gray-900 dark:text-white">{{ $totalOrders }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-slate-700">
                    <span class="text-sm text-gray-500">Selesai</span>
                    <span class="font-bold text-green-600">{{ $deliveredCount }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-slate-700">
                    <span class="text-sm text-gray-500">Wishlist</span>
                    <span class="font-bold text-red-500">{{ $wishlistCount }}</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-sm text-gray-500">Ulasan Diberikan</span>
                    <span class="font-bold text-yellow-500">{{ $reviewCount }}</span>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
            <div class="space-y-2">
                <a href="/katalog" class="flex items-center gap-3 p-3 rounded-xl bg-red-50 dark:bg-red-900/10 hover:bg-red-100 dark:hover:bg-red-900/20 transition-colors">
                    <div class="w-8 h-8 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                        <x-lucide-book-open class="w-4 h-4 text-red-500" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-red-700 dark:text-red-400">Jelajahi Buku</p>
                        <p class="text-xs text-red-500">Temukan buku favoritmu</p>
                    </div>
                </a>
                <a href="{{ route('buyer.orders') }}" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 dark:bg-blue-900/10 hover:bg-blue-100 transition-colors">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <x-lucide-shopping-bag class="w-4 h-4 text-blue-500" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-blue-700 dark:text-blue-400">Lacak Pesanan</p>
                        <p class="text-xs text-blue-500">{{ $shippedCount }} sedang dikirim</p>
                    </div>
                </a>
                <a href="{{ route('buyer.wishlist') }}" class="flex items-center gap-3 p-3 rounded-xl bg-pink-50 dark:bg-pink-900/10 hover:bg-pink-100 transition-colors">
                    <div class="w-8 h-8 bg-pink-100 dark:bg-pink-900/30 rounded-lg flex items-center justify-center">
                        <x-lucide-heart class="w-4 h-4 text-pink-500" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-pink-700 dark:text-pink-400">Wishlist Saya</p>
                        <p class="text-xs text-pink-500">{{ $wishlistCount }} buku disimpan</p>
                    </div>
                </a>
                <a href="{{ route('buyer.reviews') }}" class="flex items-center gap-3 p-3 rounded-xl bg-yellow-50 dark:bg-yellow-900/10 hover:bg-yellow-100 transition-colors">
                    <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center">
                        <x-lucide-star class="w-4 h-4 text-yellow-500" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-yellow-700 dark:text-yellow-400">Ulasan Saya</p>
                        <p class="text-xs text-yellow-500">{{ $reviewCount }} ulasan diberikan</p>
                    </div>
                </a>
            </div>
        </div>

        {{-- Pengeluaran Chart --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-gray-900 dark:text-white mb-1 flex items-center gap-2">
                <x-lucide-trending-up class="w-5 h-5 text-red-500" /> Pengeluaran
            </h3>
            <p class="text-xs text-gray-400 mb-4">6 bulan terakhir (ilustrasi)</p>
            <canvas id="spendingChart" height="180"></canvas>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor  = isDark ? 'rgba(148,163,184,0.1)' : 'rgba(0,0,0,0.05)';
    const labelColor = isDark ? '#94A3B8' : '#6B7280';

    new Chart(document.getElementById('spendingChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
            datasets: [{
                data: [150000, 350000, 220000, 480000, 290000, 388000],
                borderColor: '#E8533A',
                backgroundColor: 'rgba(232,83,58,0.08)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointBackgroundColor: '#E8533A',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: labelColor, font: { size: 10 } } },
                y: { grid: { color: gridColor }, ticks: { color: labelColor, font: { size: 10 }, callback: v => 'Rp' + (v/1000) + 'K' } }
            }
        }
    });
});
</script>
@endpush
