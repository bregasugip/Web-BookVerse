@extends('layouts.dashboard')
@section('title', 'Wishlist Saya - BookVerse')
@section('page-title', 'Wishlist Saya')
@section('page-subtitle', 'Buku yang ingin kamu beli nanti')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link"><span><x-lucide-home class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/buyer/orders" class="sidebar-link"><span><x-lucide-shopping-bag class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pesanan Saya</span></a>
<a href="/buyer/wishlist" class="sidebar-link active"><span><x-lucide-heart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Wishlist</span></a>
<a href="/buyer/reviews" class="sidebar-link"><span><x-lucide-star class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Ulasan Saya</span></a>
<a href="/buyer/addresses" class="sidebar-link"><span><x-lucide-map-pin class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Alamat</span></a>
<a href="/buyer/profile" class="sidebar-link"><span><x-lucide-user class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Profil</span></a>
@endsection

@section('content')

@if($wishlists->isEmpty())
<div class="bg-white dark:bg-slate-800 rounded-2xl p-14 text-center border border-gray-100 dark:border-slate-700">
    <x-lucide-heart class="w-16 h-16 mx-auto text-gray-300 mb-4" />
    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Wishlist masih kosong</h3>
    <p class="text-gray-500 mb-6">Simpan buku yang ingin kamu beli nanti.</p>
    <a href="/katalog" class="btn-primary px-8 py-3">Jelajahi Buku</a>
</div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @foreach($wishlists as $item)
    @php $book = $item->book; @endphp
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-md transition-all group">
        {{-- Book Cover --}}
        <a href="{{ route('katalog.show', $book->slug) }}" class="block">
            <div class="h-40 bg-gradient-to-br from-indigo-500 to-purple-600 relative overflow-hidden">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="">
                @else
                    <div class="absolute inset-0 flex items-center justify-center p-4">
                        <p class="text-white font-bold text-center text-sm leading-tight">{{ $book->title }}</p>
                    </div>
                @endif
            </div>
        </a>
        {{-- Info --}}
        <div class="p-4">
            <a href="{{ route('katalog.show', $book->slug) }}" class="font-bold text-sm text-gray-900 dark:text-white hover:text-red-500 transition-colors line-clamp-2 mb-1 block">
                {{ $book->title }}
            </a>
            <p class="text-xs text-gray-400 mb-2">{{ $book->author }}</p>
            <p class="text-lg font-black text-red-500 mb-3">Rp {{ number_format($book->price, 0, ',', '.') }}</p>

            <div class="flex gap-2">
                {{-- Add to Cart --}}
                @if($book->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white text-xs py-2 rounded-lg font-semibold transition-colors flex items-center justify-center gap-1">
                        <x-lucide-shopping-cart class="w-3.5 h-3.5" /> Keranjang
                    </button>
                </form>
                @else
                <span class="flex-1 bg-gray-100 text-gray-400 text-xs py-2 rounded-lg font-semibold text-center">Stok Habis</span>
                @endif

                {{-- Remove --}}
                <form action="{{ route('buyer.wishlist.remove', $item->id) }}" method="POST"
                      onsubmit="return confirm('Hapus dari wishlist?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-400 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus dari Wishlist">
                        <x-lucide-trash-2 class="w-3.5 h-3.5" />
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-6">{{ $wishlists->links() }}</div>
@endif

@endsection
