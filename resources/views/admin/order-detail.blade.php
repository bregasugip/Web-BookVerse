@extends('layouts.dashboard')
@section('title', 'Detail Pesanan - Admin')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $order->order_number)

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link active"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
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

<a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-red-500 transition-colors mb-6">
    <x-lucide-arrow-left class="w-4 h-4" /> Kembali ke Semua Pesanan
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Order Info --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Order Header --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="font-black text-gray-900 dark:text-white text-lg">{{ $order->order_number }}</h2>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $order->created_at->format('d F Y, H:i') }}</p>
                </div>
                <span class="text-sm font-bold px-4 py-1.5 rounded-full {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>

            {{-- Update Status --}}
            <div class="border-t border-gray-100 dark:border-slate-700 pt-4">
                <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 mb-2">Update Status Pesanan:</p>
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="flex flex-wrap gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="form-input text-sm flex-1 min-w-0">
                        @foreach(['pending'=>'Menunggu','paid'=>'Dibayar','processing'=>'Diproses','shipped'=>'Dikirim','delivered'=>'Selesai','cancelled'=>'Batal'] as $s => $l)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary text-sm px-4 py-2">Update</button>
                </form>
            </div>
        </div>

        {{-- Items --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-white">Item Pesanan ({{ $order->items->count() }})</h3>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-slate-700">
                @foreach($order->items as $item)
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
                        <p class="text-xs text-gray-400 mt-0.5">Penjual: {{ $item->seller?->name ?? '-' }}</p>
                        @if($item->book?->sellerProfile)
                        <p class="text-xs text-gray-400">Toko: {{ $item->book->sellerProfile->store_name }}</p>
                        @endif
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm text-gray-500">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        <p class="font-bold text-gray-900 dark:text-white">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 bg-gray-50 dark:bg-slate-900/30 border-t border-gray-100 dark:border-slate-700 space-y-2">
                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                    <span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                    <span>Ongkir</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 dark:text-white pt-1 border-t border-gray-200 dark:border-slate-600">
                    <span>Total</span>
                    <span class="text-red-500 text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Buyer & Shipping --}}
    <div class="space-y-5">
        {{-- Buyer Info --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                <x-lucide-user class="w-4 h-4 text-red-500" /> Info Pembeli
            </h3>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($order->user?->name ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $order->user?->name ?? '-' }}</p>
                    <p class="text-xs text-gray-400">{{ $order->user?->email }}</p>
                </div>
            </div>
        </div>

        {{-- Shipping Address --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                <x-lucide-map-pin class="w-4 h-4 text-red-500" /> Alamat Pengiriman
            </h3>
            <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $order->shipping_name }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $order->shipping_phone }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $order->shipping_address }}</p>
            <p class="text-sm text-gray-500">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
        </div>

        {{-- Timeline --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                <x-lucide-clock class="w-4 h-4 text-red-500" /> Timeline
            </h3>
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Pesanan Dibuat</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                @if($order->shipped_at)
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-purple-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Pesanan Dikirim</p>
                        <p class="text-xs text-gray-400">{{ $order->shipped_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                @endif
                @if($order->delivered_at)
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-green-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Pesanan Diterima</p>
                        <p class="text-xs text-gray-400">{{ $order->delivered_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                @endif
                @if($order->cancelled_at)
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-red-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-xs font-semibold text-red-600">Pesanan Dibatalkan</p>
                        <p class="text-xs text-gray-400">{{ $order->cancelled_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
