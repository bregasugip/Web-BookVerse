@extends('layouts.dashboard')
@section('title', 'Ulasan Saya - BookVerse')
@section('page-title', 'Ulasan Saya')
@section('page-subtitle', 'Daftar ulasan yang pernah Anda berikan untuk buku yang dibeli.')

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
<a href="/buyer/reviews" class="sidebar-link active">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan Saya</span>
</a>
<a href="/buyer/addresses" class="sidebar-link ">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat Pengiriman</span>
</a>
@endsection

@section('content')
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="divide-y divide-gray-100 dark:divide-slate-700">
        @forelse($dummyReviews as $review)
            <div class="p-6 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 dark:text-white">{{ $review['book'] }}</h4>
                        <div class="flex items-center gap-1 mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                <x-lucide-star class="w-4 h-4 {{ $i <= $review['rating'] ? 'text-yellow-400 fill-yellow-400' : 'text-gray-300 dark:text-slate-600' }}" />
                            @endfor
                            <span class="text-xs text-gray-500 dark:text-slate-400 ml-2">{{ $review['date'] }}</span>
                        </div>
                    </div>
                    <button class="text-sm text-blue-500 hover:text-blue-600 font-medium">Edit Ulasan</button>
                </div>
                <p class="mt-3 text-gray-700 dark:text-slate-300 text-sm">
                    "{{ $review['comment'] }}"
                </p>
            </div>
        @empty
            <div class="p-12 text-center text-slate-500">
                <x-lucide-star class="w-12 h-12 mx-auto mb-3 opacity-20" />
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Belum Ada Ulasan</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Anda belum memberikan ulasan untuk pesanan apapun.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
