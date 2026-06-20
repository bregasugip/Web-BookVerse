@extends('layouts.dashboard')
@section('title', 'Detail Pesanan - Seller')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $order->order_number)

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/seller/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/seller/orders" class="sidebar-link active"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pesanan Masuk</span></a>
<a href="/seller/revenue" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pendapatan</span></a>
<a href="/seller/reviews" class="sidebar-link"><span><x-lucide-star class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Ulasan</span></a>
<a href="/seller/profile" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Profil Toko</span></a>
@endsection

@section('content')
@php
    $statusConfig = [
        'pending'    => ['text-yellow-700 bg-yellow-100', 'Menunggu Pembayaran'],
        'paid'       => ['text-blue-700 bg-blue-100', 'Pembayaran Diterima'],
        'processing' => ['text-orange-700 bg-orange-100', 'Sedang Diproses'],
        'shipped'    => ['text-purple-700 bg-purple-100', 'Sedang Dikirim'],
        'delivered'  => ['text-green-700 bg-green-100', 'Selesai'],
        'cancelled'  => ['text-red-700 bg-red-100', 'Dibatalkan'],
    ];
    [$statusClass, $statusLabel] = $statusConfig[$order->status] ?? ['text-gray-600 bg-gray-100', ucfirst($order->status)];
@endphp

<a href="{{ route('seller.orders') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-red-500 transition-colors mb-6">
    <x-lucide-arrow-left class="w-4 h-4" /> Kembali ke Pesanan Masuk
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Status Card --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="font-black text-gray-900 dark:text-white">{{ $order->order_number }}</h2>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $order->created_at->format('d F Y, H:i') }}</p>
                </div>
                <span class="text-sm font-bold px-4 py-1.5 rounded-full {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>

            {{-- Ship Button --}}
            @if(in_array($order->status, ['paid', 'processing']))
            <div class="border-t border-gray-100 dark:border-slate-700 pt-4">
                <form action="{{ route('seller.orders.ship', $order->id) }}" method="POST"
                      onsubmit="return confirm('Tandai pesanan ini sebagai DIKIRIM?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-primary text-sm px-6 py-2.5 flex items-center gap-2">
                        <x-lucide-truck class="w-4 h-4" /> Tandai Pesanan Dikirim
                    </button>
                </form>
            </div>
            @elseif($order->status === 'shipped')
            <div class="border-t border-gray-100 dark:border-slate-700 pt-4">
                <div class="flex items-center gap-2 text-purple-600 dark:text-purple-400 text-sm font-semibold">
                    <x-lucide-truck class="w-5 h-5" />
                    Pesanan sudah dikirim pada {{ $order->shipped_at?->format('d M Y, H:i') ?? '-' }}
                </div>
            </div>
            @elseif($order->status === 'delivered')
            <div class="border-t border-gray-100 dark:border-slate-700 pt-4">
                <div class="flex items-center gap-2 text-green-600 dark:text-green-400 text-sm font-semibold">
                    <x-lucide-check-circle class="w-5 h-5" />
                    Pesanan selesai pada {{ $order->delivered_at?->format('d M Y, H:i') ?? '-' }}
                </div>
            </div>
            @endif
        </div>

        {{-- Seller's Items in This Order --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-white">Buku Kamu dalam Pesanan Ini</h3>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-slate-700">
                @foreach($sellerItems as $item)
                <div class="flex items-center gap-4 p-5">
                    <div class="w-12 h-16 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex-shrink-0 flex items-center justify-center overflow-hidden shadow-md">
                        @if($item->book?->image)
                            <img src="{{ asset('storage/' . $item->book->image) }}" class="w-full h-full object-cover" alt="">
                        @else
                            <p class="text-white text-[9px] font-bold text-center px-1">{{ Str::limit($item->book?->title ?? '?', 10) }}</p>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 dark:text-white text-sm truncate">{{ $item->book?->title ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-400">{{ $item->book?->author }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm text-gray-500">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        <p class="font-bold text-green-600 dark:text-green-400">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-3 bg-gray-50 dark:bg-slate-900/30 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Total Pendapatanmu</span>
                <span class="text-lg font-black text-green-600 dark:text-green-400">
                    Rp {{ number_format($sellerItems->sum('subtotal'), 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Right: Buyer & Shipping --}}
    <div class="space-y-5">
        {{-- Buyer --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                <x-lucide-user class="w-4 h-4 text-red-500" /> Pembeli
            </h3>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($order->user?->name ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $order->user?->name ?? '-' }}</p>
                    <p class="text-xs text-gray-400">{{ $order->user?->email }}</p>
                </div>
            </div>
        </div>

        {{-- Shipping --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                <x-lucide-map-pin class="w-4 h-4 text-red-500" /> Alamat Pengiriman
            </h3>
            <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $order->shipping_name }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $order->shipping_phone }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $order->shipping_address }}</p>
            <p class="text-sm text-gray-500">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
        </div>

        {{-- Notes --}}
        @if($order->notes)
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                <x-lucide-file-text class="w-4 h-4 text-red-500" /> Catatan Pembeli
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 italic bg-gray-50 dark:bg-slate-900/40 rounded-lg p-3">"{{ $order->notes }}"</p>
        </div>
        @endif
    </div>
</div>
@endsection
