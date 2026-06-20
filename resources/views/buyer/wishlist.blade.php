@extends('layouts.dashboard')
@section('title', 'Wishlist Saya - BookVerse')
@section('page-title', 'Wishlist Saya')
@section('page-subtitle', 'Buku-buku yang Anda simpan untuk dibeli nanti.')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-home class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-bag class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Saya</span>
</a>
<a href="/buyer/wishlist" class="sidebar-link active">
    <span class="text-lg"><x-lucide-heart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Wishlist</span>
</a>
<a href="/buyer/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan Saya</span>
</a>
<a href="/buyer/addresses" class="sidebar-link ">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat Pengiriman</span>
</a>
@endsection

@section('content')
<div class="bg-gray-50 dark:bg-slate-800/50 p-6 lg:p-8 rounded-2xl">
    @if(empty($dummyWishlist) || $dummyWishlist->isEmpty())
        <div class="text-center py-12">
            <x-lucide-heart class="w-12 h-12 text-gray-300 dark:text-slate-600 mx-auto mb-4" />
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Wishlist Kosong</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Anda belum menambahkan buku apapun ke wishlist.</p>
            <a href="/katalog" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                Jelajahi Katalog
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($dummyWishlist as $item)
                <div class="bg-white dark:bg-slate-700 rounded-xl border border-gray-100 dark:border-slate-600 overflow-hidden shadow-sm flex flex-col transition-transform hover:-translate-y-1">
                    <div class="aspect-[3/4] bg-gray-100 dark:bg-slate-600 flex items-center justify-center relative group">
                        <x-lucide-image class="w-10 h-10 text-gray-300 dark:text-slate-500" />
                        <button class="absolute top-2 right-2 p-2 bg-white/80 dark:bg-slate-800/80 rounded-full text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors">
                            <x-lucide-heart class="w-5 h-5 fill-current" />
                        </button>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-semibold text-gray-900 dark:text-white line-clamp-1">{{ $item['title'] }}</h3>
                        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1 mb-3">{{ $item['author'] }}</p>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            <button class="p-2 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-colors">
                                <x-lucide-shopping-cart class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
