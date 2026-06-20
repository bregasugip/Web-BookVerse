@extends('layouts.dashboard')
@section('title', 'Pengaturan - Admin BookVerse')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Pengaturan umum, konfigurasi sistem, dan preferensi platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link ">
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
<a href="/admin/settings" class="sidebar-link active">
    <span class="text-lg"><x-lucide-settings class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pengaturan</span>
</a>
@endsection

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6" x-data="{ activeTab: 'profile' }">
    {{-- Settings Navigation Tabs --}}
    <div class="md:col-span-1">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-4 space-y-1">
            <button @click="activeTab = 'profile'" 
                :class="activeTab === 'profile' ? 'bg-red-500 text-white shadow-sm font-semibold' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-700/50 font-medium'" 
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-left transition-all">
                <x-lucide-user class="w-4 h-4" /> Profil Admin
            </button>
            <button @click="activeTab = 'system'" 
                :class="activeTab === 'system' ? 'bg-red-500 text-white shadow-sm font-semibold' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-700/50 font-medium'" 
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-left transition-all">
                <x-lucide-sliders class="w-4 h-4" /> Konfigurasi Sistem
            </button>
            <button @click="activeTab = 'security'" 
                :class="activeTab === 'security' ? 'bg-red-500 text-white shadow-sm font-semibold' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-700/50 font-medium'" 
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-left transition-all">
                <x-lucide-shield class="w-4 h-4" /> Keamanan & Akses
            </button>
            <button @click="activeTab = 'notifications'" 
                :class="activeTab === 'notifications' ? 'bg-red-500 text-white shadow-sm font-semibold' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-700/50 font-medium'" 
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-left transition-all">
                <x-lucide-bell class="w-4 h-4" /> Notifikasi Email
            </button>
        </div>
    </div>

    {{-- Settings Form Content --}}
    <div class="md:col-span-2">
        {{-- Section: Profil Admin --}}
        <div x-show="activeTab === 'profile'" x-transition class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Profil Admin</h3>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('patch')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Role</label>
                        <input type="text" value="{{ ucfirst(auth()->user()->role) }}" disabled class="form-input text-sm w-full bg-gray-50 dark:bg-slate-700 text-gray-500 rounded-xl">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="border-t border-gray-100 dark:border-slate-700 pt-4 flex justify-end">
                    <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        {{-- Section: Konfigurasi Sistem --}}
        <div x-show="activeTab === 'system'" x-transition class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Konfigurasi Sistem</h3>
            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Biaya Layanan Platform (%)</label>
                        <input type="number" value="1" min="0" max="100" class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Pendaftaran Penjual Baru</label>
                        <select class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                            <option value="auto">Aktif Otomatis</option>
                            <option value="moderated" selected>Perlu Persetujuan</option>
                            <option value="closed">Ditutup</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-900/40 rounded-xl">
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Mode Pemeliharaan (Maintenance Mode)</p>
                        <p class="text-xs text-gray-400">Batasi akses ke website hanya untuk admin utama saja.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-red-500"></div>
                    </label>
                </div>
                <div class="border-t border-gray-100 dark:border-slate-700 pt-4 flex justify-end">
                    <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl">Simpan Konfigurasi</button>
                </div>
            </form>
        </div>

        {{-- Section: Keamanan & Akses --}}
        <div x-show="activeTab === 'security'" x-transition class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Keamanan & Akses</h3>
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('put')
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" placeholder="••••••••" class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Password Baru</label>
                        <input type="password" name="password" placeholder="••••••••" class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-900/40 rounded-xl">
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Autentikasi Dua Faktor (2FA)</p>
                        <p class="text-xs text-gray-400">Tambahkan lapisan keamanan ekstra pada akun Anda.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-red-500"></div>
                    </label>
                </div>
                <div class="border-t border-gray-100 dark:border-slate-700 pt-4 flex justify-end">
                    <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl">Perbarui Password</button>
                </div>
            </form>
        </div>

        {{-- Section: Notifikasi Email --}}
        <div x-show="activeTab === 'notifications'" x-transition class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Notifikasi Email</h3>
            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-900/40 rounded-xl">
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Notifikasi Pesanan Baru</p>
                        <p class="text-xs text-gray-400">Kirim email ke admin setiap ada transaksi baru berhasil.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-red-500"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-900/40 rounded-xl">
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Persetujuan Penjual Baru</p>
                        <p class="text-xs text-gray-400">Kirim email pengingat ketika ada penjual mendaftar.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-red-500"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-900/40 rounded-xl">
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Peringatan Keamanan</p>
                        <p class="text-xs text-gray-400">Kirim alert email jika terdeteksi aktivitas login mencurigakan.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-red-500"></div>
                    </label>
                </div>
                <div class="border-t border-gray-100 dark:border-slate-700 pt-4 flex justify-end">
                    <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl">Simpan Preferensi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
