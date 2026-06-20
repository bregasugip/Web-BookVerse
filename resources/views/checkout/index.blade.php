@extends('layouts.app')
@section('title', 'Checkout - BookVerse')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Steps --}}
    <div class="flex items-center justify-center gap-2 mb-10">
        @foreach(['Keranjang', 'Checkout', 'Pembayaran', 'Selesai'] as $i => $step)
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                    {{ $i < 1 ? 'bg-green-500 text-white' : ($i === 1 ? 'bg-red-500 text-white' : 'bg-gray-200 dark:bg-slate-700 text-gray-500 dark:text-gray-400') }}">
                    @if($i < 1)
                    <x-lucide-check class="w-4 h-4" />
                    @else
                    {{ $i + 1 }}
                    @endif
                </div>
                <span class="text-sm font-medium {{ $i === 1 ? 'text-red-500' : 'text-gray-400' }}">{{ $step }}</span>
            </div>
            @if(!$loop->last)
            <div class="w-12 h-0.5 {{ $i < 1 ? 'bg-green-400' : 'bg-gray-200 dark:bg-slate-700' }}"></div>
            @endif
        </div>
        @endforeach
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        {{-- ===== LEFT FORM ===== --}}
        <div class="lg:col-span-2 space-y-6">

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Shipping Address --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-lucide-map-pin class="w-5 h-5 text-red-500" />
                        Alamat Pengiriman
                    </h2>
                </div>

                {{-- New Address Form --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Nama Penerima</label>
                        <input type="text" name="shipping_name" placeholder="Nama lengkap" class="form-input text-sm" required value="{{ old('shipping_name') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">No. HP</label>
                        <input type="tel" name="shipping_phone" placeholder="08xxxxxxxxxx" class="form-input text-sm" required value="{{ old('shipping_phone') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Kode Pos</label>
                        <input type="text" name="shipping_postal_code" placeholder="12345" class="form-input text-sm" required value="{{ old('shipping_postal_code') }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Alamat Lengkap</label>
                        <textarea name="shipping_address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW..." class="form-input text-sm resize-none" required>{{ old('shipping_address') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Kota/Kabupaten</label>
                        <input type="text" name="shipping_city" placeholder="Kota" class="form-input text-sm" required value="{{ old('shipping_city') }}">
                    </div>
                </div>
            </div>

            {{-- Shipping Method --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h2 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-5">
                    <x-lucide-truck class="w-5 h-5 text-red-500" />
                    Metode Pengiriman
                </h2>
                <div class="space-y-3" x-data="{ shipping: 'jne_reg' }">
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all border-red-400 bg-red-50 dark:bg-red-900/10">
                        <input type="radio" name="shipping" value="jne_reg" checked class="accent-red-500" readonly>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900 dark:text-white text-sm">Reguler</span>
                            </div>
                            <p class="text-gray-400 text-xs mt-0.5">Estimasi: 2-3 hari kerja</p>
                        </div>
                        <span class="font-bold text-sm text-gray-700 dark:text-gray-300">Rp 20.000</span>
                    </label>
                </div>
            </div>

            {{-- Payment Method --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h2 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-5">
                    <x-lucide-credit-card class="w-5 h-5 text-red-500" />
                    Metode Pembayaran
                </h2>
                <div x-data="{ payment: 'transfer' }" class="space-y-3">
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all"
                        x-bind:class="payment === 'transfer' ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-slate-600 hover:border-red-300'">
                        <input type="radio" name="payment_method" value="transfer" checked
                            @click="payment = 'transfer'" class="accent-red-500">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 dark:text-white text-sm"><x-lucide-landmark class="w-5 h-5 inline-block text-current" /> Transfer Bank</p>
                            <p class="text-gray-400 text-xs">BCA, BNI, BRI, Mandiri</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all"
                        x-bind:class="payment === 'ewallet' ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-slate-600 hover:border-red-300'">
                        <input type="radio" name="payment_method" value="ewallet"
                            @click="payment = 'ewallet'" class="accent-red-500">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 dark:text-white text-sm"><x-lucide-wallet class="w-5 h-5 inline-block text-current" /> E-Wallet</p>
                            <p class="text-gray-400 text-xs">GoPay, OVO, DANA, ShopeePay</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Notes --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h2 class="font-bold text-gray-900 dark:text-white mb-3"><x-lucide-file-text class="w-5 h-5 inline-block text-current" /> Catatan Pesanan</h2>
                <textarea name="notes" rows="3" placeholder="Tambahkan catatan untuk penjual (opsional)..." class="form-input text-sm resize-none w-full"></textarea>
            </div>
        </div>

        {{-- ===== ORDER SUMMARY ===== --}}
        <div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 sticky top-20">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4">Pesanan Kamu</h3>

                {{-- Items --}}
                <div class="space-y-3 mb-4 max-h-48 overflow-y-auto pr-2">
                    @foreach($cartItems as $item)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-12 bg-gray-200 rounded-lg flex-shrink-0 relative overflow-hidden">
                            @if($item->book->image)
                                <img src="{{ $item->book->image }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600"></div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-gray-900 dark:text-white truncate">{{ $item->book->title }}</p>
                            <p class="text-xs text-gray-400">{{ $item->quantity }}x</p>
                        </div>
                        <span class="text-xs font-bold text-gray-900 dark:text-white">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                <hr class="border-gray-100 dark:border-slate-700 mb-4">

                {{-- Totals --}}
                <div class="space-y-2.5 mb-5">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-slate-400">Subtotal</span>
                        <span class="text-gray-900 dark:text-white">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-slate-400">Ongkos Kirim</span>
                        <span class="text-gray-900 dark:text-white">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>
                    <hr class="border-gray-100 dark:border-slate-700">
                    <div class="flex justify-between">
                        <span class="font-bold text-gray-900 dark:text-white">Total</span>
                        <span class="text-xl font-black text-red-500">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base">
                    Buat Pesanan →
                </button>
                <p class="text-center text-xs text-gray-400 mt-3">
                    Dengan melanjutkan, kamu menyetujui <a href="#" class="text-red-500">Syarat & Ketentuan</a> BookVerse
                </p>
            </div>
        </div>
    </form>
</div>
@endsection
