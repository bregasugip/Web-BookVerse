@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang kembali, Super Admin')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link active"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/notifications" class="sidebar-link"><span><x-lucide-bell class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Notifikasi</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')

{{-- ===== STATS CARDS ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stats-card border-red-400 dark:border-red-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-red-50 dark:bg-red-900/20 w-12 h-12 rounded-2xl flex items-center justify-center"><x-lucide-circle-dollar-sign class="w-5 h-5 text-red-500" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">Revenue</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">Rp {{ number_format($totalRevenue / 1000000, 1) }}M</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total Revenue</p>
    </div>
    <div class="stats-card border-blue-400 dark:border-blue-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-blue-50 dark:bg-blue-900/20 w-12 h-12 rounded-2xl flex items-center justify-center"><x-lucide-shopping-cart class="w-5 h-5 text-blue-500" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">Pesanan</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">{{ number_format($totalOrders) }}</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total Pesanan</p>
    </div>
    <div class="stats-card border-green-400 dark:border-green-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-green-50 dark:bg-green-900/20 w-12 h-12 rounded-2xl flex items-center justify-center"><x-lucide-users class="w-5 h-5 text-green-500" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">Pengguna</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">{{ number_format($totalUsers + $totalSellers) }}</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total User</p>
    </div>
    <div class="stats-card border-purple-400 dark:border-purple-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-purple-50 dark:bg-purple-900/20 w-12 h-12 rounded-2xl flex items-center justify-center"><x-lucide-book-open class="w-5 h-5 text-purple-500" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400">Buku</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">{{ number_format($totalBooks) }}</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total Buku</p>
    </div>
</div>

{{-- ===== CHARTS ROW ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Revenue Chart --}}
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold text-gray-900 dark:text-white">Grafik Revenue</h3>
                <p class="text-gray-400 text-xs mt-0.5">Revenue bulanan tahun 2024</p>
            </div>
            <select class="form-input text-xs py-1.5 w-28">
                <option>2024</option><option>2023</option>
            </select>
        </div>
        <canvas id="revenueChart" height="280"></canvas>
    </div>

    {{-- Category Donut --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm">
        <h3 class="font-bold text-gray-900 dark:text-white mb-1">Penjualan per Kategori</h3>
        <p class="text-gray-400 text-xs mb-4">Distribusi penjualan bulan ini</p>
        <canvas id="categoryChart" height="200"></canvas>
        @if(count($categoryLabels) > 0)
        <div class="space-y-2 mt-4">
            @php
                $colors = ['bg-red-400', 'bg-blue-400', 'bg-green-400', 'bg-purple-400', 'bg-amber-400'];
            @endphp
            @foreach($categoryLabels as $index => $categoryName)
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full {{ $colors[$index] ?? 'bg-gray-400' }} inline-block"></span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $categoryName }}</span>
                </div>
                <span class="font-bold text-gray-900 dark:text-white">{{ $categoryPercentages[$categoryName] ?? '0%' }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-gray-400 text-xs mt-4">Belum ada data penjualan</p>
        @endif
    </div>
</div>

{{-- ===== TABLES ROW ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Orders --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white">Pesanan Terbaru</h3>
            <a href="/admin/orders" class="text-red-500 text-xs font-medium hover:text-red-600">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 dark:bg-slate-900/30">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400">Order ID</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400">Pembeli</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400">Total</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                    @forelse($recentOrders as $order)
                    @php
                        $sc = ['pending'=>'bg-yellow-100 text-yellow-700','paid'=>'bg-blue-100 text-blue-700','processing'=>'bg-orange-100 text-orange-700','shipped'=>'bg-purple-100 text-purple-700','delivered'=>'bg-green-100 text-green-700','cancelled'=>'bg-red-100 text-red-700'];
                        $sl = ['pending'=>'Menunggu','paid'=>'Dibayar','processing'=>'Diproses','shipped'=>'Dikirim','delivered'=>'Selesai','cancelled'=>'Batal'];
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-4 py-3 text-xs font-mono text-blue-600 dark:text-blue-400">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-xs text-gray-700 dark:text-gray-300">{{ $order->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-xs font-semibold text-gray-900 dark:text-white">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $sc[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $sl[$order->status] ?? ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-400">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Books --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-gray-900 dark:text-white">Buku Terlaris</h3>
            <a href="/admin/books" class="text-red-500 text-xs font-medium hover:text-red-600">Lihat Semua →</a>
        </div>
        <div class="p-4 space-y-3">
            @php
                $gradients = [
                    'from-red-400 to-orange-500',
                    'from-purple-500 to-violet-600',
                    'from-green-500 to-teal-600',
                    'from-emerald-600 to-green-800',
                    'from-amber-500 to-orange-500'
                ];
                $maxSold = $topBooks->first()->total_sold ?? 1;
            @endphp
            @forelse($topBooks as $i => $book)
            <div class="flex items-center gap-3">
                <span class="w-6 text-center font-black text-gray-300 dark:text-slate-600 text-sm">{{ $i + 1 }}</span>
                <div class="w-9 h-11 bg-gradient-to-br {{ $gradients[$i] ?? 'from-gray-400 to-gray-600' }} rounded-lg flex-shrink-0"></div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-gray-900 dark:text-white truncate">{{ $book->title }}</p>
                    <p class="text-xs text-gray-400">{{ $book->author }}</p>
                    <div class="mt-1 progress-bar h-1.5">
                        <div class="progress-fill h-1.5" style="width: {{ round(($book->total_sold / $maxSold) * 100) }}%"></div>
                    </div>
                </div>
                <span class="text-xs font-bold text-gray-700 dark:text-gray-300 shrink-0">{{ number_format($book->total_sold) }} terjual</span>
            </div>
            @empty
            <p class="text-center text-gray-400 text-sm py-4">Belum ada data penjualan buku</p>
            @endforelse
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

    // Revenue Chart - menggunakan data dari database
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const monthlyRevenueData = @json($monthlyRevenue);
    
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Revenue (Juta Rp)',
                data: monthlyRevenueData,
                borderColor: '#E8533A',
                backgroundColor: 'rgba(232,83,58,0.08)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#E8533A',
                pointRadius: 4,
                pointHoverRadius: 6,
            }, {
                label: 'Target',
                data: [10, 11, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20],
                borderColor: '#94A3B8',
                borderWidth: 1.5,
                borderDash: [5, 5],
                fill: false,
                tension: 0.4,
                pointRadius: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: labelColor, font: { size: 12 } } } },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: labelColor } },
                y: { grid: { color: gridColor }, ticks: { color: labelColor, callback: v => 'Rp ' + v + 'M' } }
            }
        }
    });

    // Category Donut - menggunakan data dari database
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryLabels = @json($categoryLabels);
    const categoryData = @json($categoryData);
    
    if (categoryLabels.length > 0) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryData,
                    backgroundColor: ['#E8533A', '#3B82F6', '#10B981', '#8B5CF6', '#F5A623'],
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
@endpush
