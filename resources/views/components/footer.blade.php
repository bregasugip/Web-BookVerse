<footer class="footer-bookverse bg-gray-900 text-white mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">

            <!-- Brand Column -->
            <div class="lg:col-span-2">
                <a href="/" class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 bg-gray-900 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
                        <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <span class="text-2xl font-black">Book<span class="text-red-400">Verse</span></span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-6 max-w-xs">
                    Toko buku online terlengkap dan terpercaya. Temukan jutaan judul buku dari seluruh penjuru dunia dengan harga terbaik.
                </p>
                <!-- Social Media -->
                <div class="flex gap-3">
                    @foreach(['facebook','instagram','twitter','youtube'] as $social)
                    <a href="#" class="w-9 h-9 bg-white/10 hover:bg-red-500 rounded-lg flex items-center justify-center transition-all duration-300 group">
                        @if($social === 'facebook')
                        <x-lucide-facebook class="w-4 h-4 text-white fill-current" />
                        @elseif($social === 'instagram')
                        <x-lucide-instagram class="w-4 h-4 text-white" />
                        @elseif($social === 'twitter')
                        <x-lucide-twitter class="w-4 h-4 text-white fill-current" />
                        @else
                        <x-lucide-youtube class="w-4 h-4 text-white fill-current" />
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Menu Columns -->
            <div>
                <h4 class="font-bold text-white mb-4">Navigasi</h4>
                <ul class="space-y-2.5">
                    @foreach(['Beranda' => '/', 'Katalog' => '/katalog', 'Promo' => '/promo', 'Bestseller' => '/katalog?sort=bestseller', 'Buku Baru' => '/katalog?sort=baru'] as $label => $link)
                    <li><a href="{{ $link }}" class="text-slate-400 hover:text-red-400 text-sm transition-colors">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-white mb-4">Kategori</h4>
                <ul class="space-y-2.5">
                    @foreach(['Novel', 'Bisnis', 'Edukasi', 'Fiksi Ilmiah', 'Self Help', 'Komik'] as $cat)
                    <li><a href="/katalog?kategori={{ strtolower($cat) }}" class="text-slate-400 hover:text-red-400 text-sm transition-colors">{{ $cat }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-white mb-4">Bantuan</h4>
                <ul class="space-y-2.5">
                    @foreach(['FAQ', 'Cara Pembelian', 'Pengiriman', 'Pengembalian', 'Hubungi Kami', 'Kebijakan Privasi'] as $menu)
                    <li><a href="#" class="text-slate-400 hover:text-red-400 text-sm transition-colors">{{ $menu }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Newsletter -->
        <div class="bg-white/5 rounded-2xl p-6 mb-8 border border-white/10">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="flex-1">
                    <h4 class="font-bold text-white text-lg">Newsletter BookVerse</h4>
                    <p class="text-slate-400 text-sm mt-1">Dapatkan info promo & buku baru langsung di inbox kamu!</p>
                </div>
                <div class="flex gap-2 w-full md:w-auto">
                    <input type="email" placeholder="Email kamu..."
                        class="flex-1 md:w-64 px-4 py-2.5 bg-white/10 border border-white/20 rounded-xl text-white placeholder-slate-400 text-sm focus:outline-none focus:border-red-400 transition-colors">
                    <button class="btn-primary px-5 py-2.5 whitespace-nowrap text-sm">Langganan</button>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-8 border-t border-white/10">
            <p class="text-slate-500 text-sm">© {{ date('Y') }} BookVerse. Semua hak dilindungi.</p>
            <div class="flex items-center gap-4">
                <!-- Payment icons -->
                <div class="flex gap-2">
                    @foreach(['VISA', 'BCA', 'OVO', 'GoPay', 'DANA'] as $payment)
                    <span class="px-2 py-1 bg-white/10 rounded text-xs text-slate-400 font-medium">{{ $payment }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</footer>
