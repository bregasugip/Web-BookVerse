@extends('layouts.dashboard')
@section('title', 'Laporan Keuangan - Admin BookVerse')
@section('page-title', 'Laporan Keuangan')
@section('page-subtitle', 'Informasi pendapatan, transaksi, dan riwayat keuangan platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link active"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')

{{-- Stats Row --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 border-green-300 shadow-sm flex items-center gap-3">
        <span class="text-2xl text-green-500">
            <x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-base md:text-lg font-black text-gray-900 dark:text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400">Total Pendapatan</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 border-blue-300 shadow-sm flex items-center gap-3">
        <span class="text-2xl text-blue-500">
            <x-lucide-trending-up class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-base md:text-lg font-black text-gray-900 dark:text-white">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400">Pendapatan Bulan Ini</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 border-purple-300 shadow-sm flex items-center gap-3">
        <span class="text-2xl text-purple-500">
            <x-lucide-percent class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-base md:text-lg font-black text-gray-900 dark:text-white">Rp {{ number_format($serviceFee, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400">Biaya Layanan (1%)</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 border-orange-300 shadow-sm flex items-center gap-3">
        <span class="text-2xl text-orange-500">
            <x-lucide-wallet class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-base md:text-lg font-black text-gray-900 dark:text-white">Rp {{ number_format($availableFunds, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400">Dana Siap Tarik</p>
        </div>
    </div>
</div>

{{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <select name="type" class="form-input text-sm w-36" onchange="this.form.submit()">
            <option value="">Semua Jenis</option>
            <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Penjualan</option>
            <option value="refund" {{ request('type') === 'refund' ? 'selected' : '' }}>Pengembalian Dana</option>
        </select>
        <select name="payment_status" class="form-input text-sm w-36" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="verified" {{ request('payment_status') === 'verified' ? 'selected' : '' }}>Berhasil</option>
            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Diproses</option>
            <option value="rejected" {{ request('payment_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </form>
    <button class="btn-primary text-sm py-2 px-4">
        <x-lucide-download class="w-4 h-4 inline-block text-current mr-1" /> Ekspor File Excel
    </button>
</div>

{{-- Finance Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="w-8 px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">ID Transaksi</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Detail</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Jenis</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Jumlah</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($transactions as $order)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                    <td class="px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></td>
                    <td class="px-4 py-3 font-mono text-sm font-bold text-gray-700 dark:text-slate-300">{{ $order->order_number }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white font-medium">
                        @if($order->items->count() > 0)
                            {{ $order->items->first()->book->title ?? 'Buku' }}
                            @if($order->items->count() > 1)
                                <span class="text-gray-500">(+{{ $order->items->count() - 1 }} item lainnya)</span>
                            @endif
                        @else
                            Order #{{ $order->order_number }}
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <span class="font-semibold px-2 py-0.5 rounded-lg
                            @if($order->status === 'delivered') bg-green-50 dark:bg-green-950/30 text-green-600 dark:text-green-400
                            @elseif($order->status === 'cancelled') bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400
                            @else bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400
                            @endif">
                            @if($order->status === 'delivered') Penjualan
                            @elseif($order->status === 'cancelled') Refund
                            @else {{ ucfirst($order->status) }}
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm font-bold @if($order->status === 'delivered') text-green-600 dark:text-green-400 @else text-red-500 @endif">
                        {{ $order->status === 'delivered' ? '+' : '-' }} Rp {{ number_format($order->total, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        @if($order->payment)
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            @if($order->payment->status === 'verified') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @elseif($order->payment->status === 'pending') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400
                            @else bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400
                            @endif">
                            @if($order->payment->status === 'verified') Berhasil
                            @elseif($order->payment->status === 'pending') Diproses
                            @elseif($order->payment->status === 'rejected') Ditolak
                            @else {{ ucfirst($order->payment->status) }}
                            @endif
                        </span>
                        @else
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 dark:bg-gray-900/30 text-gray-700 dark:text-gray-400">
                            Belum Bayar
                        </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                        <x-lucide-inbox class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        <p>Belum ada transaksi keuangan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        <span class="text-xs text-gray-500 dark:text-slate-400">
            Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi
        </span>
        <div class="flex gap-1">
            {{ $transactions->links('pagination::simple-tailwind') }}
        </div>
    </div>
</div>

@endsection
