@extends('layouts.dashboard')
@section('title', 'Alamat Pengiriman - BookVerse')
@section('page-title', 'Alamat Pengiriman')
@section('page-subtitle', 'Kelola alamat pengiriman untuk pesanan Anda.')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-home class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link ">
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
<a href="/buyer/addresses" class="sidebar-link active">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat Pengiriman</span>
</a>
@endsection

@section('content')
<div class="flex justify-end mb-4">
    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 transition-colors">
        <x-lucide-plus class="w-4 h-4" />
        Tambah Alamat Baru
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($dummyAddresses as $address)
        <div class="bg-white dark:bg-slate-800 rounded-2xl border {{ $address['is_primary'] ? 'border-blue-500 dark:border-blue-500 shadow-blue-100 dark:shadow-none' : 'border-gray-200 dark:border-slate-700' }} shadow-sm p-6 relative">
            @if($address['is_primary'])
                <span class="absolute top-4 right-4 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-bold px-2 py-1 rounded-md">Utama</span>
            @endif
            
            <div class="flex items-center gap-2 mb-3">
                <span class="font-bold text-gray-900 dark:text-white">{{ $address['label'] }}</span>
            </div>
            
            <h4 class="font-bold text-gray-900 dark:text-white">{{ $address['name'] }}</h4>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">{{ $address['phone'] }}</p>
            <p class="text-sm text-gray-700 dark:text-slate-300 mt-3 leading-relaxed">
                {{ $address['address'] }}
            </p>
            
            <div class="mt-6 flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                <button class="text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Edit</button>
                @if(!$address['is_primary'])
                    <span class="text-gray-300 dark:text-slate-600">|</span>
                    <button class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white">Jadikan Utama</button>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 p-12 text-center">
            <x-lucide-map class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-slate-600 opacity-50" />
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Belum Ada Alamat</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Anda belum menambahkan alamat pengiriman apapun.</p>
        </div>
    @endforelse
</div>
@endsection
