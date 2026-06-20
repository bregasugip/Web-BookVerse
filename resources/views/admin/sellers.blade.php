@extends('layouts.dashboard')
@section('title', 'Verifikasi Seller - Admin BookVerse')
@section('page-title', 'Verifikasi Seller')
@section('page-subtitle', 'Kelola pendaftaran dan verifikasi penjual')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link active"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')

{{-- Status Tabs --}}
<div class="flex gap-2 mb-6 flex-wrap">
    @foreach(['pending' => ['Menunggu Verifikasi','bg-yellow-100 text-yellow-700','bg-yellow-500 text-white'], 'approved' => ['Disetujui','bg-green-100 text-green-700','bg-green-500 text-white'], 'rejected' => ['Ditolak','bg-red-100 text-red-700','bg-red-500 text-white']] as $key => [$label, $inactiveClass, $activeClass])
    <a href="{{ route('admin.sellers') }}?status={{ $key }}"
       class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all flex items-center gap-2
              {{ $status === $key ? $activeClass : $inactiveClass }}">
        {{ $label }}
        <span class="px-2 py-0.5 rounded-full text-xs font-bold
            {{ $status === $key ? 'bg-white/30' : 'bg-white/80' }}">
            {{ $counts[$key] }}
        </span>
    </a>
    @endforeach
</div>

{{-- Sellers Grid --}}
@if($sellers->isEmpty())
<div class="bg-white dark:bg-slate-800 rounded-2xl p-14 text-center border border-gray-100 dark:border-slate-700">
    <x-lucide-store class="w-16 h-16 mx-auto text-gray-300 mb-4" />
    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Tidak ada seller {{ $status }}</h3>
    <p class="text-gray-500">
        @if($status === 'pending') Semua pendaftaran seller sudah diproses.
        @elseif($status === 'approved') Belum ada seller yang disetujui.
        @else Belum ada seller yang ditolak.
        @endif
    </p>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @foreach($sellers as $seller)
    @php $profile = $seller->sellerProfile; @endphp
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-md transition-all">
        {{-- Header --}}
        <div class="p-5 pb-4">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center text-white font-black text-lg flex-shrink-0 shadow-sm">
                    {{ strtoupper(substr($seller->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-gray-900 dark:text-white truncate">{{ $profile?->store_name ?? $seller->name }}</h4>
                    <p class="text-sm text-gray-500 truncate">{{ $seller->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ $seller->email }}</p>
                </div>
                {{-- Status Badge --}}
                @php
                    $badgeClass = match($profile?->status) {
                        'approved' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400',
                        'rejected' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400',
                        default    => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400',
                    };
                    $badgeLabel = match($profile?->status) {
                        'approved' => '✓ Disetujui',
                        'rejected' => '✗ Ditolak',
                        default    => '⏳ Menunggu',
                    };
                @endphp
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $badgeClass }} whitespace-nowrap">
                    {{ $badgeLabel }}
                </span>
            </div>

            {{-- Store Details --}}
            <div class="space-y-2 text-sm">
                @if($profile?->phone)
                <div class="flex items-center gap-2 text-gray-500 dark:text-slate-400">
                    <x-lucide-phone class="w-4 h-4 flex-shrink-0 text-gray-400" />
                    <span>{{ $profile->phone }}</span>
                </div>
                @endif
                @if($profile?->address)
                <div class="flex items-start gap-2 text-gray-500 dark:text-slate-400">
                    <x-lucide-map-pin class="w-4 h-4 flex-shrink-0 text-gray-400 mt-0.5" />
                    <span class="line-clamp-2 text-xs">{{ $profile->address }}</span>
                </div>
                @endif
                @if($profile?->description)
                <div class="flex items-start gap-2 text-gray-500 dark:text-slate-400">
                    <x-lucide-info class="w-4 h-4 flex-shrink-0 text-gray-400 mt-0.5" />
                    <span class="line-clamp-2 text-xs">{{ $profile->description }}</span>
                </div>
                @endif
            </div>

            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-50 dark:border-slate-700">
                <span class="text-xs text-gray-400">
                    Daftar: {{ $seller->created_at->format('d M Y') }}
                </span>
                @if($profile?->approved_at)
                <span class="text-xs text-green-500">
                    Disetujui: {{ $profile->approved_at->format('d M Y') }}
                </span>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        @if($profile?->status === 'pending')
        <div class="px-5 pb-5 flex gap-2">
            <form action="{{ route('admin.sellers.approve', $seller->id) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit"
                    class="w-full bg-green-500 hover:bg-green-600 text-white text-sm py-2.5 rounded-xl font-semibold transition-colors flex items-center justify-center gap-1.5"
                    onclick="return confirm('Setujui seller {{ addslashes($profile?->store_name ?? $seller->name) }}?')">
                    <x-lucide-check class="w-4 h-4" /> Setujui
                </button>
            </form>
            <form action="{{ route('admin.sellers.reject', $seller->id) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit"
                    class="w-full bg-red-100 hover:bg-red-200 dark:bg-red-900/20 dark:hover:bg-red-900/30 text-red-600 dark:text-red-400 text-sm py-2.5 rounded-xl font-semibold transition-colors flex items-center justify-center gap-1.5"
                    onclick="return confirm('Tolak seller ini?')">
                    <x-lucide-x class="w-4 h-4" /> Tolak
                </button>
            </form>
        </div>
        @elseif($profile?->status === 'approved')
        <div class="px-5 pb-5">
            <a href="{{ route('admin.sellers') }}?status=approved"
               class="w-full bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-gray-400 text-sm py-2.5 rounded-xl font-semibold flex items-center justify-center gap-1.5 hover:bg-gray-200 transition-colors">
                <x-lucide-eye class="w-4 h-4" /> Lihat Toko
            </a>
        </div>
        @else
        <div class="px-5 pb-5">
            <form action="{{ route('admin.sellers.approve', $seller->id) }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-blue-100 hover:bg-blue-200 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-sm py-2.5 rounded-xl font-semibold transition-colors flex items-center justify-center gap-1.5">
                    <x-lucide-refresh-cw class="w-4 h-4" /> Setujui Ulang
                </button>
            </form>
        </div>
        @endif
    </div>
    @endforeach
</div>

<div class="mt-6">{{ $sellers->withQueryString()->links() }}</div>
@endif

@endsection
