@extends('layouts.app')
@section('title', $book->title . ' - ' . $book->author . ' | BookVerse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-slate-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-red-500 transition-colors">Beranda</a>
        <span>/</span>
        <a href="{{ route('katalog') }}" class="hover:text-red-500 transition-colors">Katalog</a>
        <span>/</span>
        <a href="/katalog?category={{ $book->category->slug ?? '' }}" class="hover:text-red-500 transition-colors">{{ $book->category->name ?? 'Kategori' }}</a>
        <span>/</span>
        <span class="text-gray-900 dark:text-white font-medium">{{ $book->title }}</span>
    </nav>

    {{-- ===== DETAIL BOOK SECTION ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-16">

        {{-- Book Cover & Actions --}}
        <div class="lg:col-span-1">
            <div class="sticky top-24">
                {{-- Book Cover --}}
                <div class="relative mb-6 group">
                    @if($book->image)
                        <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full max-w-xs mx-auto h-80 object-cover rounded-2xl shadow-2xl transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="w-full max-w-xs mx-auto h-80 bg-gradient-to-br from-red-400 to-orange-500 rounded-2xl shadow-2xl flex flex-col items-center justify-center p-8 transition-transform duration-500 group-hover:scale-105"
                            style="box-shadow: 0 30px 60px rgba(232,83,58,0.4)">
                            <p class="text-white font-black text-3xl text-center leading-tight mb-3">{{ $book->title }}</p>
                            <p class="text-white/70 text-lg text-center">{{ $book->author }}</p>
                            <div class="absolute bottom-4 right-4 w-12 h-16 bg-white/10 rounded-lg flex items-center justify-center">
                                <x-lucide-book-open class="w-8 h-8 text-white/40" />
                            </div>
                        </div>
                    @endif
                    {{-- Badges --}}
                    <div class="absolute -top-3 -left-3">
                        <span class="badge-bestseller text-sm px-3 py-1.5 shadow-lg"><x-lucide-sparkles class="w-5 h-5 inline-block text-current" /> #1 Bestseller</span>
                    </div>
                    <div class="absolute -top-3 -right-3 bg-red-500 text-white text-sm font-black rounded-full w-14 h-14 flex items-center justify-center shadow-lg">
                        -26%
                    </div>
                </div>

                {{-- Price Box --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-slate-700 mb-4">
                    <div class="flex items-baseline gap-2 mb-1">
                        <span class="text-3xl font-black text-red-500">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                    </div>
                    <span class="ml-2 bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded">Hemat 26%</span>

                    {{-- Stock --}}
                    <div class="mt-3 mb-4">
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                            <span>Stok tersedia</span>
                            <span class="text-red-500 font-semibold">Tersisa 47</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 63%"></div>
                        </div>
                    </div>

                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        
                        {{-- Quantity --}}
                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Jumlah:</span>
                            <div class="flex items-center border border-gray-200 dark:border-slate-600 rounded-xl overflow-hidden" x-data="{ qty: 1 }">
                                <button type="button" @click="qty > 1 ? qty-- : null" class="qty-btn w-9 h-9 bg-gray-50 dark:bg-slate-700 hover:bg-red-50 dark:hover:bg-red-900/20 text-gray-600 dark:text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center">
                                    <x-lucide-minus class="w-4 h-4" />
                                </button>
                                <input type="number" name="quantity" x-model="qty" min="1" max="{{ $book->stock }}" class="w-12 h-9 text-center border-x border-gray-200 dark:border-slate-600 text-sm font-bold bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:outline-none">
                                <button type="button" @click="qty < {{ $book->stock }} ? qty++ : null" class="qty-btn w-9 h-9 bg-gray-50 dark:bg-slate-700 hover:bg-red-50 dark:hover:bg-red-900/20 text-gray-600 dark:text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center">
                                    <x-lucide-plus class="w-4 h-4" />
                                </button>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex flex-col gap-3">
                            <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
                                <x-lucide-shopping-cart class="w-5 h-5" />
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </form>

                    <div class="mt-3">
                        <button class="btn-outline-primary w-full justify-center py-2.5" x-data="{ w: false }" @click="w = !w">
                            <x-lucide-heart class="w-4 h-4 transition-colors" x-bind:class="w ? 'text-red-500 fill-red-500' : ''" />
                            <span x-text="w ? 'Dihapus dari Wishlist' : 'Tambah ke Wishlist'"></span>
                        </button>
                    </div>
                </div>

                {{-- Shipping Info --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="text-xl"><x-lucide-truck class="w-5 h-5 inline-block text-current" /></span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Gratis Ongkir</p>
                            <p class="text-xs text-gray-400">Min. belanja Rp 100.000</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xl"><x-lucide-lock class="w-5 h-5 inline-block text-current" /></span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Transaksi Aman</p>
                            <p class="text-xs text-gray-400">100% payment protection</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xl"><x-lucide-refresh-cw class="w-5 h-5 inline-block text-current" /></span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Mudah Return</p>
                            <p class="text-xs text-gray-400">7 hari garansi retur</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Book Details --}}
        <div class="lg:col-span-2">
            {{-- Title & Rating --}}
            <div class="mb-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="badge-bestseller">{{ $book->category->name ?? 'Tanpa Kategori' }}</span>
                </div>
                <h1 class="text-3xl font-black text-gray-900 dark:text-white mb-2">{{ $book->title }}</h1>
                <p class="text-gray-500 dark:text-slate-400 text-lg mb-3">Oleh: {{ $book->author }}</p>
                <div class="flex items-center gap-4 text-sm">
                    <div class="flex items-center gap-1">
                        @for($i = 0; $i < 5; $i++)
                        <span class="star-rating">★</span>
                        @endfor
                        <span class="ml-1 font-bold text-gray-900 dark:text-white">4.9</span>
                        <span class="text-gray-400">(12,547 ulasan)</span>
                    </div>
                    <span class="text-gray-300 dark:text-slate-600">|</span>
                    <span class="text-gray-500">12.5K terjual</span>
                </div>
            </div>

            {{-- Book Info Table --}}
            <div class="bg-gray-50 dark:bg-slate-900/50 rounded-2xl p-5 mb-6 grid grid-cols-2 gap-4">
                @foreach([['Penulis', $book->author], ['Penerbit', $book->publisher], ['ISBN', $book->isbn], ['Kategori', $book->category->name ?? '-'], ['Halaman', $book->pages . ' halaman'], ['Berat', $book->weight . ' gram']] as $info)
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">{{ $info[0] }}</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $info[1] }}</p>
                </div>
                @endforeach
            </div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'desc' }">
                <div class="flex gap-1 border-b border-gray-200 dark:border-slate-700 mb-6">
                    @foreach(['desc' => 'Deskripsi', 'review' => 'Ulasan (12.5K)', 'seller' => 'Info Penjual'] as $key => $label)
                    <button @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'border-b-2 border-red-500 text-red-500 font-semibold' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'"
                        class="px-4 py-3 text-sm transition-all -mb-px">
                        {{ $label }}
                    </button>
                    @endforeach
                </div>

                {{-- Description Tab --}}
                <div x-show="tab === 'desc'" x-transition>
                    <div class="prose dark:prose-invert max-w-none text-sm text-gray-600 dark:text-gray-400 leading-relaxed space-y-4">
                        {!! nl2br(e($book->description)) !!}
                    </div>
                </div>

                {{-- Reviews Tab --}}
                <div x-show="tab === 'review'" x-transition>
                    {{-- Rating Summary --}}
                    <div class="bg-gray-50 dark:bg-slate-900/50 rounded-2xl p-6 mb-6 flex gap-8 items-center">
                        <div class="text-center">
                            <div class="text-5xl font-black text-gray-900 dark:text-white">4.9</div>
                            <div class="flex items-center justify-center gap-0.5 my-1">
                                @for($i = 0; $i < 5; $i++) <span class="star-rating">★</span> @endfor
                            </div>
                            <div class="text-gray-400 text-xs">dari 12,547 ulasan</div>
                        </div>
                        <div class="flex-1 space-y-2">
                            @foreach([[5, 88], [4, 8], [3, 2.5], [2, 1], [1, 0.5]] as $bar)
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500 w-4">{{ $bar[0] }}★</span>
                                <div class="flex-1 progress-bar h-2">
                                    <div class="progress-fill h-2" style="width: {{ $bar[1] }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 w-8">{{ $bar[1] }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Review List --}}
                    <div class="space-y-4">
                        @foreach([
                            ['Rizky P.', 'R', 'from-blue-400 to-indigo-500', 5, '3 hari lalu', 'Buku yang benar-benar mengubah perspektif saya tentang kebiasaan. Sangat recommended! Kualitas cetak juga bagus, packaging aman.'],
                            ['Sarah A.', 'S', 'from-pink-400 to-rose-500', 5, '1 minggu lalu', 'Sudah lama cari buku ini dan akhirnya nemu di BookVerse dengan harga terbaik. Pengiriman super cepat, sampai dalam kondisi sempurna!'],
                            ['Budi S.', 'B', 'from-green-400 to-teal-500', 4, '2 minggu lalu', 'Kontennya bagus banget, terjemahan juga enak dibaca. Kurang 1 bintang karena ada beberapa halaman yang agak miring cetakannya.'],
                        ] as $review)
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $review[2] }} flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                    {{ $review[1] }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="font-bold text-gray-900 dark:text-white text-sm">{{ $review[0] }}</p>
                                        <span class="text-xs text-gray-400">{{ $review[3] }}</span>
                                    </div>
                                    <div class="flex items-center gap-0.5 mt-0.5">
                                        @for($i = 0; $i < $review[4]; $i++) <span class="star-rating text-xs">★</span> @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $review[5] }}</p>
                        </div>
                        @endforeach
                        <button class="w-full py-3 border border-gray-200 dark:border-slate-700 rounded-xl text-sm text-gray-500 hover:text-red-500 hover:border-red-300 transition-colors font-medium">
                            Lihat Semua Ulasan →
                        </button>
                    </div>
                </div>

                {{-- Seller Tab --}}
                <div x-show="tab === 'seller'" x-transition>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-red-400 to-orange-500 rounded-2xl flex items-center justify-center text-white font-black text-2xl">
                                {{ strtoupper(substr($book->seller->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white text-lg">{{ $book->sellerProfile->store_name ?? $book->seller->name }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-gray-400 text-xs">Bergabung {{ $book->seller->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== RELATED BOOKS ===== --}}
    <div>
        <h2 class="text-xl font-black text-gray-900 dark:text-white mb-6">Buku Serupa</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($relatedBooks as $rBook)
            <a href="{{ route('katalog.show', $rBook->slug) }}" class="book-card bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl border border-gray-100 dark:border-slate-700 block">
                <div class="h-36 bg-gray-200 relative">
                    @if($rBook->image)
                        <img src="{{ $rBook->image }}" alt="{{ $rBook->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 to-green-800 flex flex-col items-center justify-center p-3">
                            <p class="text-white font-black text-center text-xs leading-tight">{{ $rBook->title }}</p>
                            <p class="text-white/70 text-xs mt-1">{{ $rBook->author }}</p>
                        </div>
                    @endif
                </div>
                <div class="p-3">
                    <p class="text-xs font-bold text-gray-900 dark:text-white line-clamp-1">{{ $rBook->title }}</p>
                    <p class="text-red-500 font-bold text-sm mt-1">Rp {{ number_format($rBook->price, 0, ',', '.') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
