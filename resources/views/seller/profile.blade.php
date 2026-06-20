@extends('layouts.dashboard')
@section('title', 'Profil Toko - Seller BookVerse')
@section('page-title', 'Profil Toko')
@section('page-subtitle', 'Kelola informasi profil toko dan detail kontak Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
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
<a href="/seller/profile" class="sidebar-link active">
    <span class="text-lg"><x-lucide-store class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil Toko</span>
</a>
<a href="/seller/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-700 pb-5 mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Informasi Toko</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400">Pastikan informasi toko Anda selalu ter-update untuk pembeli.</p>
            </div>
            
            {{-- Statusbadge --}}
            <div>
                @php
                    $status = $sellerProfile->status ?? 'pending';
                @endphp
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full 
                    @if($status === 'approved') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                    @elseif($status === 'rejected') bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400
                    @else bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 @endif">
                    Status Toko: {{ ucfirst($status) }}
                </span>
            </div>
        </div>

        <form action="{{ route('seller.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Nama Toko <span class="text-red-500">*</span></label>
                    <input type="text" name="store_name" value="{{ old('store_name', $sellerProfile->store_name) }}" required 
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('store_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Nomor Telepon <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $sellerProfile->phone) }}" required 
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Alamat Toko</label>
                <textarea name="address" rows="3" 
                    class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">{{ old('address', $sellerProfile->address) }}</textarea>
                @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Deskripsi Toko</label>
                <textarea name="description" rows="4" placeholder="Jelaskan jenis buku yang Anda jual, jam operasional, atau slogan toko..."
                    class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">{{ old('description', $sellerProfile->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-100 dark:border-slate-700 pt-5 flex justify-end">
                <button type="submit" class="btn-primary text-sm px-5 py-2.5 rounded-xl font-bold transition-all shadow-md hover:shadow-lg">
                    <x-lucide-save class="w-4 h-4 inline-block text-current mr-1.5" /> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
