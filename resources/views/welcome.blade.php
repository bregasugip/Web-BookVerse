@extends('layouts.app')
@section('title', 'BookVerse - Toko Buku Online Terlengkap')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="hero-gradient relative overflow-hidden py-20 md:py-28">
    {{-- Blobs --}}
    <div class="hero-blob absolute top-0 left-1/4 w-96 h-96 bg-red-500 rounded-full -translate-y-1/2"></div>
    <div class="hero-blob absolute bottom-0 right-1/4 w-80 h-80 bg-orange-500 rounded-full translate-y-1/2" style="animation-delay:2s"></div>
    <div class="hero-blob absolute top-1/2 left-0 w-64 h-64 bg-purple-600 rounded-full -translate-y-1/2" style="animation-delay:4s"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Hero Text --}}
            <div class="animate-fade-in-up">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-2 text-white/80 text-sm mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Lebih dari 1 Juta Judul Buku Tersedia
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white leading-tight mb-6">
                    Dunia Pengetahuan<br>
                    Ada di <span class="hero-text-gradient">BookVerse</span>
                </h1>
                <p class="text-slate-300 text-lg leading-relaxed mb-8 max-w-lg">
                    Temukan jutaan judul buku dari seluruh dunia. Dari novel bestseller hingga buku akademik, semua tersedia dengan harga terbaik dan pengiriman cepat.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="/katalog" class="btn-primary text-base px-8 py-3.5 animate-pulse-glow">
                        <x-lucide-book-open class="w-5 h-5" />
                        Jelajahi Buku
                    </a>
                    <a href="/register" class="btn-outline-primary border-white text-white hover:bg-white hover:text-gray-900 text-base px-8 py-3.5">
                        Mulai Jual Buku
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-8 mt-12">
                    @foreach([['1M+', 'Judul Buku'], ['500K+', 'Pembeli'], ['10K+', 'Penjual'], ['4.9★', 'Rating']] as $stat)
                    <div class="text-center">
                        <div class="text-2xl font-black text-white">{{ $stat[0] }}</div>
                        <div class="text-slate-400 text-xs mt-0.5">{{ $stat[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Hero Books Visual --}}
            <div class="relative hidden lg:flex items-center justify-center">
                <div class="relative w-80 h-80">
                    {{-- Main book --}}
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-48 h-64 bg-gradient-to-br from-red-400 to-orange-500 rounded-2xl shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500"
                            style="box-shadow: 0 25px 50px rgba(232,83,58,0.5)">
                            <div class="p-5 h-full flex flex-col justify-between">
                                <div>
                                    <div class="w-8 h-1 bg-white/50 rounded mb-2"></div>
                                    <div class="w-16 h-1 bg-white/30 rounded mb-6"></div>
                                    <p class="text-white font-black text-xl leading-tight">Atomic<br>Habits</p>
                                    <p class="text-white/70 text-xs mt-1">James Clear</p>
                                </div>
                                <div class="w-full h-20 bg-white/10 rounded-xl flex items-center justify-center">
                                    <x-lucide-play-circle class="w-10 h-10 text-white/30 fill-current" />
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Floating books --}}
                    <div class="absolute top-4 left-4 w-24 h-32 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-xl transform -rotate-12 opacity-80"></div>
                    <div class="absolute bottom-4 right-4 w-20 h-28 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl shadow-xl transform rotate-12 opacity-80"></div>
                    <div class="absolute top-10 right-8 w-16 h-22 bg-gradient-to-br from-green-400 to-teal-500 rounded-lg shadow-lg transform rotate-6 opacity-70"></div>

                    {{-- Floating badge --}}
                    <div class="absolute -top-4 -right-4 bg-white rounded-2xl shadow-xl px-4 py-2 animate-bounce" style="animation-duration: 3s">
                        <div class="text-red-500 font-black text-xl">-50%</div>
                        <div class="text-gray-500 text-xs">Diskon Hari Ini</div>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl shadow-xl px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <x-lucide-check class="w-4 h-4 text-green-600" />
                            </div>
                            <div>
                                <div class="text-gray-900 font-bold text-xs">Buku Baru!</div>
                                <div class="text-gray-400 text-xs">Baru saja tiba</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Promo Banner Ticker --}}
        <div class="mt-12 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 flex items-center gap-4 overflow-hidden">
            <span class="badge-bestseller shrink-0">🔥 PROMO</span>
            <div class="overflow-hidden flex-1">
                <div class="flex gap-8 animate-[slide_20s_linear_infinite]" style="width: max-content">
                    @foreach(['Gratis ongkir min. belanja Rp 100.000', 'Flash Sale setiap hari pukul 12.00 WIB', 'Diskon 50% kategori Novel Bestseller', 'Beli 3 gratis 1 untuk buku self-help', 'Member baru dapat voucher Rp 50.000'] as $promo)
                    <span class="text-white/80 text-sm whitespace-nowrap">⚡ {{ $promo }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== KATEGORI SECTION ===== --}}
