@extends('layouts.dashboard')
@section('title', 'Notifikasi - BookVerse')
@section('page-title', 'Pusat Notifikasi')
@section('page-subtitle', 'Semua pemberitahuan dan pembaruan akun Anda.')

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
<a href="/buyer/addresses" class="sidebar-link ">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat Pengiriman</span>
</a>
@endsection

@section('content')
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center">
        <h2 class="font-bold text-gray-900 dark:text-white">Semua Notifikasi</h2>
        <a href="/buyer/notifications/mark-all-read" class="text-xs font-semibold text-blue-500 hover:text-blue-600 flex items-center gap-1.5">
            <x-lucide-check-check class="w-4 h-4" />
            Tandai semua dibaca
        </a>
    </div>
    
    <div class="divide-y divide-gray-100 dark:divide-slate-700">
        @forelse($dummyNotifications as $notif)
            <div class="p-6 flex gap-4 {{ !$notif['read'] ? 'bg-blue-50/50 dark:bg-blue-900/10 border-l-4 border-blue-500' : 'border-l-4 border-transparent' }} hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                <div class="w-10 h-10 rounded-full bg-{{ $notif['color'] }}-50 dark:bg-{{ $notif['color'] }}-900/30 text-{{ $notif['color'] }}-500 flex items-center justify-center flex-shrink-0">
                    <x-dynamic-component :component="'lucide-' . $notif['icon']" class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <h4 class="font-bold text-sm text-gray-900 dark:text-white {{ !$notif['read'] ? '' : 'opacity-80' }}">
                            {{ $notif['title'] }}
                        </h4>
                        <span class="text-xs text-slate-400 whitespace-nowrap ml-4">{{ $notif['time'] }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">{{ $notif['message'] }}</p>
                </div>
                @if(!$notif['read'])
                    <div class="w-2 h-2 rounded-full bg-blue-500 mt-2"></div>
                @endif
            </div>
        @empty
            <div class="p-12 text-center text-slate-500">
                <x-lucide-bell-off class="w-12 h-12 mx-auto mb-3 opacity-20" />
                <p>Belum ada notifikasi.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
