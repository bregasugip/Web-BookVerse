@extends('layouts.dashboard')
@section('title', 'Dashboard Saya - BookVerse')
@section('page-title', 'Dashboard Pembeli')
@section('page-subtitle', 'Selamat datang kembali!')

@section('sidebar-links')
@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link active">
    <span class="text-lg"><x-lucide-home class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-bag class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Saya</span>
</a>
<a href="/buyer/wishlist" class="sidebar-link ">
    <span class="text-lg"><x-lucide-heart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Wishlist</span>
</a>
<a href="/buyer/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan Saya</span>
</a>
<a href="/buyer/addresses" class="sidebar-link ">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat</span>
</a>
<a href="/buyer/payment" class="sidebar-link ">
    <span class="text-lg"><x-lucide-credit-card class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Metode Bayar</span>
</a>
<a href="/buyer/profile" class="sidebar-link ">
    <span class="text-lg"><x-lucide-user class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil</span>
</a>
@endsection

@section('content')

{{-- Welcome Card --}}
<div class="bg-gradient-to-r from-slate-900 via-red-950 to-slate-900 rounded-2xl p-6 mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-black text-white mb-1">Halo, Rizky Pratama! 👋</h2>
        <p class="text-slate-400 text-sm">Kamu punya <span class="text-red-400 font-bold">2 pesanan</span> yang sedang dalam proses pengiriman.</p>
        <div class="flex items-center gap-4 mt-3">
            <div class="text-center">
                <p class="text-white font-black">12</p>
                <p class="text-slate-400 text-xs">Pesanan</p>
            </div>
            <div class="w-px h-8 bg-white/10"></div>
            <div class="text-center">
                <p class="text-white font-black">8</p>
                <p class="text-slate-400 text-xs">Wishlist</p>
            </div>
            <div class="w-px h-8 bg-white/10"></div>
            <div class="text-center">
                <p class="text-white font-black">24</p>
                <p class="text-slate-400 text-xs">Ulasan</p>
            </div>
        </div>
    </div>
    <a href="/katalog" class="btn-primary px-6 py-3 text-sm whitespace-nowrap">
        <x-lucide-shopping-bag class="w-5 h-5 inline-block text-current" /> Belanja Sekarang
    </a>
</div>