<section class="py-16 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-white section-title">Kategori Buku</h2>
                <p class="text-gray-500 dark:text-slate-400 mt-4 text-sm">Jelajahi berbagai kategori buku pilihan</p>
            </div>
            <a href="/katalog" class="text-red-500 hover:text-red-600 text-sm font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                Lihat Semua <x-lucide-chevron-right class="w-4 h-4" />
            </a>
        </div>

        {{-- Dynamic Categories from Controller --}}

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4">
            @foreach($categories as $cat)
            <a href="/katalog?category={{ $cat->slug }}"
                class="category-card bg-slate-50 dark:bg-slate-800/50 rounded-2xl p-4 text-center border border-transparent hover:border-red-200 dark:hover:border-red-800 group">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center mx-auto mb-3 text-xl shadow-lg group-hover:scale-110 transition-transform duration-300 text-white">
                    {!! $cat->icon !!}
                </div>
                <p class="font-semibold text-gray-800 dark:text-white text-xs leading-tight">{{ $cat->name }}</p>
                <p class="text-gray-400 text-xs mt-1">{{ $cat->books_count ?? rand(1, 50) }} Buku</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== BUKU TERLARIS ===== --}}
<section class="py-16 bg-gray-50 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-white section-title">🔥 Buku Terlaris</h2>
                <p class="text-gray-500 dark:text-slate-400 mt-4 text-sm">Pilihan terbaik dari jutaan pembaca setia</p>
            </div>
            <a href="/katalog?sort=bestseller" class="text-red-500 hover:text-red-600 text-sm font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                Lihat Semua <x-lucide-chevron-right class="w-4 h-4" />
            </a>
        </div>

        {{-- Dynamic Bestsellers from Controller --}}

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
            @foreach($bestsellers as $book)
            <div class="book-card bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl border border-gray-100 dark:border-slate-700">
                <div class="book-cover h-48 bg-gray-200 relative">
                    @if($book->image)
                        <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-red-400 to-orange-500 flex flex-col items-center justify-center p-4">
                            <p class="text-white font-black text-center text-sm leading-tight">{{ $book->title }}</p>
                            <p class="text-white/70 text-xs mt-2">{{ $book->author }}</p>
                        </div>
                    @endif
                    <div class="book-overlay">
                        <div class="flex gap-1 w-full">
                            <a href="{{ route('katalog.show', $book->slug) }}" class="flex-1 text-center text-xs bg-white text-gray-900 rounded-lg py-1.5 font-semibold hover:bg-red-500 hover:text-white transition-colors">Detail</a>
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full text-xs bg-red-500 text-white rounded-lg py-1.5 font-semibold hover:bg-red-600 transition-colors">+ Keranjang</button>
                            </form>
                        </div>
                    </div>
                    <div class="absolute top-2 left-2">
                        <span class="badge-bestseller">
                            <x-lucide-sparkles class="w-5 h-5 inline-block text-current" /> Terlaris
                        </span>
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-xs leading-tight mb-0.5 line-clamp-2">{{ $book->title }}</h3>
                    <p class="text-gray-400 text-xs mb-2">{{ $book->author }}</p>
                    <div class="flex items-center gap-1 mb-2">
                        <span class="star-rating text-xs">★</span>
                        <span class="text-gray-600 dark:text-gray-400 text-xs font-medium">4.8</span>
                        <span class="text-gray-400 text-xs">({{ $book->total_sold }} terjual)</span>
                    </div>
                    <div>
                        <div class="price-discount text-sm">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== BUKU TERBARU ===== --}}
