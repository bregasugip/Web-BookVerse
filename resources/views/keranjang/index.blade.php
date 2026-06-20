@extends('layouts.app')
@section('title', 'Keranjang Belanja - BookVerse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-black text-gray-900 dark:text-white mb-8"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /> Keranjang Belanja</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ===== CART ITEMS ===== --}}
        <div class="lg:col-span-2 space-y-4">

            @if($cartItems->count() > 0)
            {{-- Select All --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-gray-100 dark:border-slate-700 flex items-center justify-between">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" checked class="w-5 h-5 rounded accent-red-500">
                    <span class="font-semibold text-gray-900 dark:text-white text-sm">Pilih Semua ({{ $cartItems->count() }} Produk)</span>
                </label>
                <button class="text-red-500 hover:text-red-600 text-sm font-medium transition-colors">Hapus Dipilih</button>
            </div>
            @endif

            {{-- Group by Seller --}}
            @php
                $groupedItems = $cartItems->groupBy(function($item) {
                    return $item->book->seller->name ?? 'Toko Tidak Diketahui';
                });
            @endphp

            @forelse($groupedItems as $sellerName => $items)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                {{-- Seller Header --}}
                <div class="flex items-center gap-3 px-5 py-3.5 border-b border-gray-100 dark:border-slate-700 bg-gray-50 dark:bg-slate-900/30">
                    <input type="checkbox" checked class="w-4 h-4 rounded accent-red-500">
                    <x-lucide-store class="w-4 h-4 text-gray-400" />
                    <span class="font-semibold text-gray-900 dark:text-white text-sm">{{ $sellerName }}</span>
                </div>

                {{-- Items --}}
                @foreach($items as $item)
                <div class="flex items-start gap-4 p-5 border-b border-gray-50 dark:border-slate-700/50 last:border-0">
                    <input type="checkbox" checked class="w-4 h-4 rounded accent-red-500 mt-2 flex-shrink-0">
                    {{-- Book Cover --}}
                    <div class="w-16 h-20 bg-gray-200 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md relative overflow-hidden">
                        @if($item->book->image)
                            <img src="{{ $item->book->image }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                <p class="text-white font-bold text-center text-[10px] px-1 leading-tight">{{ $item->book->title }}</p>
                            </div>
                        @endif
                    </div>
                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-0.5">{{ $item->book->title }}</h3>
                        <p class="text-gray-400 text-xs mb-1">{{ $item->book->author }}</p>
                        <p class="text-xs text-gray-400 mb-3">Format: Buku Fisik</p>
                        <div class="flex items-center justify-between">
                            {{-- Qty --}}
                             <div class="flex items-center border border-gray-200 dark:border-slate-600 rounded-xl overflow-hidden">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" id="qty-form-{{ $item->id }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="quantity" id="qty-input-{{ $item->id }}" value="{{ $item->quantity }}">
                                </form>
                                <button type="button"
                                    onclick="var el=document.getElementById('qty-input-{{ $item->id }}'); if(el.value>1){el.value--; document.getElementById('qty-form-{{ $item->id }}').submit();}"
                                    class="qty-btn w-7 h-7 bg-gray-50 dark:bg-slate-700 hover:bg-red-50 text-gray-500 hover:text-red-500 transition-colors flex items-center justify-center text-lg">−</button>
                                <span id="qty-display-{{ $item->id }}" class="w-10 h-7 flex items-center justify-center text-xs font-bold text-gray-900 dark:text-white border-x border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-800 select-none">{{ $item->quantity }}</span>
                                <button type="button"
                                    onclick="var el=document.getElementById('qty-input-{{ $item->id }}'); el.value++; document.getElementById('qty-form-{{ $item->id }}').submit();"
                                    class="qty-btn w-7 h-7 bg-gray-50 dark:bg-slate-700 hover:bg-red-50 text-gray-500 hover:text-red-500 transition-colors flex items-center justify-center text-lg">+</button>
                            </div>
                            {{-- Price --}}
                            <div class="text-right">
                                <span class="price-original text-xs">Rp {{ number_format($item->book->price * 1.2, 0, ',', '.') }}</span>
                                <p class="price-discount text-base">Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    {{-- Delete --}}
                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="mt-0 flex-shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-300 hover:text-red-400 transition-colors" data-confirm-delete>
                            <x-lucide-trash-2 class="w-5 h-5" />
                        </button>
                    </form>
                </div>
                @endforeach

                {{-- Shipping for this seller --}}
                <div class="px-5 py-3 bg-blue-50 dark:bg-blue-900/10 flex items-center gap-2">
                    <x-lucide-package class="w-4 h-4 text-blue-500" />
                    <span class="text-xs text-blue-600 dark:text-blue-400">Estimasi pengiriman 2-3 hari kerja • JNE Regular</span>
                </div>
            </div>
            @empty
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-10 text-center border border-gray-100 dark:border-slate-700">
                <x-lucide-shopping-cart class="w-16 h-16 mx-auto text-gray-300 mb-4" />
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Keranjang belanja Anda kosong</h3>
                <p class="text-gray-500 mb-6">Mulai jelajahi jutaan buku di BookVerse sekarang!</p>
                <a href="/katalog" class="btn-primary px-8 py-3">Belanja Sekarang</a>
            </div>
            @endforelse

            {{-- Voucher --}}
            @if($cartItems->count() > 0)
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-3"><x-lucide-ticket class="w-5 h-5 inline-block text-current" /> Gunakan Voucher</h3>
                <div class="flex gap-2">
                    <input type="text" placeholder="Masukkan kode voucher" class="form-input flex-1 text-sm">
                    <button class="btn-primary px-5 text-sm whitespace-nowrap">Pakai</button>
                </div>
            </div>
            @endif
        </div>

        {{-- ===== ORDER SUMMARY ===== --}}
        <div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 sticky top-20">
                <h3 class="font-bold text-gray-900 dark:text-white mb-5">Ringkasan Pesanan</h3>

                <div class="space-y-3 mb-5">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-slate-400">Subtotal ({{ $cartItems->sum('quantity') }} item)</span>
                        <span class="text-gray-900 dark:text-white font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-slate-400">Ongkos Kirim</span>
                        <span class="text-green-500 font-semibold">Gratis</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-slate-400">Diskon</span>
                        <span class="text-red-500 font-semibold">-</span>
                    </div>
                    <hr class="border-gray-100 dark:border-slate-700">
                    <div class="flex justify-between">
                        <span class="font-bold text-gray-900 dark:text-white">Total Pembayaran</span>
                        <span class="text-xl font-black text-red-500">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <a href="/checkout" class="btn-primary w-full justify-center py-3.5 text-base mb-3 block text-center @if($cartItems->count() == 0) opacity-50 cursor-not-allowed pointer-events-none @endif">
                    Proses Checkout →
                </a>
                <a href="/katalog" class="block text-center text-sm text-gray-500 hover:text-red-500 transition-colors">
                    ← Lanjut Belanja
                </a>

                {{-- Security Badge --}}
                <div class="mt-5 pt-5 border-t border-gray-100 dark:border-slate-700">
                    <div class="flex items-center gap-2 text-gray-400 text-xs justify-center">
                        <x-lucide-shield-check class="w-4 h-4 text-green-500" />
                        Transaksi aman & terenkripsi
                    </div>
                    <div class="flex justify-center gap-2 mt-3">
                        @foreach(['VISA', 'BCA', 'OVO', 'GoPay'] as $p)
                        <span class="px-2 py-1 bg-gray-100 dark:bg-slate-700 rounded text-xs text-gray-400">{{ $p }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
