@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang kembali, Super Admin')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link active">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/admin/users" class="sidebar-link ">
    <span class="text-lg"><x-lucide-users class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola User</span>
</a>
<a href="/admin/books" class="sidebar-link ">
    <span class="text-lg"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Buku</span>
</a>
<a href="/admin/categories" class="sidebar-link ">
    <span class="text-lg"><x-lucide-tags class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Kategori</span>
</a>
<a href="/admin/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Semua Pesanan</span>
</a>
<a href="/admin/finance" class="sidebar-link ">
    <span class="text-lg"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Laporan Keuangan</span>
</a>
<a href="/admin/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
<a href="/admin/settings" class="sidebar-link ">
    <span class="text-lg"><x-lucide-settings class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pengaturan</span>
</a>
@endsection

@section('content')

{{-- ===== STATS CARDS ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stats-card border-red-400 dark:border-red-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-red-50 dark:bg-red-900/20 w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">+12.5% ↑</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">Rp 145.2M</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total Revenue</p>
    </div>
    <div class="stats-card border-blue-400 dark:border-blue-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-blue-50 dark:bg-blue-900/20 w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">+8.2% ↑</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">8,432</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total Pesanan</p>
    </div>
    <div class="stats-card border-green-400 dark:border-green-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-green-50 dark:bg-green-900/20 w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"><x-lucide-users class="w-5 h-5 inline-block text-current" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">+24.3% ↑</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">52,847</p>
        <p class="text-gray-500 dark:text-slate-400 text-sm">Total User</p>
    </div>
    <div class="stats-card border-purple-400 dark:border-purple-500">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-purple-50 dark:bg-purple-900/20 w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">+3.1% ↑</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white mb-1">1,284</p>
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
        <div class="space-y-2 mt-4">
            @foreach([['Novel', '35%', 'bg-red-400'], ['Self Help', '25%', 'bg-blue-400'], ['Bisnis', '20%', 'bg-green-400'], ['Lainnya', '20%', 'bg-purple-400']] as $cat)
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full {{ $cat[2] }} inline-block"></span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $cat[0] }}</span>
                </div>
                <span class="font-bold text-gray-900 dark:text-white">{{ $cat[1] }}</span>
            </div>
            @endforeach
        </div>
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
                    @foreach([
                        ['#BV-2024-001', 'Rizky P.', 'Rp 181.000', 'delivered'],
                        ['#BV-2024-002', 'Sarah A.', 'Rp 95.000', 'shipped'],
                        ['#BV-2024-003', 'Budi S.', 'Rp 302.000', 'processing'],
                        ['#BV-2024-004', 'Dewi R.', 'Rp 65.000', 'pending'],
                        ['#BV-2024-005', 'Ahmad F.', 'Rp 218.000', 'cancelled'],
                    ] as $order)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-4 py-3 text-xs font-mono text-blue-600 dark:text-blue-400">{{ $order[0] }}</td>
                        <td class="px-4 py-3 text-xs text-gray-700 dark:text-gray-300">{{ $order[1] }}</td>
                        <td class="px-4 py-3 text-xs font-semibold text-gray-900 dark:text-white">{{ $order[2] }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold px-2 py-1 rounded-full status-{{ $order[3] }}">
                                {{ ucfirst($order[3]) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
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
            @foreach([
                ['Atomic Habits', 'James Clear', '2.5K terjual', 85, 'from-red-400 to-orange-500'],
                ['Sapiens', 'Yuval Noah Harari', '1.8K terjual', 72, 'from-purple-500 to-violet-600'],
                ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', '1.6K terjual', 64, 'from-green-500 to-teal-600'],
                ['Deep Work', 'Cal Newport', '1.2K terjual', 48, 'from-emerald-600 to-green-800'],
                ['Filosofi Teras', 'Henry Manampiring', '1.0K terjual', 40, 'from-amber-500 to-orange-500'],
            ] as $i => $book)
            <div class="flex items-center gap-3">
                <span class="w-6 text-center font-black text-gray-300 dark:text-slate-600 text-sm">{{ $i + 1 }}</span>
                <div class="w-9 h-11 bg-gradient-to-br {{ $book[4] }} rounded-lg flex-shrink-0"></div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-gray-900 dark:text-white truncate">{{ $book[0] }}</p>
                    <p class="text-xs text-gray-400">{{ $book[1] }}</p>
                    <div class="mt-1 progress-bar h-1.5">
                        <div class="progress-fill h-1.5" style="width: {{ $book[3] }}%"></div>
                    </div>
                </div>
                <span class="text-xs font-bold text-gray-700 dark:text-gray-300 shrink-0">{{ $book[2] }}</span>
            </div>
            @endforeach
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

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Revenue (Juta Rp)',
                data: [8.5, 10.2, 9.8, 11.5, 13.2, 12.8, 15.4, 14.1, 16.8, 18.2, 17.5, 22.1],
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

    // Category Donut
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: ['Novel', 'Self Help', 'Bisnis', 'Edukasi', 'Lainnya'],
            datasets: [{
                data: [35, 25, 20, 12, 8],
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
});
</script>
@endpush