<section class="py-16 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-white section-title">✨ Buku Terbaru</h2>
                <p class="text-gray-500 dark:text-slate-400 mt-4 text-sm">Koleksi baru yang baru saja hadir</p>
            </div>
            <a href="/katalog?sort=baru" class="text-red-500 hover:text-red-600 text-sm font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                Lihat Semua <x-lucide-chevron-right class="w-4 h-4" />
            </a>
        </div>

        {{-- Dynamic New Releases from Controller --}}

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
            @foreach($newReleases as $book)
            <div class="book-card bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl border border-gray-100 dark:border-slate-700">
                <div class="book-cover h-48 bg-gray-200 relative">
                    @if($book->image)
                        <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 flex flex-col items-center justify-center p-4">
                            <p class="text-white font-black text-center text-sm leading-tight">{{ $book->title }}</p>
                            <p class="text-white/70 text-xs mt-2">{{ $book->author }}</p>
                        </div>
                    @endif
                    <div class="book-overlay">
                        <div class="flex gap-1 w-full">
                            <a href="{{ route('katalog.show', $book->slug) }}" class="flex-1 text-center text-xs bg-white text-gray-900 rounded-lg py-1.5 font-semibold hover:bg-red-500 hover:text-white transition-colors">Detail</a>
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full text-xs bg-red-500 text-white rounded-lg py-1.5 font-semibold hover:bg-red-600 transition-colors">+ Keranjang</button>
                            </form>
                        </div>
                    </div>
                    <div class="absolute top-2 left-2">
                        <span class="badge-new">✨ Baru</span>
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="font-bold text-gray-900 dark:text-white text-xs leading-tight mb-0.5 line-clamp-2">{{ $book->title }}</h3>
                    <p class="text-gray-400 text-xs mb-2">{{ $book->author }}</p>
                    <div class="flex items-center gap-1 mb-2">
                        <span class="star-rating text-xs">★</span>
                        <span class="text-gray-600 dark:text-gray-400 text-xs font-medium">4.7</span>
                    </div>
                    <div class="price-discount text-sm">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PROMO BANNER ===== --}}
<section class="py-8 bg-gray-50 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-red-500 to-orange-500 p-8 text-white">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-8xl opacity-20"><x-lucide-book-open class="w-24 h-24 inline-block text-current" /></div>
                <span class="badge-new mb-3 inline-block">Flash Sale</span>
                <h3 class="text-2xl font-black mb-2">Diskon hingga 70%</h3>
                <p class="text-white/80 text-sm mb-4">Untuk kategori Novel Bestseller & Self Help</p>
                <a href="/katalog?promo=flash" class="bg-white text-red-500 font-bold text-sm px-6 py-2.5 rounded-xl hover:bg-red-50 transition-colors inline-block">Belanja Sekarang →</a>
            </div>
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 p-8 text-white">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-8xl opacity-20"><x-lucide-graduation-cap class="w-24 h-24 inline-block text-current" /></div>
                <span class="badge-new mb-3 inline-block">Student Deal</span>
                <h3 class="text-2xl font-black mb-2">Buku Teks & Akademik</h3>
                <p class="text-white/80 text-sm mb-4">Harga spesial untuk pelajar & mahasiswa</p>
                <a href="/katalog?kategori=edukasi" class="bg-white text-indigo-600 font-bold text-sm px-6 py-2.5 rounded-xl hover:bg-indigo-50 transition-colors inline-block">Cek Sekarang →</a>
            </div>
        </div>
    </div>
</section>

