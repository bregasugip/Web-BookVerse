@extends('layouts.dashboard')
@section('title', 'Semua Pesanan - Admin BookVerse')
@section('page-title', 'Semua Pesanan')
@section('page-subtitle', 'Manajemen seluruh pesanan di platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link active"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')

{{-- Stats Row --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
    @php
    $statItems = [
        ['total','Total', $orderStats['total'] ?? 0,'text-gray-500','border-gray-300'],
        ['pending','Menunggu', $orderStats['pending'] ?? 0,'text-yellow-500','border-yellow-300'],
        ['processing','Diproses', $orderStats['processing'] ?? 0,'text-orange-500','border-orange-300'],
        ['shipped','Dikirim', $orderStats['shipped'] ?? 0,'text-purple-500','border-purple-300'],
        ['delivered','Selesai', $orderStats['delivered'] ?? 0,'text-green-500','border-green-300'],
        ['cancelled','Batal', $orderStats['cancelled'] ?? 0,'text-red-500','border-red-300'],
    ];
    @endphp
    @foreach($statItems as [$key, $label, $count, $textColor, $borderColor])
    <a href="{{ route('admin.orders') }}?status={{ $key }}"
       class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 {{ $borderColor }} shadow-sm hover:shadow-md transition-all {{ request('status') === $key ? 'ring-2 ring-offset-1 ring-red-400' : '' }}">
        <p class="text-xl font-black text-gray-900 dark:text-white">{{ $count }}</p>
        <p class="text-xs {{ $textColor }} font-medium mt-0.5">{{ $label }}</p>
    </a>
    @endforeach
</div>

{{-- Search Bar --}}
<form method="GET" action="{{ route('admin.orders') }}" class="flex flex-wrap gap-3 mb-6">
    <div class="relative flex-1 min-w-64">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID pesanan, nama pembeli..." class="form-input pl-9 text-sm w-full">
        <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
    </div>
    <input type="hidden" name="status" value="{{ request('status') }}">
    <button type="submit" class="btn-primary text-sm px-4 py-2">Cari</button>
    @if(request()->hasAny(['search','status']))
    <a href="{{ route('admin.orders') }}" class="text-sm text-gray-500 hover:text-red-500 transition-colors self-center">Reset</a>
    @endif
</form>

{{-- Orders Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">ID Pesanan</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Pembeli</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Buku</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Total</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Tanggal</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($orders as $order)
                @php
                    $statusConfig = [
                        'pending'    => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400',
                        'paid'       => 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400',
                        'processing' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400',
                        'shipped'    => 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400',
                        'delivered'  => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400',
                        'cancelled'  => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400',
                    ];
                    $statusLabels = ['pending'=>'Menunggu','paid'=>'Dibayar','processing'=>'Diproses','shipped'=>'Dikirim','delivered'=>'Selesai','cancelled'=>'Batal'];
                @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-5 py-4 font-mono text-xs font-bold text-blue-600 dark:text-blue-400">{{ $order->order_number }}</td>
                    <td class="px-5 py-4">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $order->user?->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">{{ $order->user?->email }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-sm text-gray-600 dark:text-slate-400 line-clamp-1">
                            {{ $order->items->map(fn($i) => $i->book?->title)->filter()->implode(', ') ?: '-' }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $order->items->count() }} item</p>
                    </td>
                    <td class="px-5 py-4 text-sm font-bold text-red-500">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-xs text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusConfig[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity" x-data="{ open: false }">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Detail">
                                <x-lucide-eye class="w-3.5 h-3.5" />
                            </a>
                            {{-- Quick Status Update --}}
                            <div class="relative">
                                <button @click="open = !open" @click.outside="open = false"
                                    class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors" title="Update Status">
                                    <x-lucide-edit class="w-3.5 h-3.5" />
                                </button>
                                <div x-show="open" x-transition class="absolute right-0 mt-1 w-44 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-200 dark:border-slate-700 z-50 py-1">
                                    @foreach(['pending'=>'Menunggu','paid'=>'Dibayar','processing'=>'Diproses','shipped'=>'Dikirim','delivered'=>'Selesai','cancelled'=>'Batal'] as $s => $l)
                                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $s }}">
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2 text-xs hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors
                                                   {{ $order->status === $s ? 'text-red-500 font-bold' : 'text-gray-700 dark:text-gray-300' }}">
                                            {{ $order->status === $s ? '✓ ' : '' }}{{ $l }}
                                        </button>
                                    </form>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-gray-500">
                        <x-lucide-shopping-cart class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        <p>Tidak ada pesanan ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection
