@extends('layouts.dashboard')
@section('title', 'Notifikasi - Admin BookVerse')
@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Semua notifikasi sistem')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')

{{-- Action Bar --}}
<div class="flex items-center justify-between mb-6">
    <div class="flex gap-3">
        @if($pendingSellers > 0)
        <a href="{{ route('admin.sellers') }}?status=pending" class="bg-yellow-100 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 text-sm font-semibold px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-yellow-200 transition-colors">
            <x-lucide-store class="w-4 h-4" /> {{ $pendingSellers }} Seller Menunggu Verifikasi
        </a>
        @endif
        @if($pendingOrders > 0)
        <a href="{{ route('admin.orders') }}?status=pending" class="bg-blue-100 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 text-sm font-semibold px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-blue-200 transition-colors">
            <x-lucide-shopping-cart class="w-4 h-4" /> {{ $pendingOrders }} Pesanan Menunggu
        </a>
        @endif
    </div>
    <a href="{{ route('admin.notifications.mark-all-read') }}" class="text-sm text-blue-500 hover:text-blue-600 font-semibold transition-colors">
        Tandai semua dibaca
    </a>
</div>

{{-- Notifications List --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="divide-y divide-gray-50 dark:divide-slate-700">
        @forelse($notifications as $notif)
        @php
            $colorMap = [
                'blue'   => ['bg-blue-50 dark:bg-blue-900/20',   'text-blue-500'],
                'green'  => ['bg-green-50 dark:bg-green-900/20', 'text-green-500'],
                'red'    => ['bg-red-50 dark:bg-red-900/20',     'text-red-500'],
                'amber'  => ['bg-amber-50 dark:bg-amber-900/20', 'text-amber-500'],
                'yellow' => ['bg-yellow-50 dark:bg-yellow-900/20','text-yellow-500'],
                'purple' => ['bg-purple-50 dark:bg-purple-900/20','text-purple-500'],
                'slate'  => ['bg-slate-100 dark:bg-slate-700',   'text-slate-500'],
            ];
            [$bgClass, $textClass] = $colorMap[$notif['color']] ?? ['bg-gray-100', 'text-gray-500'];
        @endphp
        <div class="flex items-start gap-4 p-5 {{ !$notif['read'] ? 'bg-blue-50/30 dark:bg-blue-900/5' : 'hover:bg-gray-50 dark:hover:bg-slate-700/30' }} transition-colors">
            <div class="w-10 h-10 rounded-2xl {{ $bgClass }} {{ $textClass }} flex items-center justify-center flex-shrink-0">
                <x-dynamic-component :component="'lucide-' . $notif['icon']" class="w-5 h-5" />
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <p class="font-semibold text-gray-900 dark:text-white text-sm">
                        @if(!$notif['read'])<span class="w-2 h-2 rounded-full bg-red-500 inline-block mr-1.5 mb-0.5"></span>@endif
                        {{ $notif['title'] }}
                    </p>
                    <span class="text-xs text-gray-400 whitespace-nowrap flex-shrink-0">{{ $notif['time'] }}</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">{{ $notif['message'] }}</p>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500 dark:text-gray-400">
            <x-lucide-bell-off class="w-12 h-12 mx-auto mb-2 text-gray-300" />
            <p>Tidak ada notifikasi</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
