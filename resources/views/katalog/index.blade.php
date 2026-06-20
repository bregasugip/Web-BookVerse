@extends('layouts.app')
@section('title', 'Katalog Buku - BookVerse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white mb-1">Katalog Buku</h1>
        <p class="text-gray-500 dark:text-slate-400">Menampilkan <strong class="text-red-500">{{ $books->total() }}</strong> hasil buku</p>
    </div>

    <form action="{{ route('katalog') }}" method="GET" class="flex flex-col lg:flex-row gap-8">

        {{-- ===== SIDEBAR FILTER ===== --}}
        <aside class="w-full lg:w-64 flex-shrink-0" x-data="{ openCat: true, openPrice: true, openRating: true }">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5 sticky top-20">

                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-gray-900 dark:text-white">Filter</h3>
                    <a href="{{ route('katalog') }}" class="text-red-500 hover:text-red-600 text-xs font-medium">Reset Semua</a>
                </div>

                {{-- Search Filter --}}
                <div class="mb-5">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..." class="form-input pl-9 text-sm">
                        <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="mb-5 border-b border-gray-100 dark:border-slate-700 pb-5">
                    <button type="button" @click="openCat = !openCat" class="flex items-center justify-between w-full text-sm font-semibold text-gray-800 dark:text-white mb-3">
                        Kategori
                        <x-lucide-chevron-down class="w-4 h-4 transition-transform" x-bind:class="openCat ? 'rotate-180' : ''" />
                    </button>
                    <div x-show="openCat" class="space-y-2">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-red-500">
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-red-500 transition-colors">Semua</span>
                        </label>
                        @foreach($categories as $cat)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-red-500">
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-red-500 transition-colors">{{ $cat->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Rentang Harga --}}
                <div class="mb-5 border-b border-gray-100 dark:border-slate-700 pb-5">
                    <button type="button" @click="openPrice = !openPrice" class="flex items-center justify-between w-full text-sm font-semibold text-gray-800 dark:text-white mb-3">
                        Rentang Harga
                        <x-lucide-chevron-down class="w-4 h-4 transition-transform" x-bind:class="openPrice ? 'rotate-180' : ''" />
                    </button>
                    <div x-show="openPrice" class="space-y-3">
                        <div class="flex gap-2">
                            <input type="number" name="min_price" placeholder="Min" onchange="this.form.submit()" class="form-input text-sm w-full" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" placeholder="Max" onchange="this.form.submit()" class="form-input text-sm w-full" value="{{ request('max_price') }}">
                        </div>
                        @php
                        $priceRanges = [
                            ['all', 'Semua Harga'],
                            ['under_50', '< Rp 50.000'],
                            ['50_100', 'Rp 50.000 - 100.000'],
                            ['100_200', 'Rp 100.000 - 200.000'],
                            ['over_200', '> Rp 200.000']
                        ];
                        @endphp
                        @foreach($priceRanges as $range)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="price_range" value="{{ $range[0] }}" {{ request('price_range', 'all') === $range[0] ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-red-500">
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-red-500 transition-colors">{{ $range[1] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Rating --}}
                <div class="mb-5">
                    <button type="button" @click="openRating = !openRating" class="flex items-center justify-between w-full text-sm font-semibold text-gray-800 dark:text-white mb-3">
                        Rating
                        <x-lucide-chevron-down class="w-4 h-4 transition-transform" x-bind:class="openRating ? 'rotate-180' : ''" />
                    </button>
                    <div x-show="openRating" class="space-y-2">
                        @foreach([5,4,3,2,1] as $star)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" class="w-4 h-4 rounded accent-red-500">
                            <div class="flex items-center gap-1">
                                @for($i = 0; $i < $star; $i++)
                                <span class="star-rating text-xs">★</span>
                                @endfor
                                @for($i = $star; $i < 5; $i++)
                                <span class="star-empty text-xs">★</span>
                                @endfor
                                <span class="text-xs text-gray-400">({{ $star === 5 ? '4.5+' : $star.'.0+' }})</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full justify-center text-sm">Terapkan Filter</button>
            </div>
        </aside>

        {{-- ===== BOOK GRID ===== --}}
        <div class="flex-1">
            {{-- Sorting Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6 bg-white dark:bg-slate-800 rounded-xl p-4 border border-gray-100 dark:border-slate-700 shadow-sm">
                <div class="flex gap-2 flex-wrap">
                    @php
                    $sorts = [
                        ['relevansi', 'Relevansi'],
                        ['terlaris', 'Terlaris'],
                        ['terbaru', 'Terbaru'],
                        ['price_asc', 'Harga ↑'],
                        ['price_desc', 'Harga ↓']
                    ];
                    @endphp
                    @foreach($sorts as $s)
                    <button type="submit" name="sort" value="{{ $s[0] }}" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-all {{ request('sort', 'relevansi') === $s[0] ? 'bg-red-500 text-white shadow-sm' : 'bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-500' }}">
                        {{ $s[1] }}
                    </button>
                    @endforeach
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Tampilkan:</span>
                    <select class="form-input text-xs py-1.5 w-24">
                        <option>12/hal</option>
                        <option>24/hal</option>
                        <option>48/hal</option>
                    </select>
                    {{-- View Toggle --}}
                    <div class="flex gap-1" x-data="{ view: 'grid' }">
                        <button @click="view = 'grid'" :class="view === 'grid' ? 'bg-red-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-500'"
                            class="p-2 rounded-lg transition-all">
                            <x-lucide-layout-grid class="w-3.5 h-3.5" />
                        </button>
                        <button @click="view = 'list'" :class="view === 'list' ? 'bg-red-500 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-500'"
                            class="p-2 rounded-lg transition-all">
                            <x-lucide-list class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </div>
            </div>

            {{-- Book Grid --}}

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($books as $book)
                <div class="book-card bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl border border-gray-100 dark:border-slate-700" x-data="{ wishlist: false }">
                    <div class="book-cover h-44 bg-gray-200 relative">
                        @if($book->image)
                            <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 flex flex-col items-center justify-center p-4">
                                <p class="text-white font-black text-center text-sm leading-tight">{{ $book->title }}</p>
                                <p class="text-white/70 text-xs mt-2">{{ $book->author }}</p>
                            </div>
                        @endif
                        <div class="book-overlay">
                            <div class="flex gap-1.5 w-full items-stretch">
                                <a href="{{ route('katalog.show', $book->slug) }}"
                                   class="flex-1 flex items-center justify-center text-xs bg-white text-gray-900 rounded-lg px-2 py-2 font-semibold hover:bg-red-500 hover:text-white transition-colors whitespace-nowrap">
                                    Detail
                                </a>
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-1 flex">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="flex-1 flex items-center justify-center text-xs bg-red-500 text-white rounded-lg px-2 py-2 font-semibold hover:bg-red-600 transition-colors whitespace-nowrap">
                                        + Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                        {{-- Wishlist --}}
                        <button type="button" @click="wishlist = !wishlist" class="absolute top-2 right-2 w-7 h-7 bg-white/90 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                            <x-lucide-heart class="w-3.5 h-3.5 transition-colors" x-bind:class="wishlist ? 'text-red-500 fill-red-500' : 'text-gray-400'" />
                        </button>
                    </div>
                    <div class="p-3">
                        <span class="text-xs text-gray-400 mb-1 block">{{ $book->category->name ?? 'Tanpa Kategori' }}</span>
                        <h3 class="font-bold text-gray-900 dark:text-white text-xs leading-tight mb-0.5 line-clamp-2">{{ $book->title }}</h3>
                        <p class="text-gray-400 text-xs mb-2">{{ $book->author }}</p>
                        <div class="flex items-center gap-1 mb-2">
                            <span class="star-rating text-xs">★</span>
                            <span class="text-gray-600 dark:text-gray-400 text-xs font-medium">4.5</span>
                        </div>
                        <div>
                            <div class="price-discount text-sm">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $books->links('pagination::tailwind') }}
            </div>
        </div>
    </form>
</div>
@endsection
