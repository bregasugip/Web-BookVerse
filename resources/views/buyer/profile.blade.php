@extends('layouts.dashboard')
@section('title', 'Profil Saya - BookVerse')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun kamu')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link"><span><x-lucide-home class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/buyer/orders" class="sidebar-link"><span><x-lucide-shopping-bag class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pesanan Saya</span></a>
<a href="/buyer/wishlist" class="sidebar-link"><span><x-lucide-heart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Wishlist</span></a>
<a href="/buyer/reviews" class="sidebar-link"><span><x-lucide-star class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Ulasan Saya</span></a>
<a href="/buyer/addresses" class="sidebar-link"><span><x-lucide-map-pin class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Alamat</span></a>
<a href="/buyer/profile" class="sidebar-link active"><span><x-lucide-user class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Profil</span></a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Avatar --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 text-center">
        <div class="w-20 h-20 bg-gradient-to-br from-red-400 to-orange-500 rounded-full mx-auto flex items-center justify-center text-white text-3xl font-black shadow-lg mb-3">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <h3 class="font-bold text-gray-900 dark:text-white text-lg">{{ auth()->user()->name }}</h3>
        <p class="text-gray-400 text-sm">{{ auth()->user()->email }}</p>
        <span class="inline-block mt-2 text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-3 py-1 rounded-full font-semibold">Pembeli</span>
    </div>

    {{-- Update Profile --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-gray-900 dark:text-white mb-5 flex items-center gap-2">
            <x-lucide-user class="w-5 h-5 text-red-500" /> Informasi Pribadi
        </h3>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                    class="form-input text-sm" required>
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                    class="form-input text-sm" required>
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary text-sm px-6 py-2.5">Simpan Perubahan</button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-gray-900 dark:text-white mb-5 flex items-center gap-2">
            <x-lucide-lock class="w-5 h-5 text-red-500" /> Ganti Password
        </h3>
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" class="form-input text-sm" autocomplete="current-password">
                @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Password Baru</label>
                <input type="password" name="password" class="form-input text-sm" autocomplete="new-password">
                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-input text-sm" autocomplete="new-password">
            </div>
            <button type="submit" class="btn-primary text-sm px-6 py-2.5">Update Password</button>
        </form>
    </div>

    {{-- Danger Zone --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-red-200 dark:border-red-800">
        <h3 class="font-bold text-red-600 mb-4 flex items-center gap-2">
            <x-lucide-alert-triangle class="w-5 h-5" /> Zona Berbahaya
        </h3>
        <p class="text-sm text-gray-500 dark:text-slate-400 mb-4">Menghapus akun bersifat permanen dan tidak dapat dibatalkan.</p>
        <form action="{{ route('profile.destroy') }}" method="POST"
              onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')">
            @csrf
            @method('DELETE')
            <input type="password" name="password" placeholder="Masukkan password untuk konfirmasi" class="form-input text-sm mb-3">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm px-5 py-2.5 rounded-lg font-semibold transition-colors">
                Hapus Akun Saya
            </button>
        </form>
    </div>
</div>
@endsection
