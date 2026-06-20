@extends('layouts.dashboard')
@section('title', 'Kelola Buku - Admin BookVerse')
@section('page-title', 'Kelola Buku')
@section('page-subtitle', 'Manajemen seluruh buku di platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/admin/users" class="sidebar-link ">
    <span class="text-lg"><x-lucide-users class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola User</span>
</a>
<a href="/admin/books" class="sidebar-link active">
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
<a href="/admin/settings" class="sidebar-link ">
    <span class="text-lg"><x-lucide-settings class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pengaturan</span>
</a>
@endsection

@section('content')

{{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="relative">
            <input type="text" placeholder="Cari judul, penulis, ISBN..." class="form-input pl-9 text-sm w-64">
            <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        </div>
        <select class="form-input text-sm w-36">
            <option>Semua Kategori</option>
            <option>Novel</option><option>Bisnis</option><option>Self Help</option>
            <option>Edukasi</option><option>Sains</option>
        </select>
        <select class="form-input text-sm w-36">
            <option>Semua Status</option>
            <option>Aktif</option><option>Nonaktif</option><option>Stok Habis</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button class="btn-outline-primary text-sm py-2 px-4">
            <x-lucide-download class="w-4 h-4 inline-block text-current mr-1" /> Import CSV
        </button>
        <a href="/admin/books/create" class="btn-primary text-sm">
            + Tambah Buku
        </a>
    </div>
</div>

{{-- Stats Row --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
    $stats = [
        ['lucide-book-open', '1,284', 'Total Buku', 'border-blue-300 text-blue-500'],
        ['lucide-check-circle', '1,201', 'Aktif', 'border-green-300 text-green-500'],
        ['lucide-x-circle', '45', 'Nonaktif', 'border-red-300 text-red-500'],
        ['lucide-package', '38', 'Stok Habis', 'border-orange-300 text-orange-500']
    ];
    @endphp
    @foreach($stats as $s)
    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border-l-4 {{ explode(' ', $s[3])[0] }} shadow-sm flex items-center gap-3">
        <span class="text-2xl {{ explode(' ', $s[3])[1] ?? '' }}">
            <x-dynamic-component :component="$s[0]" class="w-5 h-5 inline-block text-current" />
        </span>
        <div>
            <p class="text-xl font-black text-gray-900 dark:text-white">{{ $s[1] }}</p>
            <p class="text-xs text-gray-400">{{ $s[2] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    {{-- Bulk Actions --}}
    <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-slate-700" x-data="{ selected: 0 }">
        <div class="flex items-center gap-3">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" class="w-4 h-4 rounded accent-red-500">
                <span class="text-sm text-gray-500 dark:text-slate-400">Pilih Semua</span>
            </label>
            <button class="text-xs text-red-500 hover:text-red-600 border border-red-200 px-3 py-1.5 rounded-lg font-medium"><x-lucide-trash-2 class="w-4 h-4 inline-block text-current mr-1" /> Hapus Dipilih</button>
            <button class="text-xs text-blue-500 hover:text-blue-600 border border-blue-200 px-3 py-1.5 rounded-lg font-medium"><x-lucide-check class="w-4 h-4 inline-block text-current mr-1" /> Aktifkan</button>
            <button class="text-xs text-orange-500 hover:text-orange-600 border border-orange-200 px-3 py-1.5 rounded-lg font-medium"><x-lucide-pause-circle class="w-4 h-4 inline-block text-current mr-1" /> Nonaktifkan</button>
        </div>
        <span class="text-xs text-gray-400">Menampilkan 1-10 dari 1,284 buku</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="w-8 px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Kategori</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Penjual</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Harga</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Stok</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Terjual</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @php
                $books = [
                    ['Atomic Habits', 'James Clear', 'Self Help', 'Gramedia Official', 89000, 47, 2547, 'active', 'from-red-400 to-orange-500'],
                    ['Sapiens', 'Yuval Noah Harari', 'Sejarah', 'Gramedia Official', 115000, 28, 1891, 'active', 'from-purple-500 to-violet-600'],
                    ['Rich Dad Poor Dad', 'Robert Kiyosaki', 'Bisnis', 'Buku Ilmu Store', 79000, 82, 3241, 'active', 'from-green-500 to-teal-600'],
                    ['Deep Work', 'Cal Newport', 'Bisnis', 'Toko Cerdas', 92000, 15, 842, 'active', 'from-emerald-600 to-green-800'],
                    ['Laut Bercerita', 'Leila S. Chudori', 'Novel', 'Novel Indonesia', 72000, 0, 1234, 'out_of_stock', 'from-pink-500 to-rose-600'],
                    ['Filosofi Teras', 'Henry Manampiring', 'Self Help', 'Gramedia Official', 65000, 120, 2103, 'active', 'from-amber-500 to-orange-500'],
                    ['Dune', 'Frank Herbert', 'Novel', 'SciFi Books', 135000, 34, 912, 'active', 'from-amber-600 to-orange-700'],
                    ['Zero to One', 'Peter Thiel', 'Bisnis', 'Buku Ilmu Store', 94000, 67, 784, 'inactive', 'from-sky-500 to-blue-700'],
                    ['Ikigai', 'Héctor García', 'Self Help', 'Toko Cerdas', 79000, 55, 1456, 'active', 'from-red-600 to-pink-700'],
                    ['The Midnight Library', 'Matt Haig', 'Novel', 'Novel Indonesia', 85000, 41, 654, 'active', 'from-violet-600 to-purple-700'],
                ];
                @endphp
                @foreach($books as $book)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-4 py-3"><input type="checkbox" class="w-4 h-4 rounded accent-red-500"></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-12 bg-gradient-to-br {{ $book[8] }} rounded-lg flex-shrink-0 shadow-sm"></div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white line-clamp-1">{{ $book[0] }}</p>
                                <p class="text-xs text-gray-400">{{ $book[1] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-2 py-1 rounded-lg font-medium">{{ $book[2] }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $book[3] }}</td>
                    <td class="px-4 py-3 text-sm font-bold text-red-500">Rp {{ number_format($book[4], 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="text-sm font-semibold {{ $book[5] === 0 ? 'text-red-500' : ($book[5] < 20 ? 'text-orange-500' : 'text-gray-900 dark:text-white') }}">
                            {{ $book[5] === 0 ? 'Habis' : $book[5] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400 font-medium">{{ number_format($book[6]) }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            @if($book[7] === 'active') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @elseif($book[7] === 'inactive') bg-gray-100 dark:bg-slate-700 text-gray-500 dark:text-slate-400
                            @else bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 @endif">
                            @if($book[7] === 'active') ● Aktif
                            @elseif($book[7] === 'inactive') ● Nonaktif
                            @else ● Stok Habis @endif
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Lihat">
                                <x-lucide-eye class="w-3.5 h-3.5 text-current" />
                            </a>
                            <a href="#" class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors" title="Edit">
                                <x-lucide-edit class="w-3.5 h-3.5 text-current" />
                            </a>
                            <button class="w-7 h-7 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-400 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus" data-confirm-delete>
                                <x-lucide-trash-2 class="w-3.5 h-3.5 text-current" />
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        <span class="text-xs text-gray-500 dark:text-slate-400">Halaman 1 dari 129</span>
        <div class="flex gap-1">
            @foreach(['←', 1, 2, 3, '...', 129, '→'] as $p)
            <button class="w-8 h-8 rounded-lg text-xs font-medium transition-all {{ $p === 1 ? 'bg-red-500 text-white' : 'border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-500 hover:border-red-300' }}">{{ $p }}</button>
            @endforeach
        </div>
    </div>
</div>

@endsection
