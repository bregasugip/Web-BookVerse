@extends('layouts.dashboard')
@section('title', 'Ulasan Buku - Seller BookVerse')
@section('page-title', 'Ulasan Buku')
@section('page-subtitle', 'Lihat masukan dan rating dari pembeli buku Anda')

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
<a href="/seller/reviews" class="sidebar-link active">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan</span>
</a>
<a href="/seller/profile" class="sidebar-link ">
    <span class="text-lg"><x-lucide-store class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil Toko</span>
</a>
<a href="/seller/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    @forelse($reviews as $review)
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-400 to-orange-400 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr($review->user->name ?? 'P', 0, 1)) }}
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $review->user->name ?? 'Pembeli' }}</h4>
                    <p class="text-xs text-gray-400">{{ $review->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-1 bg-amber-50 dark:bg-amber-900/20 text-amber-500 px-3 py-1 rounded-xl">
                <x-lucide-star class="w-4 h-4 fill-current text-amber-500" />
                <span class="text-xs font-black">{{ $review->rating }}.0</span>
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-slate-900/30 p-4 rounded-xl">
            <p class="text-xs text-gray-400 font-semibold mb-1">Membeli: <span class="text-gray-700 dark:text-gray-200">{{ $review->book->title ?? 'Buku' }}</span></p>
            <p class="text-sm text-gray-600 dark:text-slate-300 italic">"{{ $review->review }}"</p>
        </div>
    </div>
    @empty
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-8 text-center text-gray-500 dark:text-slate-400">
        <x-lucide-star class="w-12 h-12 mx-auto mb-2 text-gray-300" />
        Belum ada ulasan dari pembeli untuk buku Anda.
    </div>
    @endforelse

    @if($reviews->hasPages())
    <div class="mt-4">
        {{ $reviews->links() }}
    </div>
    @endif
</div>
@endsection
