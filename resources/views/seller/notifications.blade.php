@extends('layouts.dashboard')
@section('title', 'Notifikasi Toko - Seller BookVerse')
@section('page-title', 'Notifikasi Toko')
@section('page-subtitle', 'Pantau aktivitas terbaru dan notifikasi transaksi toko Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-layout-dashboard class="w-5 h-5 inline-block text-current" /></span>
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

@push('head')
<style>
.notif-hero {
    background: linear-gradient(135deg, #0f172a, #1e1b4b 50%, #1e3a5f);
    border-radius: 18px;
    padding: 28px 32px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    position: relative;
    overflow: hidden;
}
.notif-hero::after {
    content: '';
    position: absolute;
    right: -40px; top: -40px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(99,102,241,0.3), transparent 70%);
    border-radius: 50%;
}
.notif-summary-badge {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 12px;
    padding: 14px 22px;
    text-align: center;
    min-width: 90px;
}
.filter-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: all 0.2s;
}
.filter-tab.active {
    background: #e94560;
    color: #fff;
    border-color: #e94560;
}
.filter-tab:not(.active) {
    background: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
}
.dark .filter-tab:not(.active) {
    background: #1e293b;
    color: #94a3b8;
    border-color: #334155;
}
.filter-tab:not(.active):hover {
    border-color: #e94560;
    color: #e94560;
}
.tab-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 9999px;
    transition: all 0.2s;
}
.filter-tab.active .tab-badge:not(.bg-red-500) {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}
.filter-tab:not(.active) .tab-badge {
    background: #e2e8f0;
    color: #475569;
}
.dark .filter-tab:not(.active) .tab-badge {
    background: #334155;
    color: #cbd5e1;
}
.notif-card {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.2s;
    position: relative;
    cursor: pointer;
}
.dark .notif-card { border-color: #1e293b; }
.notif-card:last-child { border-bottom: none; }
.notif-card:hover { background: #f8fafc; }
.dark .notif-card:hover { background: rgba(51,65,85,0.25); }
.notif-card.unread { background: linear-gradient(90deg, rgba(233,69,96,0.04) 0%, transparent 100%); }
.dark .notif-card.unread { background: linear-gradient(90deg, rgba(233,69,96,0.07) 0%, transparent 100%); }
.notif-card.unread::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: #e94560;
    border-radius: 0 3px 3px 0;
}
.notif-icon {
    width: 44px;
    height: 44px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.icon-green  { background: #dcfce7; color: #16a34a; }
.icon-yellow { background: #fef9c3; color: #a16207; }
.icon-amber  { background: #fef3c7; color: #d97706; }
.icon-blue   { background: #dbeafe; color: #2563eb; }
.icon-purple { background: #f3e8ff; color: #7c3aed; }
.icon-red    { background: #fee2e2; color: #dc2626; }
.icon-slate  { background: #f1f5f9; color: #475569; }
.dark .icon-green  { background: rgba(22,163,74,0.15);  color: #4ade80; }
.dark .icon-yellow { background: rgba(161,98,7,0.15);   color: #fbbf24; }
.dark .icon-amber  { background: rgba(217,119,6,0.15);  color: #fbbf24; }
.dark .icon-blue   { background: rgba(37,99,235,0.15);  color: #60a5fa; }
.dark .icon-purple { background: rgba(124,58,237,0.15); color: #c084fc; }
.dark .icon-red    { background: rgba(220,38,38,0.15);  color: #f87171; }
.dark .icon-slate  { background: rgba(71,85,105,0.2);   color: #94a3b8; }
.unread-dot {
    width: 8px; height: 8px;
    background: #e94560;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 5px;
    animation: pulse-red 2s infinite;
}
@keyframes pulse-red {
    0%,100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>
@endpush

@section('content')

@php
    // Tentukan data yang ditampilkan: DB atau dummy
    $usesDummy = $notifications->isEmpty() && $dummyNotifications;
    $unreadCount = $usesDummy
        ? $dummyNotifications->where('read', false)->count()
        : $notifications->whereNull('read_at')->count();
@endphp

{{-- HERO BANNER --}}
<div class="notif-hero">
    <div class="relative z-10">
        <p class="text-white text-xl font-black mb-1">🔔 Pusat Notifikasi</p>
        <p class="text-slate-300 text-sm">Semua aktivitas penjualan toko Anda tercatat di sini</p>
        @if($unreadCount > 0)
        <span class="inline-flex items-center gap-1.5 mt-3 bg-red-500/20 border border-red-400/40 text-red-300 text-xs font-bold px-3 py-1.5 rounded-full">
            <span class="w-2 h-2 bg-red-400 rounded-full inline-block"></span>
            {{ $unreadCount }} notifikasi belum dibaca
        </span>
        @endif
    </div>
    <div class="relative z-10 flex gap-3">
        @php
            $total = $usesDummy ? $dummyNotifications->count() : $notifications->total();
            $unread = $unreadCount;
            $read = $total - $unread;
        @endphp
        <div class="notif-summary-badge">
            <p class="text-2xl font-black text-white">{{ $total }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Total</p>
        </div>
        <div class="notif-summary-badge">
            <p class="text-2xl font-black text-red-400">{{ $unread }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Belum Dibaca</p>
        </div>
        <div class="notif-summary-badge">
            <p class="text-2xl font-black text-green-400">{{ $read }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Sudah Dibaca</p>
        </div>
    </div>
</div>

{{-- MAIN CARD --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">

    {{-- Header + Filter --}}
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2" x-data="{ tab: 'all' }">
                <button @click="tab='all'" :class="tab==='all' ? 'active' : ''" class="filter-tab">
                    Semua
                    <span class="tab-badge">{{ $total }}</span>
                </button>
                <button @click="tab='unread'" :class="tab==='unread' ? 'active' : ''" class="filter-tab">
                    Belum Dibaca
                    @if($unread > 0)
                    <span class="tab-badge bg-red-500 text-white border-none">{{ $unread }}</span>
                    @endif
                </button>
                <button @click="tab='sale'" :class="tab==='sale' ? 'active' : ''" class="filter-tab">
                    Penjualan
                </button>
                <button @click="tab='system'" :class="tab==='system' ? 'active' : ''" class="filter-tab">
                    Sistem
                </button>
            </div>
            <a href="/seller/notifications/mark-all-read"
               class="text-xs font-semibold text-blue-500 hover:text-blue-600 transition-colors flex items-center gap-1.5">
                <x-lucide-check-check class="w-4 h-4" />
                Tandai semua dibaca
            </a>
        </div>
    </div>

    {{-- Notification List --}}
    <div class="divide-y divide-transparent">
        @if($usesDummy)
            @foreach($dummyNotifications as $notif)
            @php
                $iconClass = 'icon-' . $notif['color'];
                $isUnread  = !$notif['read'];
            @endphp
            <div class="notif-card {{ $isUnread ? 'unread' : '' }}">
                <div class="notif-icon {{ $iconClass }}">
                    @if($notif['icon'] === 'shopping-bag')
                        <x-lucide-shopping-bag class="w-5 h-5" />
                    @elseif($notif['icon'] === 'alert-triangle')
                        <x-lucide-alert-triangle class="w-5 h-5" />
                    @elseif($notif['icon'] === 'star')
                        <x-lucide-star class="w-5 h-5" />
                    @elseif($notif['icon'] === 'truck')
                        <x-lucide-truck class="w-5 h-5" />
                    @elseif($notif['icon'] === 'check-circle')
                        <x-lucide-check-circle class="w-5 h-5" />
                    @elseif($notif['icon'] === 'message-circle')
                        <x-lucide-message-circle class="w-5 h-5" />
                    @elseif($notif['icon'] === 'x-circle')
                        <x-lucide-x-circle class="w-5 h-5" />
                    @else
                        <x-lucide-settings class="w-5 h-5" />
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-900 dark:text-white">
                                {{ $notif['title'] }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1 leading-relaxed">
                                {{ $notif['message'] }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1.5 flex-shrink-0">
                            <span class="text-[11px] text-gray-400 whitespace-nowrap">{{ $notif['time'] }}</span>
                            @if($isUnread)
                            <span class="unread-dot"></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        @else
            @forelse($notifications as $notif)
            @php
                $isUnread = is_null($notif->read_at);
                $type     = $notif->type ?? 'info';
                $iconMap  = [
                    'sale'    => ['shopping-bag', 'green'],
                    'warning' => ['alert-triangle', 'yellow'],
                    'info'    => ['bell', 'blue'],
                    'system'  => ['settings', 'slate'],
                ];
                [$icon, $color] = $iconMap[$type] ?? ['bell', 'blue'];
            @endphp
            <div class="notif-card {{ $isUnread ? 'unread' : '' }}">
                <div class="notif-icon icon-{{ $color }}">
                    <x-lucide-bell class="w-5 h-5" />
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $notif->title }}</p>
                            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1 leading-relaxed">{{ $notif->message }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1.5 flex-shrink-0">
                            <span class="text-[11px] text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                            @if($isUnread)<span class="unread-dot"></span>@endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="py-16 text-center text-gray-400 dark:text-slate-500">
                <x-lucide-bell-off class="w-14 h-14 mx-auto mb-3 opacity-30" />
                <p class="text-base font-semibold">Tidak ada notifikasi</p>
                <p class="text-sm mt-1">Aktivitas toko Anda akan muncul di sini</p>
            </div>
            @endforelse
        @endif
    </div>

    {{-- Pagination --}}
    @if(!$usesDummy && $notifications->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

@endsection
