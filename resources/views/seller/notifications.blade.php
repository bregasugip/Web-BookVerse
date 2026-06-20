@extends('layouts.dashboard')
@section('title', 'Notifikasi Toko - Seller BookVerse')
@section('page-title', 'Notifikasi Toko')
@section('page-subtitle', 'Pantau aktivitas terbaru dan notifikasi transaksi toko Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/seller/books" class="sidebar-link ">
    <span class="text-lg"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Buku</span>
</a>
<a href="/seller/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Masuk</span>
</a>
<a href="/seller/revenue" class="sidebar-link ">
    <span class="text-lg"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pendapatan</span>
</a>
<a href="/seller/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan</span>
</a>
<a href="/seller/profile" class="sidebar-link ">
    <span class="text-lg"><x-lucide-store class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil Toko</span>
</a>
<a href="/seller/notifications" class="sidebar-link active">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center">
        <h3 class="font-bold text-gray-900 dark:text-white text-base">Daftar Notifikasi</h3>
        <button class="text-xs text-blue-500 hover:text-blue-600 font-semibold">Tandai semua dibaca</button>
    </div>

    <div class="divide-y divide-gray-100 dark:divide-slate-700">
        @forelse($notifications as $notif)
        <div class="p-5 flex items-start gap-4 hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors {{ is_null($notif->read_at) ? 'bg-red-50/10' : '' }}">
            <div class="w-9 h-9 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-500 flex items-center justify-center flex-shrink-0">
                @if($notif->type === 'sale')
                    <x-lucide-shopping-bag class="w-5 h-5 text-green-500" />
                @elseif($notif->type === 'system')
                    <x-lucide-settings class="w-5 h-5 text-blue-500" />
                @else
                    <x-lucide-bell class="w-5 h-5 text-gray-500" />
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ $notif->title }}</p>
                    <p class="text-[10px] text-gray-400 font-semibold">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
                <p class="text-xs text-gray-600 dark:text-slate-300 mt-1">{{ $notif->message }}</p>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500 dark:text-slate-400">
            <x-lucide-bell-off class="w-12 h-12 mx-auto mb-2 text-gray-300" />
            Tidak ada notifikasi baru untuk Anda.
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
