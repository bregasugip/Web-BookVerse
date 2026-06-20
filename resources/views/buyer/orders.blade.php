@extends('layouts.dashboard')
@section('title', 'Riwayat Pesanan - BookVerse')
@section('page-title', 'Riwayat Pesanan')
@section('page-subtitle', 'Semua transaksi pembelian kamu')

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

{{-- Filter Tabs --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm mb-6" x-data="{ tab: '{{ request('status', 'all') }}' }">
    <div class="flex gap-1 p-2 overflow-x-auto">
        @php
            $tabs = [
                ['all',        'Semua',    null],
                ['pending',    'Menunggu', 'lucide-clock'],
                ['processing', 'Diproses', 'lucide-package'],
                ['shipped',    'Dikirim',  'lucide-truck'],
                ['delivered',  'Selesai',  'lucide-check'],
                ['cancelled',  'Batal',    'lucide-x'],
            ];
        @endphp
        @foreach($tabs as [$key, $label, $icon])
        <a href="{{ route('buyer.orders') }}?status={{ $key }}"
           class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all
                  {{ request('status', 'all') === $key
                        ? 'bg-red-500 text-white shadow-sm'
                        : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700' }}">
            @if($icon)<x-dynamic-component :component="$icon" class="w-4 h-4 inline-block mr-1" />@endif
            {{ $label }}
            @if($key !== 'all' && isset($orderCounts[$key]))
                ({{ $orderCounts[$key] }})
            @elseif($key === 'all')
                ({{ $orders->total() }})
            @endif
        </a>
        @endforeach
    </div>
</div>

{{-- Orders List --}}
@if($orders->isEmpty())
<div class="bg-white dark:bg-slate-800 rounded-2xl p-12 text-center border border-gray-100 dark:border-slate-700">
    <x-lucide-shopping-bag class="w-16 h-16 mx-auto text-gray-300 mb-4" />
    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Belum ada pesanan</h3>
    <p class="text-gray-500 mb-6">Mulai belanja sekarang dan pesananmu akan muncul di sini.</p>
    <a href="/katalog" class="btn-primary px-8 py-3">Belanja Sekarang</a>
</div>
@else
<div class="space-y-4">
    @foreach($orders as $order)
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">

        {{-- Order Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 bg-gray-50 dark:bg-slate-900/40 border-b border-gray-100 dark:border-slate-700">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="font-mono text-sm font-bold text-blue-600 dark:text-blue-400">{{ $order->order_number }}</span>
                <span class="text-gray-300 dark:text-slate-600">|</span>
                <span class="text-sm text-gray-500 dark:text-slate-400">{{ $order->created_at->format('d M Y') }}</span>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $statusConfig = [
                        'pending'    => ['bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400', 'Menunggu Bayar'],
                        'paid'       => ['bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400', 'Pembayaran Diterima'],
                        'processing' => ['bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400', 'Diproses'],
                        'shipped'    => ['bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400', 'Dikirim'],
                        'delivered'  => ['bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400', 'Selesai'],
                        'cancelled'  => ['bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400', 'Dibatalkan'],
                    ];
                    [$statusClass, $statusLabel] = $statusConfig[$order->status] ?? ['bg-gray-100 text-gray-600', ucfirst($order->status)];
                @endphp
                <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
                <span class="font-black text-red-500">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="p-5 space-y-3">
            @foreach($order->items->take(3) as $item)
            <div class="flex items-center gap-4">
                <div class="w-12 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex-shrink-0 shadow-md flex items-center justify-center overflow-hidden">
                    @if($item->book?->image)
                        <img src="{{ asset('storage/' . $item->book->image) }}" class="w-full h-full object-cover" alt="">
                    @else
                        <p class="text-white font-bold text-center text-[10px] px-1">{{ Str::limit($item->book?->title ?? '?', 8) }}</p>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white text-sm truncate">{{ $item->book?->title ?? 'Buku tidak ditemukan' }}</p>
                    <p class="text-gray-400 text-xs">{{ $item->book?->author }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $item->quantity }}x • Rp {{ number_format($item->price, 0, ',', '.') }}/item</p>
                </div>
                <span class="font-bold text-gray-900 dark:text-white text-sm whitespace-nowrap">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </span>
            </div>
            @endforeach

            @if($order->items->count() > 3)
            <p class="text-xs text-gray-400 pl-16">+ {{ $order->items->count() - 3 }} item lainnya</p>
            @endif
        </div>

        {{-- Shipping Info --}}
        <div class="px-5 py-3 bg-blue-50 dark:bg-blue-900/10 border-t border-gray-50 dark:border-slate-700/50 flex items-center gap-2">
            <x-lucide-package class="w-4 h-4 text-blue-500 flex-shrink-0" />
            <div class="flex-1 text-xs text-blue-700 dark:text-blue-400">
                <span class="font-semibold">Pengiriman ke: {{ $order->shipping_name }}</span>
                <span class="mx-2">•</span>
                <span>{{ $order->shipping_city }}</span>
                @if($order->shipped_at)
                    <span class="mx-2">•</span>
                    <span>Dikirim {{ $order->shipped_at->format('d M Y') }}</span>
                @endif
                @if($order->delivered_at)
                    <span class="mx-2">•</span>
                    <span>Diterima {{ $order->delivered_at->format('d M Y') }}</span>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-5 py-3.5 border-t border-gray-100 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2">
            <div class="text-xs text-gray-400">
                @if(in_array($order->status, ['pending', 'paid']))
                    ✅ Pembayaran berhasil. Pesanan sedang menunggu diproses penjual
                @elseif($order->status === 'shipped')
                    <x-lucide-truck class="w-4 h-4 inline-block" /> Paket sedang dalam perjalanan ke alamat kamu
                @elseif($order->status === 'delivered')
                    <x-lucide-check class="w-4 h-4 inline-block text-green-500" /> Pesanan telah diterima
                @endif
            </div>
            <div class="flex gap-2 flex-wrap">

                {{-- Konfirmasi Pesanan Diterima --}}
                @if($order->status === 'shipped')
                <form action="{{ route('buyer.orders.confirm', $order->id) }}" method="POST"
                      onsubmit="return confirm('Konfirmasi pesanan telah diterima?')">
                    @csrf
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white text-xs px-4 py-2 rounded-lg font-semibold transition-colors flex items-center gap-1">
                        <x-lucide-check class="w-3.5 h-3.5" /> Pesanan Diterima
                    </button>
                </form>
                @endif

                {{-- Batalkan Pesanan --}}
                @if(in_array($order->status, ['pending', 'paid']))
                <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST"
                      onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    <button type="submit"
                        class="bg-red-100 hover:bg-red-200 text-red-600 text-xs px-4 py-2 rounded-lg font-semibold transition-colors">
                        Batalkan
                    </button>
                </form>
                @endif

                {{-- Beri Ulasan (setelah delivered) --}}
                @if($order->status === 'delivered')
                <a href="{{ route('buyer.reviews') }}?order_id={{ $order->id }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs px-4 py-2 rounded-lg font-semibold transition-colors flex items-center gap-1">
                    <x-lucide-star class="w-3.5 h-3.5" /> Beri Ulasan
                </a>
                @endif

                {{-- Detail --}}
                <a href="{{ route('buyer.orders.show', $order->id) }}"
                   class="border border-gray-200 dark:border-slate-600 text-gray-600 dark:text-gray-400 text-xs px-4 py-2 rounded-lg font-semibold hover:border-red-300 hover:text-red-500 transition-colors">
                    Detail
                </a>
            </div>
        </div>

    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $orders->withQueryString()->links() }}
</div>
@endif

@endsection
