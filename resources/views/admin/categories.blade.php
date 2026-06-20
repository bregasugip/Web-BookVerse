@extends('layouts.dashboard')
@section('title', 'Kelola Kategori - Admin BookVerse')
@section('page-title', 'Kelola Kategori')
@section('page-subtitle', 'Manajemen kategori buku')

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
<a href="/admin/categories" class="sidebar-link active">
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
<a href="/admin/settings" class="sidebar-link ">
    <span class="text-lg"><x-lucide-settings class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pengaturan</span>
</a>
@endsection

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ===== FORM TAMBAH KATEGORI ===== --}}
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm sticky top-20" x-data="{ editMode: false, editName: '' }">
            <h3 class="font-bold text-gray-900 dark:text-white mb-5">
                <span x-show="editMode" style="display: none;"><x-lucide-edit class="w-5 h-5 inline-block text-current mr-1" /> Edit Kategori</span>
                <span x-show="!editMode">+ Tambah Kategori</span>
            </h3>

            <form class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" placeholder="cth. Novel, Bisnis, Self Help..." class="form-input text-sm" :value="editName">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Slug (URL)</label>
                    <input type="text" placeholder="novel, bisnis, self-help..." class="form-input text-sm bg-gray-50 dark:bg-slate-900/50" readonly>
                    <p class="text-xs text-gray-400 mt-1">Otomatis dari nama kategori</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Ikon Emoji</label>
                    <input type="text" placeholder="📚" class="form-input text-sm text-2xl" maxlength="2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Warna Tema</label>
                    <div class="flex gap-2 flex-wrap">
                        @foreach(['#E8533A', '#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EC4899', '#06B6D4', '#84CC16'] as $color)
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="{{ $color }}" class="sr-only peer">
                            <span class="w-7 h-7 rounded-full inline-block ring-2 ring-transparent peer-checked:ring-gray-900 dark:peer-checked:ring-white ring-offset-2 transition-all"
                                style="background-color: {{ $color }}"></span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Deskripsi</label>
                    <textarea rows="3" placeholder="Deskripsi singkat kategori..." class="form-input text-sm resize-none w-full"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Status</label>
                    <div class="flex gap-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="active" checked class="accent-red-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Aktif</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="status" value="inactive" class="accent-red-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Nonaktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="btn-primary flex-1 justify-center text-sm py-2.5">
                        <span x-text="editMode ? 'Simpan Perubahan' : '+ Tambah Kategori'"></span>
                    </button>
                    <button type="button" x-show="editMode" @click="editMode = false; editName = ''"
                        class="btn-outline-primary text-sm py-2.5 px-4">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== DAFTAR KATEGORI ===== --}}
    <div class="lg:col-span-2">
        {{-- Search --}}
        <div class="flex gap-3 mb-5">
            <div class="relative flex-1">
                <input type="text" placeholder="Cari kategori..." class="form-input pl-9 text-sm w-full">
                <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
            </div>
            <select class="form-input text-sm w-32">
                <option>Semua</option>
                <option>Aktif</option>
                <option>Nonaktif</option>
            </select>
        </div>

        {{-- Category Grid --}}
        @php
        $categories = [
            ['lucide-book-open', 'Novel', 'novel', 12400, 35, '#E8533A', true, 'Buku-buku fiksi dan sastra dari seluruh dunia'],
            ['lucide-briefcase', 'Bisnis', 'bisnis', 8200, 20, '#3B82F6', true, 'Buku bisnis, kewirausahaan, dan investasi'],
            ['lucide-graduation-cap', 'Edukasi', 'edukasi', 15100, 12, '#10B981', true, 'Buku pelajaran, akademik, dan referensi'],
            ['lucide-cpu', 'Sains & Teknologi', 'sains-teknologi', 6800, 8, '#8B5CF6', true, 'Buku ilmu pengetahuan dan teknologi modern'],
            ['lucide-history', 'Sejarah', 'sejarah', 4500, 5, '#F59E0B', true, 'Buku sejarah dunia dan Indonesia'],
            ['lucide-heart', 'Self Help', 'self-help', 9300, 25, '#EC4899', true, 'Pengembangan diri dan motivasi'],
            ['lucide-palette', 'Seni & Desain', 'seni-desain', 3700, 4, '#06B6D4', true, 'Buku seni rupa, desain grafis, dan kreatif'],
            ['lucide-smile', 'Komik & Manga', 'komik-manga', 11200, 18, '#84CC16', false, 'Komik lokal dan manga Jepang'],
        ];
        @endphp

        <div class="space-y-3">
            @foreach($categories as $i => $cat)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-4 hover:shadow-md transition-all group"
                x-data="{ open: false }">
                <div class="flex items-center gap-4">
                    {{-- Drag Handle --}}
                    <div class="text-gray-300 dark:text-slate-600 cursor-grab">
                        <x-lucide-grip-vertical class="w-4 h-4 text-current" />
                    </div>
                    {{-- Rank --}}
                    <span class="text-sm font-black text-gray-300 dark:text-slate-600 w-5 text-center">{{ $i + 1 }}</span>
                    {{-- Icon --}}
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl flex-shrink-0 shadow-sm"
                        style="background: {{ $cat[5] }}20; border: 2px solid {{ $cat[5] }}40; color: {{ $cat[5] }}">
                        <x-dynamic-component :component="$cat[0]" class="w-5 h-5 inline-block text-current" />
                    </div>
                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $cat[1] }}</h4>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $cat[6] ? 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' : 'bg-gray-100 dark:bg-slate-700 text-gray-400' }}">
                                {{ $cat[6] ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 mt-1">
                            <span class="text-xs text-gray-400">/{{ $cat[2] }}</span>
                            <span class="text-xs text-gray-500 dark:text-slate-400">{{ number_format($cat[3]) }} buku</span>
                            <span class="text-xs font-semibold" style="color: {{ $cat[5] }}">{{ $cat[4] }}% dari total</span>
                        </div>
                    </div>
                    {{-- Progress --}}
                    <div class="w-24 hidden md:block">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $cat[4] }}%; background: linear-gradient(90deg, {{ $cat[5] }}, {{ $cat[5] }}99)"></div>
                        </div>
                    </div>
                    {{-- Actions --}}
                    <div class="flex items-center gap-1">
                        <button @click="open = !open"
                            class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors text-xs">
                            <x-lucide-chevron-down class="w-3.5 h-3.5 transition-transform text-current" ::class="open ? 'rotate-180' : ''" />
                        </button>
                        <button class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors">
                            <x-lucide-edit class="w-3.5 h-3.5 text-current" />
                        </button>
                        <button class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-400 flex items-center justify-center hover:bg-red-100 transition-colors" data-confirm-delete>
                            <x-lucide-trash-2 class="w-3.5 h-3.5 text-current" />
                        </button>
                    </div>
                </div>
                {{-- Expandable Details --}}
                <div x-show="open" x-transition class="mt-3 pt-3 border-t border-gray-100 dark:border-slate-700">
                    <p class="text-xs text-gray-500 dark:text-slate-400 mb-3">{{ $cat[7] }}</p>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach([['Buku Aktif', number_format($cat[3] * 0.95)], ['Buku Terjual (Bulan Ini)', number_format($cat[3] * 0.08)], ['Revenue (Bulan Ini)', 'Rp ' . number_format($cat[3] * $cat[4] * 500, 0, ',', '.')]] as $detail)
                        <div class="bg-gray-50 dark:bg-slate-900/40 rounded-xl p-3 text-center">
                            <p class="text-xs font-bold text-gray-900 dark:text-white">{{ $detail[1] }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $detail[0] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
