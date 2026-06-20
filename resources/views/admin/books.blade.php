@extends('layouts.dashboard')
@section('title', 'Kelola Buku - Admin BookVerse')
@section('page-title', 'Kelola Buku')
@section('page-subtitle', 'Manajemen seluruh buku di platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link active"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')
{{-- Action Bar --}}
<form method="GET" action="{{ route('admin.books') }}" class="flex flex-wrap items-center gap-3 mb-6">
    <div class="relative">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis..." class="form-input pl-9 text-sm w-64">
        <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
    </div>
    <select name="category" class="form-input text-sm w-44">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="status" class="form-input text-sm w-36">
        <option value="">Semua Status</option>
        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
        <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Stok Habis</option>
    </select>
    <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
    @if(request()->hasAny(['search','category','status']))
    <a href="{{ route('admin.books') }}" class="text-sm text-gray-500 hover:text-red-500 transition-colors">Reset</a>
    @endif
</form>

{{-- Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Kategori</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Penjual</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Harga</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Stok</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($books as $book)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-12 rounded-lg overflow-hidden bg-gradient-to-br from-indigo-500 to-purple-600 flex-shrink-0 shadow-sm flex items-center justify-center">
                                @if($book->image)
                                    <img src="{{ asset('storage/' . $book->image) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <p class="text-white text-[8px] font-bold text-center px-0.5 leading-tight">{{ Str::limit($book->title, 8) }}</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white line-clamp-1">{{ $book->title }}</p>
                                <p class="text-xs text-gray-400">{{ $book->author }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-2 py-1 rounded-lg font-medium">
                            {{ $book->category?->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-xs text-gray-600 dark:text-gray-400">{{ $book->seller?->name ?? '-' }}</td>
                    <td class="px-5 py-4 text-sm font-bold text-red-500">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="text-sm font-semibold {{ $book->stock === 0 ? 'text-red-500' : ($book->stock < 10 ? 'text-orange-500' : 'text-gray-900 dark:text-white') }}">
                            {{ $book->stock === 0 ? 'Habis' : $book->stock }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $book->is_active && $book->stock > 0 ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' :
                               (!$book->is_active ? 'bg-gray-100 dark:bg-slate-700 text-gray-500' : 'bg-red-100 dark:bg-red-900/30 text-red-600') }}">
                            {{ $book->is_active && $book->stock > 0 ? '● Aktif' : (!$book->is_active ? '● Nonaktif' : '● Stok Habis') }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('katalog.show', $book->slug) }}" target="_blank"
                               class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Lihat">
                                <x-lucide-eye class="w-3.5 h-3.5" />
                            </a>
                            <form action="{{ route('admin.books.toggle', $book->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="w-7 h-7 rounded-lg {{ $book->is_active ? 'bg-orange-50 text-orange-500 hover:bg-orange-100' : 'bg-green-50 text-green-500 hover:bg-green-100' }} dark:bg-opacity-20 flex items-center justify-center transition-colors"
                                    title="{{ $book->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    @if($book->is_active)
                                    <x-lucide-eye-off class="w-3.5 h-3.5" />
                                    @else
                                    <x-lucide-eye class="w-3.5 h-3.5" />
                                    @endif
                                </button>
                            </form>
                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus buku {{ addslashes($book->title) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-7 h-7 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-400 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus">
                                    <x-lucide-trash-2 class="w-3.5 h-3.5" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-gray-500">
                        <x-lucide-book-open class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        <p>Tidak ada buku ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $books->withQueryString()->links() }}
    </div>
</div>
@endsection