{{-- ===== REKOMENDASI ===== --}}
<section class="py-16 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-3">🎯 Rekomendasi Untukmu</h2>
            <p class="text-gray-500 dark:text-slate-400">Dipilih berdasarkan tren & minat pembaca Indonesia</p>
        </div>

        @php
        $recommendations = [
            ['title' => 'The Power of Now', 'author' => 'Eckhart Tolle', 'price' => 88000, 'original' => 120000, 'rating' => 4.8, 'sold' => '7.2K', 'desc' => 'Panduan menjalani hidup di masa kini dengan penuh kesadaran.', 'color' => 'from-emerald-400 to-teal-600', 'badge' => 'bestseller'],
            ['title' => 'Zero to One', 'author' => 'Peter Thiel', 'price' => 94000, 'original' => 125000, 'rating' => 4.7, 'sold' => '5.8K', 'desc' => 'Catatan tentang startup dan cara membangun masa depan.', 'color' => 'from-sky-500 to-blue-700', 'badge' => 'new'],
            ['title' => 'Humble the Poet', 'author' => 'Kanwer Singh', 'price' => 72000, 'original' => 95000, 'rating' => 4.6, 'sold' => '3.4K', 'desc' => 'Pandangan segar tentang hidup, cinta, dan kreativitas.', 'color' => 'from-rose-500 to-red-700', 'badge' => 'sale'],
            ['title' => 'Dune', 'author' => 'Frank Herbert', 'price' => 135000, 'original' => 175000, 'rating' => 4.9, 'sold' => '9.1K', 'desc' => 'Epik fiksi ilmiah terbesar sepanjang masa.', 'color' => 'from-amber-500 to-orange-700', 'badge' => 'bestseller'],
        ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($recommendations as $book)
            <div class="book-card bg-white dark:bg-slate-800 shadow-md hover:shadow-2xl border border-gray-100 dark:border-slate-700 rounded-2xl overflow-hidden">
                <div class="book-cover h-52 bg-gradient-to-br {{ $book['color'] }} relative">
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-6">
                        <p class="text-white font-black text-center text-base leading-tight">{{ $book['title'] }}</p>
                        <p class="text-white/70 text-sm mt-2">{{ $book['author'] }}</p>
                    </div>
                    <div class="book-overlay">
                        <div class="flex gap-2 w-full">
                            <a href="/katalog/{{ Str::slug($book['title']) }}" class="flex-1 text-center text-sm bg-white text-gray-900 rounded-lg py-2 font-semibold hover:bg-red-500 hover:text-white transition-colors">Detail</a>
                            <a href="/katalog/{{ Str::slug($book['title']) }}" class="flex-1 text-center text-sm bg-red-500 text-white rounded-lg py-2 font-semibold hover:bg-red-600 transition-colors">+ Keranjang</a>
                        </div>
                    </div>
                    <div class="absolute top-3 left-3">
                        <span class="badge-{{ $book['badge'] }}">
                            @if($book['badge'] === 'bestseller') <x-lucide-sparkles class="w-5 h-5 inline-block text-current" /> Terlaris
                            @elseif($book['badge'] === 'new') ✨ Baru
                            @else 🔥 Sale @endif
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-1">{{ $book['title'] }}</h3>
                    <p class="text-gray-500 text-xs mb-2">{{ $book['author'] }}</p>
                    <p class="text-gray-400 dark:text-slate-500 text-xs leading-relaxed mb-3 line-clamp-2">{{ $book['desc'] }}</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="price-original text-xs">Rp {{ number_format($book['original'], 0, ',', '.') }}</span>
                            <div class="price-discount text-sm">Rp {{ number_format($book['price'], 0, ',', '.') }}</div>
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="star-rating text-xs">★</span>
                            <span class="text-gray-600 dark:text-gray-400 text-xs">{{ $book['rating'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== KENAPA BOOKVERSE ===== --}}
<section class="py-16 bg-gray-50 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-3">Kenapa Pilih BookVerse?</h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 border-blue-100 dark:border-blue-800 border rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
                <div class="text-4xl mb-4"><x-lucide-truck class="w-10 h-10 inline-block text-current" /></div>
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-2">Pengiriman Cepat</h3>
                <p class="text-gray-500 dark:text-slate-400 text-xs leading-relaxed">Estimasi 1-3 hari kerja ke seluruh Indonesia</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 border-green-100 dark:border-green-800 border rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
                <div class="text-4xl mb-4"><x-lucide-lock class="w-10 h-10 inline-block text-current" /></div>
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-2">Transaksi Aman</h3>
                <p class="text-gray-500 dark:text-slate-400 text-xs leading-relaxed">Sistem pembayaran terenkripsi & terpercaya</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border-yellow-100 dark:border-yellow-800 border rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
                <div class="text-4xl mb-4"><x-lucide-circle-dollar-sign class="w-10 h-10 inline-block text-current" /></div>
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-2">Harga Terbaik</h3>
                <p class="text-gray-500 dark:text-slate-400 text-xs leading-relaxed">Garansi harga terbaik atau kami kembalikan selisihnya</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900/20 border-red-100 dark:border-red-800 border rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
                <div class="text-4xl mb-4"><x-lucide-refresh-cw class="w-10 h-10 inline-block text-current" /></div>
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-2">Mudah Return</h3>
                <p class="text-gray-500 dark:text-slate-400 text-xs leading-relaxed">7 hari return policy tanpa pertanyaan apapun</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== TESTIMONI ===== --}}
