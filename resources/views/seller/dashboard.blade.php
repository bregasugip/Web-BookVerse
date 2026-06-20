@extends('layouts.dashboard')
@section('title', 'Dashboard Seller')
@section('page-title', 'Dashboard Seller')
@section('page-subtitle', 'Kelola toko dan produk Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link active">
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
<a href="/seller/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stats-card border-green-400 bg-white dark:bg-slate-800">
        <div class="text-2xl mb-3"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">Rp 12.5M</p>
        <p class="text-gray-500 dark:text-slate-400 text-xs mb-2">Pendapatan Bulan Ini</p>
        <span class="text-xs font-semibold text-green-500">+18.4%</span>
    </div>
    <div class="stats-card border-blue-400 bg-white dark:bg-slate-800">
        <div class="text-2xl mb-3"><x-lucide-package class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">47</p>
        <p class="text-gray-500 dark:text-slate-400 text-xs mb-2">Pesanan Baru</p>
        <span class="text-xs font-semibold text-green-500">+12 hari ini</span>
    </div>
    <div class="stats-card border-purple-400 bg-white dark:bg-slate-800">
        <div class="text-2xl mb-3"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">38</p>
        <p class="text-gray-500 dark:text-slate-400 text-xs mb-2">Produk Aktif</p>
        <span class="text-xs font-semibold text-orange-500">3 perlu update</span>
    </div>
    <div class="stats-card border-amber-400 bg-white dark:bg-slate-800">
        <div class="text-2xl mb-3"><x-lucide-star class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">4.8★</p>
        <p class="text-gray-500 dark:text-slate-400 text-xs mb-2">Rating Toko</p>
        <span class="text-xs font-semibold text-green-500">98% positif</span>
    </div>
</div>

{{-- Charts --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-900 dark:text-white">Grafik Penjualan</h3>
            <div class="flex gap-2">
                <button class="px-3 py-1.5 text-xs rounded-lg bg-red-500 text-white font-medium">Minggu Ini</button>
                <button class="px-3 py-1.5 text-xs rounded-lg bg-gray-100 dark:bg-slate-700 text-gray-500 hover:text-red-500">Bulan Ini</button>
            </div>
        </div>
        <canvas id="sellerSalesChart" height="250"></canvas>
    </div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4">Status Pesanan</h3>
        <canvas id="orderStatusChart" height="200"></canvas>
        <div class="mt-4 space-y-2">
            @foreach([['Selesai', 42, 'bg-green-400'], ['Diproses', 28, 'bg-blue-400'], ['Dikirim', 18, 'bg-purple-400'], ['Batal', 8, 'bg-red-400'], ['Pending', 4, 'bg-yellow-400']] as $s)
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full {{ $s[2] }}"></span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $s[0] }}</span>
                </div>
                <span class="font-bold text-gray-900 dark:text-white">{{ $s[1] }}%</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Recent Orders & Quick Actions --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Orders Table --}}
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white">Pesanan Terbaru</h3>
            <a href="/seller/orders" class="text-red-500 text-xs font-medium">Kelola →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 dark:bg-slate-900/30">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500">Pesanan</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500">Buku</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500">Harga</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                    @foreach([
                        ['#BV-001', 'Atomic Habits', 'Rp 89.000', 'pending'],
                        ['#BV-002', 'Deep Work', 'Rp 184.000', 'processing'],
                        ['#BV-003', 'Sapiens', 'Rp 115.000', 'shipped'],
                        ['#BV-004', 'Ikigai', 'Rp 79.000', 'delivered'],
                    ] as $order)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-4 py-3 text-xs font-mono text-blue-600">{{ $order[0] }}</td>
                        <td class="px-4 py-3 text-xs text-gray-700 dark:text-gray-300">{{ $order[1] }}</td>
                        <td class="px-4 py-3 text-xs font-bold text-gray-900 dark:text-white">{{ $order[2] }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold px-2 py-1 rounded-full status-{{ $order[3] }}">{{ ucfirst($order[3]) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <button class="text-xs text-red-500 hover:text-red-600 font-medium">Proses</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="/seller/books/create" class="btn-primary w-full justify-center py-3 text-sm block text-center">
                <x-lucide-plus class="w-5 h-5 inline-block text-current" /> Tambah Buku Baru
            </a>
            <a href="/seller/orders?filter=pending" class="flex items-center gap-3 p-3 bg-orange-50 dark:bg-orange-900/10 border border-orange-200 dark:border-orange-800 rounded-xl hover:bg-orange-100 transition-colors">
                <span class="text-2xl"><x-lucide-clock class="w-5 h-5 inline-block text-current" /></span>
                <div>
                    <p class="text-sm font-semibold text-orange-700 dark:text-orange-400">5 Pesanan Pending</p>
                    <p class="text-xs text-orange-500">Perlu diproses segera</p>
                </div>
            </a>
            <a href="/seller/orders?filter=shipped" class="flex items-center gap-3 p-3 bg-blue-50 dark:bg-blue-900/10 border border-blue-200 dark:border-blue-800 rounded-xl hover:bg-blue-100 transition-colors">
                <span class="text-2xl"><x-lucide-truck class="w-5 h-5 inline-block text-current" /></span>
                <div>
                    <p class="text-sm font-semibold text-blue-700 dark:text-blue-400">8 Sedang Dikirim</p>
                    <p class="text-xs text-blue-500">Pantau pengiriman</p>
                </div>
            </a>
            <a href="/seller/reviews" class="flex items-center gap-3 p-3 bg-green-50 dark:bg-green-900/10 border border-green-200 dark:border-green-800 rounded-xl hover:bg-green-100 transition-colors">
                <span class="text-2xl"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
                <div>
                    <p class="text-sm font-semibold text-green-700 dark:text-green-400">3 Ulasan Baru</p>
                    <p class="text-xs text-green-500">Balas ulasan pembeli</p>
                </div>
            </a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(148,163,184,0.1)' : 'rgba(0,0,0,0.05)';
    const labelColor = isDark ? '#94A3B8' : '#6B7280';

    new Chart(document.getElementById('sellerSalesChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Penjualan',
                data: [12, 19, 15, 25, 22, 30, 18],
                backgroundColor: 'rgba(232,83,58,0.8)',
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: labelColor } },
                y: { grid: { color: gridColor }, ticks: { color: labelColor } }
            }
        }
    });

    new Chart(document.getElementById('orderStatusChart').getContext('2d'), {
        type: 'pie',
        data: {
            labels: ['Selesai', 'Diproses', 'Dikirim', 'Batal', 'Pending'],
            datasets: [{ data: [42, 28, 18, 8, 4], backgroundColor: ['#10B981','#3B82F6','#8B5CF6','#EF4444','#F59E0B'], borderWidth: 0 }]
        },
        options: { plugins: { legend: { display: false } } }
    });
});
</script>
@endpush
