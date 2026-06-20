@extends('layouts.dashboard')
@section('title', 'Detail Pesanan - BookVerse')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $order->order_number)

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link">
    <span><x-lucide-home class="w-5 h-5 inline-block" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link active">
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
    $statusConfig = [
        'pending'    => ['text-yellow-600 bg-yellow-100', 'Menunggu Pembayaran'],
        'paid'       => ['text-blue-600 bg-blue-100', 'Pembayaran Diterima'],
        'processing' => ['text-orange-600 bg-orange-100', 'Sedang Diproses'],
        'shipped'    => ['text-purple-600 bg-purple-100', 'Sedang Dikirim'],
        'delivered'  => ['text-green-600 bg-green-100', 'Selesai'],
        'cancelled'  => ['text-red-600 bg-red-100', 'Dibatalkan'],
    ];
    [$statusClass, $statusLabel] = $statusConfig[$order->status] ?? ['text-gray-600 bg-gray-100', ucfirst($order->status)];
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Back button --}}
    <a href="{{ route('buyer.orders') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-red-500 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" /> Kembali ke Daftar Pesanan
    </a>

    {{-- Status Timeline --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="font-bold text-gray-900 dark:text-white">{{ $order->order_number }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $order->created_at->format('d F Y, H:i') }}</p>
            </div>
            <span class="text-sm font-bold px-4 py-2 rounded-full {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>

        {{-- Progress Steps --}}
        @php
            $steps = ['pending' => 0, 'paid' => 1, 'processing' => 2, 'shipped' => 3, 'delivered' => 4];
            $currentStep = $order->status === 'cancelled' ? -1 : ($steps[$order->status] ?? 0);
        @endphp
        @if($order->status !== 'cancelled')
        <div class="flex items-center">
            @foreach([['Menunggu Bayar','lucide-clock'], ['Dibayar','lucide-check-circle'], ['Diproses','lucide-package'], ['Dikirim','lucide-truck'], ['Selesai','lucide-check']] as $i => [$step, $icon])
            <div class="flex-1 flex flex-col items-center">
                <div class="w-9 h-9 rounded-full flex items-center justify-center
                    {{ $i <= $currentStep ? 'bg-green-500 text-white' : 'bg-gray-200 dark:bg-slate-700 text-gray-400' }}">
                    <x-dynamic-component :component="$icon" class="w-4 h-4" />
                </div>
                <p class="text-xs mt-1.5 font-medium text-center {{ $i <= $currentStep ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }}">{{ $step }}</p>
            </div>
            @if(!$loop->last)
            <div class="flex-1 h-0.5 mb-5 {{ $i < $currentStep ? 'bg-green-400' : 'bg-gray-200 dark:bg-slate-700' }}"></div>
            @endif
            @endforeach
        </div>
        @else
        <div class="text-center py-4">
            <x-lucide-x-circle class="w-10 h-10 text-red-400 mx-auto mb-2" />
            <p class="text-red-500 font-semibold">Pesanan Dibatalkan</p>
            @if($order->cancelled_at)
            <p class="text-xs text-gray-400 mt-1">{{ $order->cancelled_at->format('d M Y, H:i') }}</p>
            @endif
        </div>
        @endif
    </div>

    {{-- Items --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white">Item Pesanan</h3>
        </div>
        <div class="divide-y divide-gray-50 dark:divide-slate-700">
            @foreach($order->items as $item)
            <div class="flex items-center gap-4 p-5">
                <div class="w-14 h-18 rounded-xl overflow-hidden bg-gradient-to-br from-indigo-500 to-purple-600 flex-shrink-0 flex items-center justify-center shadow-md">
                    @if($item->book?->image)
                        <img src="{{ asset('storage/' . $item->book->image) }}" class="w-full h-full object-cover" alt="">
                    @else
                        <p class="text-white text-[10px] font-bold text-center px-1">{{ Str::limit($item->book?->title ?? '?', 10) }}</p>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $item->book?->title ?? 'Buku tidak tersedia' }}</p>
                    <p class="text-sm text-gray-400">{{ $item->book?->author }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Toko: {{ $item->book?->seller?->name ?? '-' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    <p class="font-bold text-gray-900 dark:text-white mt-0.5">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="px-6 py-4 bg-gray-50 dark:bg-slate-900/30 border-t border-gray-100 dark:border-slate-700 space-y-2">
            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                <span>Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                <span>Ongkos Kirim</span>
                <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 dark:text-white pt-2 border-t border-gray-200 dark:border-slate-600">
                <span>Total</span>
                <span class="text-red-500 text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Shipping Address --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
            <x-lucide-map-pin class="w-5 h-5 text-red-500" /> Alamat Pengiriman
        </h3>
        <p class="font-semibold text-gray-900 dark:text-white">{{ $order->shipping_name }}</p>
        <p class="text-sm text-gray-500 mt-1">{{ $order->shipping_phone }}</p>
        <p class="text-sm text-gray-500 mt-1">{{ $order->shipping_address }}</p>
        <p class="text-sm text-gray-500">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3 flex-wrap">
        @if($order->status === 'shipped')
        <form action="{{ route('buyer.orders.confirm', $order->id) }}" method="POST"
              onsubmit="return confirm('Konfirmasi pesanan telah diterima?')">
            @csrf
            <button type="submit"
                class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-colors flex items-center gap-2">
                <x-lucide-check class="w-4 h-4" /> Konfirmasi Diterima
            </button>
        </form>
        @endif

        @if($order->status === 'pending')
        <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST"
              onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf
            <button type="submit"
                class="bg-red-100 hover:bg-red-200 text-red-600 px-6 py-2.5 rounded-xl font-semibold text-sm transition-colors">
                Batalkan Pesanan
            </button>
        </form>
        @endif

        @if($order->status === 'delivered')
        <a href="{{ route('buyer.reviews') }}?order_id={{ $order->id }}"
           class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-colors flex items-center gap-2">
            <x-lucide-star class="w-4 h-4" /> Beri Ulasan
        </a>
        @endif

        <a href="{{ route('buyer.orders') }}"
           class="border border-gray-200 dark:border-slate-600 text-gray-600 dark:text-gray-400 px-6 py-2.5 rounded-xl font-semibold text-sm hover:border-red-300 hover:text-red-500 transition-colors">
            Kembali
        </a>
    </div>
</div>
@endsection