{{-- Status Summary --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-yellow-50 dark:bg-yellow-900/10 border-yellow-200 dark:border-yellow-800 text-yellow-600 dark:text-yellow-400 border rounded-2xl p-4 text-center hover:shadow-md transition-shadow cursor-pointer">
        <div class="text-3xl mb-2"><x-lucide-clock class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">1</p>
        <p class="text-xs mt-1">Menunggu Bayar</p>
    </div>
    <div class="bg-blue-50 dark:bg-blue-900/10 border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400 border rounded-2xl p-4 text-center hover:shadow-md transition-shadow cursor-pointer">
        <div class="text-3xl mb-2"><x-lucide-package class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">2</p>
        <p class="text-xs mt-1">Diproses</p>
    </div>
    <div class="bg-purple-50 dark:bg-purple-900/10 border-purple-200 dark:border-purple-800 text-purple-600 dark:text-purple-400 border rounded-2xl p-4 text-center hover:shadow-md transition-shadow cursor-pointer">
        <div class="text-3xl mb-2"><x-lucide-truck class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">2</p>
        <p class="text-xs mt-1">Dikirim</p>
    </div>
    <div class="bg-green-50 dark:bg-green-900/10 border-green-200 dark:border-green-800 text-green-600 dark:text-green-400 border rounded-2xl p-4 text-center hover:shadow-md transition-shadow cursor-pointer">
        <div class="text-3xl mb-2"><x-lucide-check class="w-5 h-5 inline-block text-current" /></div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">7</p>
        <p class="text-xs mt-1">Selesai</p>
    </div>
</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Recent Orders --}}
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-white">Pesanan Terbaru</h3>
                <a href="/buyer/orders" class="text-red-500 text-xs font-medium hover:text-red-600">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($recentOrders as $order)
                <div class="p-5 hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <span class="text-xs font-mono text-blue-600 dark:text-blue-400">{{ $order->order_number }}</span>
                            <span class="mx-2 text-gray-300 dark:text-slate-600">•</span>
                            <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full status-{{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span>
                    </div>
                    <div class="flex gap-2 mb-2">
                        @foreach($order->items->take(2) as $item)
                        <span class="text-xs bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-gray-400 px-2 py-1 rounded-lg">{{ $item->book->title }}</span>
                        @endforeach
                        @if($order->items->count() > 2)
                        <span class="text-xs bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-gray-400 px-2 py-1 rounded-lg">+{{ $order->items->count() - 2 }} lainnya</span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400">JNE Reguler • Estimasi 2-3 hari</p>
                            <p class="font-bold text-red-500 mt-0.5">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="/buyer/orders/{{ $order->id }}" class="text-xs border border-gray-200 dark:border-slate-600 text-gray-600 dark:text-gray-400 px-3 py-1.5 rounded-lg hover:border-red-300 hover:text-red-500 transition-colors font-medium">Detail</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">
                    Belum ada pesanan terbaru.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right Sidebar --}}
    <div class="space-y-5">
        {{-- Voucher Saya --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4"><x-lucide-ticket class="w-5 h-5 inline-block text-current" /> Voucher Saya</h3>
            <div class="space-y-3">
                @foreach([
                    ['NEWUSER50', 'Diskon Rp 50.000', 'Min. Rp 100.000', '30 Jun 2024', 'bg-red-50 dark:bg-red-900/10 border-red-200 dark:border-red-800'],
                    ['BOOK20', 'Diskon 20%', 'Kategori Novel', '15 Jul 2024', 'bg-blue-50 dark:bg-blue-900/10 border-blue-200 dark:border-blue-800'],
                ] as $voucher)
                <div class="{{ $voucher[4] }} border rounded-xl p-3">
                    <div class="flex items-center justify-between">
                        <code class="text-xs font-black text-red-500 bg-red-100 dark:bg-red-900/30 px-2 py-0.5 rounded">{{ $voucher[0] }}</code>
                        <span class="text-xs text-gray-400">Exp: {{ $voucher[3] }}</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 dark:text-white mt-1">{{ $voucher[1] }}</p>
                    <p class="text-xs text-gray-400">{{ $voucher[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Wishlist Preview --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-900 dark:text-white"><x-lucide-heart class="w-5 h-5 inline-block text-current" /> Wishlist</h3>
                <a href="/buyer/wishlist" class="text-red-500 text-xs">Lihat →</a>
            </div>
            <div class="space-y-3">
                @foreach([
                    ['Zero to One', 'Peter Thiel', 'Rp 94.000', 'from-sky-500 to-blue-700'],
                    ['Dune', 'Frank Herbert', 'Rp 135.000', 'from-amber-500 to-orange-700'],
                    ['Ikigai', 'Héctor García', 'Rp 79.000', 'from-red-600 to-pink-700'],
                ] as $book)
                <div class="flex items-center gap-3">
                    <div class="w-9 h-11 bg-gradient-to-br {{ $book[3] }} rounded-lg flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-gray-900 dark:text-white truncate">{{ $book[0] }}</p>
                        <p class="text-xs text-gray-400">{{ $book[1] }}</p>
                        <p class="text-xs font-bold text-red-500">{{ $book[2] }}</p>
                    </div>
                    <button class="text-xs bg-red-500 text-white px-2 py-1.5 rounded-lg hover:bg-red-600 transition-colors font-medium whitespace-nowrap">+ Keranjang</button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Spending Chart --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-gray-900 dark:text-white mb-1"><x-lucide-trending-up class="w-5 h-5 inline-block text-current" /> Pengeluaran</h3>
            <p class="text-xs text-gray-400 mb-4">6 bulan terakhir</p>
            <canvas id="spendingChart" height="180"></canvas>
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

    new Chart(document.getElementById('spendingChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                data: [150000, 350000, 220000, 480000, 290000, 388000],
                borderColor: '#E8533A',
                backgroundColor: 'rgba(232,83,58,0.08)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointBackgroundColor: '#E8533A',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: labelColor, font: { size: 10 } } },
                y: { grid: { color: gridColor }, ticks: { color: labelColor, font: { size: 10 }, callback: v => 'Rp ' + (v/1000) + 'K' } }
            }
        }
    });
});
</script>
@endpush