<section class="py-16 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-3">💬 Kata Mereka</h2>
            <p class="text-gray-500 dark:text-slate-400">Kepercayaan lebih dari 500.000 pembaca setia kami</p>
        </div>

        @php
        $testimonials = [
            ['name' => 'Rizky Pratama', 'role' => 'Mahasiswa UI', 'avatar' => 'R', 'rating' => 5, 'color' => 'from-blue-400 to-indigo-500', 'text' => 'BookVerse bener-bener mengubah cara aku belanja buku. Koleksinya lengkap banget, harga terjangkau, dan pengirimannya super cepat! Highly recommended!'],
            ['name' => 'Sarah Amelia', 'role' => 'Guru SD Jakarta', 'avatar' => 'S', 'rating' => 5, 'color' => 'from-pink-400 to-rose-500', 'text' => 'Sebagai guru, aku selalu butuh buku referensi. Di BookVerse ada semua yang aku butuhkan dengan harga yang jauh lebih murah dari toko fisik.'],
            ['name' => 'Budi Santoso', 'role' => 'Pengusaha Muda', 'avatar' => 'B', 'rating' => 5, 'color' => 'from-green-400 to-teal-500', 'text' => 'Koleksi buku bisnis dan entrepreneurship di BookVerse sangat lengkap. Pelayanannya profesional dan CS-nya responsif. 10/10!'],
            ['name' => 'Dewi Rahayu', 'role' => 'Novel Enthusiast', 'avatar' => 'D', 'rating' => 5, 'color' => 'from-purple-400 to-violet-500', 'text' => 'Aku sudah beli 30+ buku dari BookVerse dan tidak pernah kecewa. Packaging rapi, buku original, dan selalu ada diskon menarik!'],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($testimonials as $t)
            <div class="testimonial-card">
                <div class="flex items-center gap-1 mb-3">
                    @for($i = 0; $i < 5; $i++)
                    <span class="star-rating text-sm">★</span>
                    @endfor
                </div>
                <p class="text-gray-600 dark:text-slate-300 text-sm leading-relaxed mb-4">"{{ $t['text'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $t['color'] }} flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                        {{ $t['avatar'] }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 dark:text-white text-sm">{{ $t['name'] }}</p>
                        <p class="text-gray-400 text-xs">{{ $t['role'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA SECTION ===== --}}
<section class="py-20 bg-gradient-to-br from-slate-900 via-slate-800 to-red-950">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <div class="text-6xl mb-6"><x-lucide-book-open class="w-16 h-16 inline-block text-current" /></div>
        <h2 class="text-4xl font-black text-white mb-4">Siap Mulai Membaca?</h2>
        <p class="text-slate-400 text-lg mb-8 max-w-2xl mx-auto">
            Bergabunglah dengan jutaan pembaca di seluruh Indonesia. Daftar sekarang dan dapatkan voucher selamat datang Rp 50.000!
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="/register" class="btn-primary text-base px-10 py-4">
                🎁 Daftar & Klaim Voucher
            </a>
            <a href="/katalog" class="border-2 border-white/30 text-white font-semibold px-10 py-4 rounded-xl hover:bg-white/10 transition-colors">
                Jelajahi Katalog
            </a>
        </div>
    </div>
</section>

@push('scripts')
<style>
@keyframes slide {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>
@endpush

@endsection
