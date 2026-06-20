@extends('layouts.dashboard')
@section('title', 'Dashboard Seller')
@section('page-title', 'Dashboard Seller')
@section('page-subtitle', 'Kelola toko dan produk Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link active">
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
<a href="/seller/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    /* ===== SELLER DASHBOARD PREMIUM STYLES ===== */
    .seller-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 70%, #e94560 100%);
        border-radius: 20px;
        padding: 32px;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
    }
    .seller-hero::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(233,69,96,0.3) 0%, transparent 70%);
        border-radius: 50%;
    }
    .seller-hero::after {
        content: '';
        position: absolute;
        bottom: -40px;
        left: 40%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(99,102,241,0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        border-radius: 100px;
        padding: 5px 14px;
        font-size: 12px;
        color: #fff;
        margin-bottom: 16px;
    }
    .hero-badge .dot {
        width: 7px;
        height: 7px;
        background: #22c55e;
        border-radius: 50%;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.3); }
    }

    /* ===== STAT CARDS PREMIUM ===== */
    .stat-card-premium {
        position: relative;
        border-radius: 18px;
        padding: 22px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: default;
    }
    .stat-card-premium:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.25);
    }
    .stat-card-premium .card-glow {
        position: absolute;
        top: -30px;
        right: -30px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        opacity: 0.15;
        transition: all 0.3s;
    }
    .stat-card-premium:hover .card-glow {
        opacity: 0.3;
        transform: scale(1.2);
    }
    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }
    .stat-value {
        font-size: 26px;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .stat-label {
        font-size: 12px;
        opacity: 0.65;
        margin-bottom: 10px;
        font-weight: 500;
    }
    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 100px;
    }
    .trend-up { background: rgba(34,197,94,0.15); color: #22c55e; }
    .trend-warn { background: rgba(234,179,8,0.15); color: #eab308; }
    .trend-info { background: rgba(99,102,241,0.15); color: #818cf8; }

    /* CARD THEMES */
    .card-revenue { background: linear-gradient(135deg, #1e3a5f, #0f2746); color: #fff; border: 1px solid rgba(99,179,237,0.2); }
    .card-revenue .card-glow { background: #3b82f6; }
    .card-revenue .stat-icon { background: rgba(59,130,246,0.2); color: #60a5fa; }

    .card-orders { background: linear-gradient(135deg, #1a3a2a, #0d2318); color: #fff; border: 1px solid rgba(74,222,128,0.2); }
    .card-orders .card-glow { background: #22c55e; }
    .card-orders .stat-icon { background: rgba(34,197,94,0.2); color: #4ade80; }

    .card-products { background: linear-gradient(135deg, #2d1b69, #180d4b); color: #fff; border: 1px solid rgba(167,139,250,0.2); }
    .card-products .card-glow { background: #8b5cf6; }
    .card-products .stat-icon { background: rgba(139,92,246,0.2); color: #a78bfa; }

    .card-rating { background: linear-gradient(135deg, #3d2006, #251005); color: #fff; border: 1px solid rgba(251,191,36,0.2); }
    .card-rating .card-glow { background: #f59e0b; }
    .card-rating .stat-icon { background: rgba(245,158,11,0.2); color: #fbbf24; }

    /* ===== CHARTS SECTION ===== */
    .chart-card {
        background: #fff;
        border-radius: 18px;
        padding: 22px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .dark .chart-card {
        background: #1e293b;
        border-color: #334155;
        box-shadow: none;
    }
    .chart-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }
    .dark .chart-title { color: #f1f5f9; }
    .chart-subtitle {
        font-size: 11.5px;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .chart-filter-btn {
        font-size: 11.5px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    .chart-filter-btn.active {
        background: #e94560;
        color: #fff;
    }
    .chart-filter-btn:not(.active) {
        background: #f1f5f9;
        color: #64748b;
    }
    .dark .chart-filter-btn:not(.active) {
        background: #334155;
        color: #94a3b8;
    }
    .chart-filter-btn:not(.active):hover {
        background: #e94560;
        color: #fff;
    }

    /* ===== DONUT LEGEND ===== */
    .donut-legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark .donut-legend-item { border-color: #334155; }
    .donut-legend-item:last-child { border-bottom: none; }
    .donut-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        flex-shrink: 0;
    }

    /* ===== TABLE PREMIUM ===== */
    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table th {
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        padding: 10px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark .premium-table th {
        background: #0f172a;
        border-color: #334155;
        color: #475569;
    }
    .premium-table td {
        padding: 13px 16px;
        font-size: 13px;
        color: #475569;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }
    .dark .premium-table td {
        color: #94a3b8;
        border-color: #1e293b;
    }
    .premium-table tr:hover td {
        background: #f8fafc;
    }
    .dark .premium-table tr:hover td {
        background: rgba(51,65,85,0.3);
    }
    .premium-table tr:last-child td { border-bottom: none; }

    .badge-status {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 100px;
        display: inline-block;
    }
    .badge-pending { background: #fef9c3; color: #a16207; }
    .badge-processing { background: #dbeafe; color: #1d4ed8; }
    .badge-shipped { background: #e0e7ff; color: #4338ca; }
    .badge-delivered { background: #dcfce7; color: #15803d; }
    .badge-cancelled { background: #fee2e2; color: #b91c1c; }
    .dark .badge-pending { background: #422006; color: #fbbf24; }
    .dark .badge-processing { background: #1e3a5f; color: #60a5fa; }
    .dark .badge-shipped { background: #2e1065; color: #a78bfa; }
    .dark .badge-delivered { background: #052e16; color: #4ade80; }
    .dark .badge-cancelled { background: #450a0a; color: #f87171; }

    /* ===== QUICK ACTIONS ===== */
    .quick-action-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 16px;
        border-radius: 13px;
        border: 1px solid;
        text-decoration: none;
        transition: all 0.25s;
        margin-bottom: 10px;
    }
    .quick-action-card:last-child { margin-bottom: 0; }
    .quick-action-card:hover { transform: translateX(4px); }
    .qa-orange { background: #fff7ed; border-color: #fed7aa; }
    .qa-orange:hover { background: #ffedd5; border-color: #fb923c; }
    .dark .qa-orange { background: rgba(234,88,12,0.07); border-color: rgba(234,88,12,0.25); }
    .qa-blue { background: #eff6ff; border-color: #bfdbfe; }
    .qa-blue:hover { background: #dbeafe; border-color: #60a5fa; }
    .dark .qa-blue { background: rgba(59,130,246,0.07); border-color: rgba(59,130,246,0.25); }
    .qa-green { background: #f0fdf4; border-color: #bbf7d0; }
    .qa-green:hover { background: #dcfce7; border-color: #4ade80; }
    .dark .qa-green { background: rgba(34,197,94,0.07); border-color: rgba(34,197,94,0.25); }
    .qa-purple { background: #faf5ff; border-color: #e9d5ff; }
    .qa-purple:hover { background: #f3e8ff; border-color: #c084fc; }
    .dark .qa-purple { background: rgba(139,92,246,0.07); border-color: rgba(139,92,246,0.25); }
    .qa-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* ===== ACTIVITY FEED ===== */
    .activity-item {
        display: flex;
        gap: 13px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark .activity-item { border-color: #334155; }
    .activity-item:last-child { border-bottom: none; }
    .activity-dot {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* ===== PROGRESS BAR ===== */
    .progress-bar-wrap {
        background: #f1f5f9;
        border-radius: 100px;
        height: 6px;
        overflow: hidden;
        margin-top: 6px;
    }
    .dark .progress-bar-wrap { background: #334155; }
    .progress-bar-fill {
        height: 100%;
        border-radius: 100px;
        transition: width 1.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    /* ===== REVENUE MINI CARD ===== */
    .mini-revenue-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 18px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 14px;
    }
    .mini-revenue-card::after {
        content: '₨';
        position: absolute;
        right: 10px;
        top: 5px;
        font-size: 60px;
        font-weight: 900;
        opacity: 0.1;
        line-height: 1;
    }

    /* Animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .anim-in { animation: fadeInUp 0.5s ease forwards; }
    .anim-delay-1 { animation-delay: 0.08s; opacity: 0; }
    .anim-delay-2 { animation-delay: 0.16s; opacity: 0; }
    .anim-delay-3 { animation-delay: 0.24s; opacity: 0; }
    .anim-delay-4 { animation-delay: 0.32s; opacity: 0; }
    .anim-delay-5 { animation-delay: 0.40s; opacity: 0; }
</style>
@endpush

@section('content')

{{-- ===== HERO WELCOME BANNER ===== --}}
<div class="seller-hero anim-in">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="hero-badge">
                <span class="dot"></span>
                Toko Aktif & Online
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-white leading-tight mb-2">
                Selamat datang, <span class="text-red-300">{{ auth()->user()->name ?? 'Seller' }}</span>! 👋
            </h2>
            <p class="text-slate-300 text-sm max-w-md">
                Pantau performa toko Anda secara real-time. Semua yang Anda butuhkan ada di sini.
            </p>
            <div class="flex flex-wrap gap-3 mt-5">
                <a href="/seller/books/create"
                   class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-400 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all hover:scale-105">
                    <x-lucide-plus class="w-4 h-4" /> Tambah Buku
                </a>
                <a href="/seller/orders"
                   class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white text-sm font-semibold px-5 py-2.5 rounded-xl border border-white/20 transition-all">
                    <x-lucide-package class="w-4 h-4" /> Pesanan Masuk
                </a>
            </div>
        </div>
        {{-- Mini Stats Right --}}
        <div class="flex gap-4 flex-shrink-0">
            <div class="text-center bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-5 py-4">
                <p class="text-2xl font-black text-white">98%</p>
                <p class="text-xs text-slate-300 mt-1">Respons Rate</p>
            </div>
            <div class="text-center bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-5 py-4">
                <p class="text-2xl font-black text-white">4.8★</p>
                <p class="text-xs text-slate-300 mt-1">Rating Toko</p>
            </div>
            <div class="text-center bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-5 py-4">
                <p class="text-2xl font-black text-white">247</p>
                <p class="text-xs text-slate-300 mt-1">Total Order</p>
            </div>
        </div>
    </div>
</div>

{{-- ===== STATS CARDS ===== --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-5 mb-7">

    {{-- Revenue --}}
    <div class="stat-card-premium card-revenue anim-in anim-delay-1">
        <div class="card-glow"></div>
        <div class="stat-icon"><x-lucide-trending-up class="w-5 h-5" /></div>
        <p class="stat-value">Rp 12,5M</p>
        <p class="stat-label">Pendapatan Bulan Ini</p>
        <span class="stat-trend trend-up">
            <x-lucide-arrow-up class="w-3 h-3" /> +18,4%
        </span>
    </div>

    {{-- Orders --}}
    <div class="stat-card-premium card-orders anim-in anim-delay-2">
        <div class="card-glow"></div>
        <div class="stat-icon"><x-lucide-shopping-bag class="w-5 h-5" /></div>
        <p class="stat-value">47</p>
        <p class="stat-label">Pesanan Baru</p>
        <span class="stat-trend trend-up">
            <x-lucide-arrow-up class="w-3 h-3" /> +12 hari ini
        </span>
    </div>

    {{-- Products --}}
    <div class="stat-card-premium card-products anim-in anim-delay-3">
        <div class="card-glow"></div>
        <div class="stat-icon"><x-lucide-book-open class="w-5 h-5" /></div>
        <p class="stat-value">38</p>
        <p class="stat-label">Produk Aktif</p>
        <span class="stat-trend trend-warn">
            <x-lucide-alert-triangle class="w-3 h-3" /> 3 stok tipis
        </span>
    </div>

    {{-- Rating --}}
    <div class="stat-card-premium card-rating anim-in anim-delay-4">
        <div class="card-glow"></div>
        <div class="stat-icon"><x-lucide-star class="w-5 h-5" /></div>
        <p class="stat-value">4.8★</p>
        <p class="stat-label">Rating Toko</p>
        <span class="stat-trend trend-info">
            <x-lucide-message-circle class="w-3 h-3" /> 98% positif
        </span>
    </div>

</div>

{{-- ===== MAIN CHARTS ROW ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Area Chart --}}
    <div class="lg:col-span-2 chart-card anim-in anim-delay-2">
        <div class="flex items-start justify-between mb-1">
            <div>
                <p class="chart-title">Grafik Penjualan & Pendapatan</p>
                <p class="chart-subtitle">Performa toko Anda 7 hari terakhir</p>
            </div>
            <div class="flex gap-2">
                <button class="chart-filter-btn active" onclick="switchChart('week', this)">Minggu</button>
                <button class="chart-filter-btn" onclick="switchChart('month', this)">Bulan</button>
            </div>
        </div>

        {{-- Legend --}}
        <div class="flex gap-5 mb-4">
            <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-slate-400">
                <span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span> Penjualan
            </div>
            <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-slate-400">
                <span class="w-3 h-3 rounded-full bg-indigo-500 inline-block"></span> Pendapatan (juta)
            </div>
        </div>

        <canvas id="sellerMainChart" height="230"></canvas>
    </div>

    {{-- Donut Chart --}}
    <div class="chart-card anim-in anim-delay-3">
        <p class="chart-title">Status Pesanan</p>
        <p class="chart-subtitle">Distribusi pesanan bulan ini</p>

        {{-- Donut with center text --}}
        <div class="relative flex justify-center mb-4">
            <canvas id="orderDonutChart" width="180" height="180" style="max-width:180px;max-height:180px;"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                <p class="text-2xl font-black text-gray-900 dark:text-white" id="donutCenter">247</p>
                <p class="text-xs text-gray-400">Total</p>
            </div>
        </div>

        {{-- Legend --}}
        <div class="space-y-1">
            @foreach([
                ['Selesai',  104, '#22c55e', '42%'],
                ['Diproses', 69,  '#3b82f6', '28%'],
                ['Dikirim',  44,  '#8b5cf6', '18%'],
                ['Batal',    20,  '#ef4444', '8%'],
                ['Pending',  10,  '#f59e0b', '4%'],
            ] as $s)
            <div class="donut-legend-item">
                <div class="flex items-center gap-2">
                    <span class="donut-dot" style="background:{{ $s[2] }};"></span>
                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ $s[0] }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-gray-900 dark:text-white">{{ $s[1] }}</span>
                    <span class="text-xs text-gray-400">{{ $s[3] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ===== BOTTOM ROW ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Buku Terlaris --}}
    <div class="lg:col-span-2 chart-card anim-in anim-delay-3 overflow-hidden" style="padding:0;">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-slate-700">
            <div>
                <p class="chart-title">Buku Terlaris</p>
                <p class="chart-subtitle" style="margin-bottom:0;">Berdasarkan penjualan bulan ini</p>
            </div>
            <a href="/seller/books" class="text-xs font-semibold text-red-500 hover:text-red-600 transition-colors">
                Kelola Semua →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th class="text-center w-10">#</th>
                        <th>Judul Buku</th>
                        <th>Terjual</th>
                        <th>Pendapatan</th>
                        <th>Stok</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        [1, 'Atomic Habits', 'James Clear', 42, 'Rp 3.738.000', 15, 'delivered'],
                        [2, 'Deep Work', 'Cal Newport', 35, 'Rp 6.440.000', 3, 'processing'],
                        [3, 'Sapiens', 'Yuval N. Harari', 28, 'Rp 3.220.000', 22, 'delivered'],
                        [4, 'The Lean Startup', 'Eric Ries', 21, 'Rp 3.885.000', 8, 'shipped'],
                        [5, 'Ikigai', 'H. García & F. Miralles', 19, 'Rp 1.501.000', 0, 'cancelled'],
                    ] as $book)
                    <tr>
                        <td class="text-center">
                            <span class="w-6 h-6 rounded-full {{ $book[0] <= 3 ? 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400' : 'bg-gray-100 text-gray-500 dark:bg-slate-700' }} text-xs font-bold inline-flex items-center justify-center">
                                {{ $book[0] }}
                            </span>
                        </td>
                        <td>
                            <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $book[1] }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $book[2] }}</p>
                        </td>
                        <td>
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white text-sm">{{ $book[3] }} buku</p>
                                <div class="progress-bar-wrap w-20">
                                    <div class="progress-bar-fill bg-red-500" style="width:{{ min(100, $book[3] * 2.2) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="font-bold text-green-600 dark:text-green-400">{{ $book[4] }}</td>
                        <td>
                            @if($book[5] === 0)
                                <span class="text-xs font-bold text-red-500">Habis</span>
                            @elseif($book[5] <= 5)
                                <span class="text-xs font-bold text-yellow-500">{{ $book[5] }} sisa</span>
                            @else
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ $book[5] }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $statusMap = [
                                    'delivered'  => ['badge-delivered', 'Selesai'],
                                    'processing' => ['badge-processing', 'Diproses'],
                                    'shipped'    => ['badge-shipped', 'Dikirim'],
                                    'cancelled'  => ['badge-cancelled', 'Batal'],
                                    'pending'    => ['badge-pending', 'Pending'],
                                ];
                                [$cls, $lbl] = $statusMap[$book[6]] ?? ['badge-pending', 'Pending'];
                            @endphp
                            <span class="badge-status {{ $cls }}">{{ $lbl }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIGHT COLUMN --}}
    <div class="flex flex-col gap-5">

        {{-- Target Bulanan --}}
        <div class="chart-card anim-in anim-delay-4">
            <p class="chart-title mb-1">Target Bulanan</p>
            <p class="chart-subtitle">Pencapaian penjualan Juni 2026</p>
            @foreach([
                ['Pendapatan', 74, '#e94560', 'Rp 12,5M / Rp 17M'],
                ['Order Selesai', 62, '#22c55e', '104 / 168 pesanan'],
                ['Ulasan Baru', 88, '#f59e0b', '22 / 25 ulasan'],
            ] as $t)
            <div class="mb-4">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $t[0] }}</span>
                    <span class="text-xs font-bold" style="color:{{ $t[2] }}">{{ $t[1] }}%</span>
                </div>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="background:{{ $t[2] }};width:{{ $t[1] }}%"></div>
                </div>
                <p class="text-[10.5px] text-gray-400 mt-1">{{ $t[2 + 1] ?? $t[3] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Aksi Cepat --}}
        <div class="chart-card anim-in anim-delay-5">
            <p class="chart-title mb-4">Aksi Cepat</p>

            <a href="/seller/books/create" class="quick-action-card qa-orange">
                <div class="qa-icon bg-orange-100 dark:bg-orange-900/30">
                    <x-lucide-plus class="w-5 h-5 text-orange-600 dark:text-orange-400" />
                </div>
                <div>
                    <p class="text-sm font-bold text-orange-700 dark:text-orange-400">Tambah Buku Baru</p>
                    <p class="text-xs text-orange-500">Upload produk ke toko</p>
                </div>
            </a>

            <a href="/seller/orders?filter=pending" class="quick-action-card qa-blue">
                <div class="qa-icon bg-blue-100 dark:bg-blue-900/30">
                    <x-lucide-clock class="w-5 h-5 text-blue-600 dark:text-blue-400" />
                </div>
                <div>
                    <p class="text-sm font-bold text-blue-700 dark:text-blue-400">5 Pesanan Pending</p>
                    <p class="text-xs text-blue-500">Perlu diproses segera</p>
                </div>
            </a>

            <a href="/seller/orders?filter=shipped" class="quick-action-card qa-purple">
                <div class="qa-icon bg-purple-100 dark:bg-purple-900/30">
                    <x-lucide-truck class="w-5 h-5 text-purple-600 dark:text-purple-400" />
                </div>
                <div>
                    <p class="text-sm font-bold text-purple-700 dark:text-purple-400">8 Sedang Dikirim</p>
                    <p class="text-xs text-purple-500">Pantau pengiriman</p>
                </div>
            </a>

            <a href="/seller/reviews" class="quick-action-card qa-green">
                <div class="qa-icon bg-green-100 dark:bg-green-900/30">
                    <x-lucide-star class="w-5 h-5 text-green-600 dark:text-green-400" />
                </div>
                <div>
                    <p class="text-sm font-bold text-green-700 dark:text-green-400">3 Ulasan Baru</p>
                    <p class="text-xs text-green-500">Balas ulasan pembeli</p>
                </div>
            </a>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(148,163,184,0.08)' : 'rgba(0,0,0,0.05)';
    const labelColor = isDark ? '#64748b' : '#94a3b8';

    // ===== MAIN LINE/AREA CHART =====
    const weekData = {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        sales:   [12, 19, 15, 25, 22, 30, 18],
        revenue: [1.1, 1.7, 1.4, 2.3, 2.0, 2.7, 1.6],
    };
    const monthData = {
        labels: ['1', '5', '10', '15', '20', '25', '30'],
        sales:   [40, 65, 58, 80, 72, 95, 88],
        revenue: [3.6, 5.9, 5.2, 7.2, 6.5, 8.6, 7.9],
    };

    const ctxMain = document.getElementById('sellerMainChart').getContext('2d');

    // Gradients
    const redGrad = ctxMain.createLinearGradient(0, 0, 0, 300);
    redGrad.addColorStop(0, 'rgba(233,69,96,0.4)');
    redGrad.addColorStop(1, 'rgba(233,69,96,0.01)');

    const indigoGrad = ctxMain.createLinearGradient(0, 0, 0, 300);
    indigoGrad.addColorStop(0, 'rgba(99,102,241,0.35)');
    indigoGrad.addColorStop(1, 'rgba(99,102,241,0.01)');

    const mainChart = new Chart(ctxMain, {
        type: 'line',
        data: {
            labels: weekData.labels,
            datasets: [
                {
                    label: 'Penjualan',
                    data: weekData.sales,
                    borderColor: '#e94560',
                    backgroundColor: redGrad,
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#e94560',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    yAxisID: 'y',
                },
                {
                    label: 'Pendapatan (juta)',
                    data: weekData.revenue,
                    borderColor: '#6366f1',
                    backgroundColor: indigoGrad,
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#6366f1',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    yAxisID: 'y1',
                    borderDash: [5, 4],
                },
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: isDark ? '#1e293b' : '#0f172a',
                    titleColor: '#f1f5f9',
                    bodyColor: '#94a3b8',
                    padding: 12,
                    cornerRadius: 10,
                    borderColor: isDark ? '#334155' : '#1e293b',
                    borderWidth: 1,
                    callbacks: {
                        label: ctx => ctx.datasetIndex === 0
                            ? ` ${ctx.parsed.y} buku terjual`
                            : ` Rp ${ctx.parsed.y}jt pendapatan`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: labelColor, font: { size: 11 } },
                    border: { color: gridColor }
                },
                y: {
                    position: 'left',
                    grid: { color: gridColor },
                    ticks: { color: labelColor, font: { size: 11 } },
                    border: { dash: [4, 4], color: 'transparent' }
                },
                y1: {
                    position: 'right',
                    grid: { display: false },
                    ticks: { color: labelColor, font: { size: 11 }, callback: v => `Rp ${v}jt` },
                    border: { color: 'transparent' }
                },
            }
        }
    });

    // Switch chart function
    window.switchChart = function(type, btn) {
        document.querySelectorAll('.chart-filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const d = type === 'week' ? weekData : monthData;
        mainChart.data.labels = d.labels;
        mainChart.data.datasets[0].data = d.sales;
        mainChart.data.datasets[1].data = d.revenue;
        mainChart.update('active');
    };

    // ===== DONUT CHART =====
    new Chart(document.getElementById('orderDonutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Selesai', 'Diproses', 'Dikirim', 'Batal', 'Pending'],
            datasets: [{
                data: [104, 69, 44, 20, 10],
                backgroundColor: ['#22c55e', '#3b82f6', '#8b5cf6', '#ef4444', '#f59e0b'],
                borderWidth: 3,
                borderColor: isDark ? '#1e293b' : '#fff',
                hoverBorderWidth: 4,
            }]
        },
        options: {
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: isDark ? '#1e293b' : '#0f172a',
                    titleColor: '#f1f5f9',
                    bodyColor: '#94a3b8',
                    padding: 10,
                    cornerRadius: 8,
                }
            }
        }
    });
});
</script>
@endpush
