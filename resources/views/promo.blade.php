@extends('layouts.app')
@section('title', 'Promo & Diskon - BookVerse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-4">Promo <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-orange-500">BookVerse</span></h1>
        <p class="text-lg text-gray-500 dark:text-slate-400 max-w-2xl mx-auto">Nikmati berbagai penawaran menarik, diskon spesial, dan cashback untuk setiap pembelian buku favoritmu.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Promo 1 --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-xl transition-shadow group">
            <div class="h-48 bg-gradient-to-br from-red-500 to-orange-500 relative flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="relative z-10 text-center">
                    <span class="inline-block bg-white text-red-600 text-xs font-black px-3 py-1 rounded-full mb-3 shadow-sm uppercase tracking-wider">Terbatas</span>
                    <h3 class="text-3xl font-black text-white drop-shadow-md">Diskon 50%</h3>
                    <p class="text-white/90 text-sm font-medium mt-1">Untuk Pengguna Baru</p>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500 dark:text-slate-400">Berakhir dalam: <strong class="text-red-500">2 Hari</strong></span>
                    <button class="text-gray-400 hover:text-red-500 transition-colors"><x-lucide-copy class="w-5 h-5" /></button>
                </div>
                <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 text-center border border-gray-100 dark:border-slate-700 border-dashed mb-6">
                    <code class="text-xl font-black text-gray-900 dark:text-white tracking-widest">NEWUSER50</code>
                </div>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start gap-2 text-sm text-gray-600 dark:text-slate-300">
                        <x-lucide-check-circle-2 class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" />
                        <span>Minimal transaksi Rp 100.000</span>
                    </li>
                    <li class="flex items-start gap-2 text-sm text-gray-600 dark:text-slate-300">
                        <x-lucide-check-circle-2 class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" />
                        <span>Maksimal diskon Rp 50.000</span>
                    </li>
                </ul>
                <a href="/katalog" class="btn-primary w-full justify-center py-3">Gunakan Promo</a>
            </div>
        </div>

        {{-- Promo 2 --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-xl transition-shadow group">
            <div class="h-48 bg-gradient-to-br from-blue-500 to-indigo-600 relative flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="relative z-10 text-center">
                    <span class="inline-block bg-white text-blue-600 text-xs font-black px-3 py-1 rounded-full mb-3 shadow-sm uppercase tracking-wider">Semua Buku</span>
                    <h3 class="text-3xl font-black text-white drop-shadow-md">Cashback 20%</h3>
                    <p class="text-white/90 text-sm font-medium mt-1">Pembayaran via E-Wallet</p>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500 dark:text-slate-400">Berlaku hingga: <strong class="text-gray-900 dark:text-white">31 Jul 2024</strong></span>
                    <button class="text-gray-400 hover:text-blue-500 transition-colors"><x-lucide-copy class="w-5 h-5" /></button>
                </div>
                <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 text-center border border-gray-100 dark:border-slate-700 border-dashed mb-6">
                    <code class="text-xl font-black text-gray-900 dark:text-white tracking-widest">EWALLET20</code>
                </div>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start gap-2 text-sm text-gray-600 dark:text-slate-300">
                        <x-lucide-check-circle-2 class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" />
                        <span>Khusus GoPay, OVO, dan DANA</span>
                    </li>
                    <li class="flex items-start gap-2 text-sm text-gray-600 dark:text-slate-300">
                        <x-lucide-check-circle-2 class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" />
                        <span>Tanpa minimal transaksi</span>
                    </li>
                </ul>
                <a href="/katalog" class="btn-primary w-full justify-center py-3 from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 shadow-blue-500/30">Gunakan Promo</a>
            </div>
        </div>

        {{-- Promo 3 --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-xl transition-shadow group">
            <div class="h-48 bg-gradient-to-br from-emerald-400 to-teal-500 relative flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="relative z-10 text-center">
                    <span class="inline-block bg-white text-emerald-600 text-xs font-black px-3 py-1 rounded-full mb-3 shadow-sm uppercase tracking-wider">Gratis Ongkir</span>
                    <h3 class="text-3xl font-black text-white drop-shadow-md">Potongan 20Rb</h3>
                    <p class="text-white/90 text-sm font-medium mt-1">Pengiriman Seluruh Indonesia</p>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500 dark:text-slate-400">Berlaku hingga: <strong class="text-gray-900 dark:text-white">15 Jun 2024</strong></span>
                    <button class="text-gray-400 hover:text-teal-500 transition-colors"><x-lucide-copy class="w-5 h-5" /></button>
                </div>
                <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 text-center border border-gray-100 dark:border-slate-700 border-dashed mb-6">
                    <code class="text-xl font-black text-gray-900 dark:text-white tracking-widest">FREESHIP</code>
                </div>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start gap-2 text-sm text-gray-600 dark:text-slate-300">
                        <x-lucide-check-circle-2 class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" />
                        <span>Minimal transaksi Rp 150.000</span>
                    </li>
                    <li class="flex items-start gap-2 text-sm text-gray-600 dark:text-slate-300">
                        <x-lucide-check-circle-2 class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" />
                        <span>Berlaku untuk semua kurir</span>
                    </li>
                </ul>
                <a href="/katalog" class="btn-primary w-full justify-center py-3 from-teal-500 to-emerald-600 hover:from-teal-600 hover:to-emerald-700 shadow-teal-500/30">Gunakan Promo</a>
            </div>
        </div>
    </div>
</div>
@endsection
