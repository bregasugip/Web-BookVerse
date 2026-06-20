@extends('layouts.dashboard')
@section('title', 'Kelola Buku - Seller BookVerse')
@section('page-title', 'Kelola Buku')
@section('page-subtitle', 'Manajemen daftar buku toko Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/seller/books" class="sidebar-link active">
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

@section('content')

{{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="relative">
            <input type="text" placeholder="Cari buku toko Anda..." class="form-input pl-9 text-sm w-64 rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
            <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('seller.books.create') }}" class="btn-primary text-sm rounded-xl py-2.5 px-4 font-bold flex items-center gap-1.5 shadow-md">
            <x-lucide-plus class="w-4 h-4" /> Tambah Buku
        </a>
    </div>
</div>

{{-- Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30 border-b border-gray-100 dark:border-slate-700">
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Kategori</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Harga</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Stok</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Terjual</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-5 py-4 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($books as $book)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-12 bg-gradient-to-br from-red-400 to-orange-500 rounded-lg flex-shrink-0 shadow-sm flex items-center justify-center text-white font-bold text-xs overflow-hidden">
                                @if($book->image)
                                    <img src="{{ asset('storage/' . $book->image) }}" class="w-full h-full object-cover" alt="Cover">
                                @else
                                    {{ strtoupper(substr($book->title, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white line-clamp-1">{{ $book->title }}</p>
                                <p class="text-xs text-gray-400">Oleh: {{ $book->author }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-2.5 py-1 rounded-lg font-medium">{{ $book->category->name ?? 'Uncategorized' }}</span>
                    </td>
                    <td class="px-5 py-4 text-sm font-bold text-red-500">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="text-sm font-semibold {{ $book->stock === 0 ? 'text-red-500' : ($book->stock < 10 ? 'text-orange-500' : 'text-gray-900 dark:text-white') }}">
                            {{ $book->stock === 0 ? 'Habis' : $book->stock }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-400 font-medium">{{ number_format($book->total_sold) }}</td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            @if($book->is_active && $book->stock > 0) bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @elseif(!$book->is_active) bg-gray-100 dark:bg-slate-700 text-gray-500 dark:text-slate-400
                            @else bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 @endif">
                            @if($book->is_active && $book->stock > 0) ● Aktif
                            @elseif(!$book->is_active) ● Nonaktif
                            @else ● Stok Habis @endif
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('seller.books.edit', $book->id) }}" class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors" title="Edit">
                                <x-lucide-edit class="w-3.5 h-3.5" />
                            </a>
                            <form action="{{ route('seller.books.destroy', $book->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('delete')
                                <button type="submit" class="w-7 h-7 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-400 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus" data-confirm-delete>
                                    <x-lucide-trash-2 class="w-3.5 h-3.5" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-500 dark:text-slate-400">
                        <x-lucide-book-open class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        Belum ada buku terdaftar di toko Anda.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $books->links() }}
    </div>
    @endif
</div>

@endsection
