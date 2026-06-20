@extends('layouts.dashboard')
@section('title', 'Riwayat Pesanan - BookVerse')
@section('page-title', 'Riwayat Pesanan')
@section('page-subtitle', 'Semua transaksi pembelian kamu')

@section('sidebar-links')
@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-home class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link active">
    <span class="text-lg"><x-lucide-shopping-bag class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Saya</span>
</a>
<a href="/buyer/wishlist" class="sidebar-link ">
    <span class="text-lg"><x-lucide-heart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Wishlist</span>
</a>
<a href="/buyer/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan Saya</span>
</a>
<a href="/buyer/addresses" class="sidebar-link ">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat</span>
</a>
<a href="/buyer/profile" class="sidebar-link ">
    <span class="text-lg"><x-lucide-user class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil</span>
</a>
@endsection

@section('content')

{{-- Filter Tabs --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm mb-6" x-data="{ tab: 'all' }">
    <div class="flex gap-1 p-2 overflow-x-auto">
        <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-700'" class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all">Semua (12)</button>
        <button @click="tab = 'pending'" :class="tab === 'pending' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-700'" class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all"><x-lucide-clock class="w-5 h-5 inline-block text-current" /> Menunggu (1)</button>
        <button @click="tab = 'processing'" :class="tab === 'processing' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-700'" class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all"><x-lucide-package class="w-5 h-5 inline-block text-current" /> Diproses (2)</button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-700'" class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all"><x-lucide-truck class="w-5 h-5 inline-block text-current" /> Dikirim (2)</button>
        <button @click="tab = 'delivered'" :class="tab === 'delivered' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-700'" class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all"><x-lucide-check class="w-5 h-5 inline-block text-current" /> Selesai (7)</button>
        <button @click="tab = 'cancelled'" :class="tab === 'cancelled' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-700'" class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all"><x-lucide-x class="w-5 h-5 inline-block text-current" /> Batal (0)</button>
    </div>
</div>

{{-- Search & Filter Bar --}}
<div class="flex flex-wrap gap-3 mb-6">
    <div class="relative flex-1 min-w-48">
        <input type="text" placeholder="Cari pesanan atau buku..." class="form-input pl-9 text-sm w-full">
        <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
    </div>
    <select class="form-input text-sm w-36">
        <option>Semua Waktu</option>
        <option>Bulan Ini</option>
        <option>3 Bulan Lalu</option>
        <option>6 Bulan Lalu</option>
    </select>
    <button class="btn-outline-primary text-sm py-2 px-4">
        <x-lucide-filter class="w-4 h-4 inline-block text-current" />
        Filter
    </button>
</div>

{{-- Orders List --}}
@php
$orders = [
    [
        'id' => '#BV-2024-012',
        'date' => '12 Jun 2024',
        'status' => 'shipped',
        'total' => 'Rp 273.000',
        'books' => [
            ['Atomic Habits', 'James Clear', 1, 89000, 'from-red-400 to-orange-500'],
            ['Deep Work', 'Cal Newport', 2, 92000, 'from-emerald-600 to-green-800'],
        ],
        'shipping' => 'JNE Regular • No. Resi: JNE123456789ID',
        'eta' => 'Estimasi tiba: 14-15 Jun 2024',
    ],
    [
        'id' => '#BV-2024-011',
        'date' => '8 Jun 2024',
        'status' => 'delivered',
        'total' => 'Rp 115.000',
        'books' => [
            ['Sapiens', 'Yuval Noah Harari', 1, 115000, 'from-purple-500 to-violet-600'],
        ],
        'shipping' => 'SiCepat BEST • Sudah diterima 10 Jun 2024',
        'eta' => 'Selesai',
    ],
    [
        'id' => '#BV-2024-010',
        'date' => '1 Jun 2024',
        'status' => 'delivered',
        'total' => 'Rp 144.000',
        'books' => [
            ['Filosofi Teras', 'Henry Manampiring', 1, 65000, 'from-amber-500 to-orange-500'],
            ['Ikigai', 'Héctor García', 1, 79000, 'from-red-600 to-pink-700'],
        ],
        'shipping' => 'JNE Regular • Sudah diterima 4 Jun 2024',
        'eta' => 'Selesai',
    ],
    [
        'id' => '#BV-2024-009',
        'date' => '25 Mei 2024',
        'status' => 'pending',
        'total' => 'Rp 89.000',
        'books' => [
            ['Zero to One', 'Peter Thiel', 1, 94000, 'from-sky-500 to-blue-700'],
        ],
        'shipping' => 'Belum dipilih',
        'eta' => 'Menunggu pembayaran',
    ],
];
@endphp

<div class="space-y-4">
    @foreach($orders as $order)
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
        {{-- Order Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 bg-gray-50 dark:bg-slate-900/40 border-b border-gray-100 dark:border-slate-700">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="font-mono text-sm font-bold text-blue-600 dark:text-blue-400">{{ $order['id'] }}</span>
                <span class="text-gray-300 dark:text-slate-600">|</span>
                <span class="text-sm text-gray-500 dark:text-slate-400">{{ $order['date'] }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold px-3 py-1 rounded-full status-{{ $order['status'] }}">
                    @switch($order['status'])
                        @case('pending') <x-lucide-clock class="w-5 h-5 inline-block text-current" /> Menunggu Bayar @break
                        @case('processing') <x-lucide-package class="w-5 h-5 inline-block text-current" /> Diproses @break
                        @case('shipped') <x-lucide-truck class="w-5 h-5 inline-block text-current" /> Dikirim @break
                        @case('delivered') <x-lucide-check class="w-5 h-5 inline-block text-current" /> Selesai @break
                        @case('cancelled') <x-lucide-x class="w-5 h-5 inline-block text-current" /> Dibatalkan @break
                    @endswitch
                </span>
                <span class="font-black text-red-500">{{ $order['total'] }}</span>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="p-5 space-y-3">
            @foreach($order['books'] as $book)
            <div class="flex items-center gap-4">
                <div class="w-12 h-16 bg-gradient-to-br {{ $book[4] }} rounded-xl flex-shrink-0 shadow-md flex items-center justify-center">
                    <p class="text-white font-bold text-center text-xs px-1 leading-tight">{{ Str::limit($book[0], 10) }}</p>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $book[0] }}</p>
                    <p class="text-gray-400 text-xs">{{ $book[1] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $book[2] }}x • Rp {{ number_format($book[3], 0, ',', '.') }}/item</p>
                </div>
                <span class="font-bold text-gray-900 dark:text-white text-sm whitespace-nowrap">
                    Rp {{ number_format($book[3] * $book[2], 0, ',', '.') }}
                </span>
            </div>
            @endforeach
        </div>

        {{-- Shipping Info --}}
        <div class="px-5 py-3 bg-blue-50 dark:bg-blue-900/10 border-t border-gray-50 dark:border-slate-700/50 flex items-center gap-2">
            <x-lucide-package class="w-4 h-4 text-blue-500 flex-shrink-0" />
            <div class="flex-1 text-xs text-blue-700 dark:text-blue-400">
                <span class="font-semibold">{{ $order['shipping'] }}</span>
                <span class="mx-2">•</span>
                <span>{{ $order['eta'] }}</span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-5 py-3.5 border-t border-gray-100 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2">
            <div class="text-xs text-gray-400">
                @if($order['status'] === 'shipped')
                    <x-lucide-map-pin class="w-5 h-5 inline-block text-current" /> Paket sedang dalam perjalanan ke alamat kamu
                @elseif($order['status'] === 'delivered')
                    <x-lucide-check class="w-5 h-5 inline-block text-current" /> Pesanan telah diterima
                @elseif($order['status'] === 'pending')
                    ⚠️ Segera lakukan pembayaran sebelum 13 Jun 2024 23:59
                @endif
            </div>
            <div class="flex gap-2">
                @if($order['status'] === 'pending')
                <button class="btn-primary text-xs px-4 py-2">Bayar Sekarang</button>
                @endif
                @if($order['status'] === 'shipped')
                <button class="bg-green-500 hover:bg-green-600 text-white text-xs px-4 py-2 rounded-lg font-semibold transition-colors"><x-lucide-check class="w-5 h-5 inline-block text-current" /> Pesanan Diterima</button>
                @endif
                @if($order['status'] === 'delivered')
                <button class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs px-4 py-2 rounded-lg font-semibold transition-colors"><x-lucide-star class="w-5 h-5 inline-block text-current" /> Beri Ulasan</button>
                <button class="border border-gray-200 dark:border-slate-600 text-gray-600 dark:text-gray-400 text-xs px-4 py-2 rounded-lg font-semibold hover:border-blue-300 hover:text-blue-500 transition-colors"><x-lucide-refresh-cw class="w-5 h-5 inline-block text-current" /> Beli Lagi</button>
                @endif
                <button class="border border-gray-200 dark:border-slate-600 text-gray-500 dark:text-gray-400 text-xs px-4 py-2 rounded-lg font-semibold hover:border-red-300 hover:text-red-500 transition-colors">Detail</button>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="flex items-center justify-center gap-2 mt-8">
    @foreach([1, 2, 3] as $page)
    <button class="w-9 h-9 rounded-xl text-sm font-medium transition-all {{ $page === 1 ? 'bg-red-500 text-white' : 'border border-gray-200 dark:border-slate-700 text-gray-600 dark:text-gray-400 hover:bg-red-50 hover:border-red-300 hover:text-red-500' }}">{{ $page }}</button>
    @endforeach
</div>

@endsection
