<nav class="navbar-bookverse fixed top-0 left-0 right-0 z-50" id="main-navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 bg-gray-900 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform overflow-hidden">
                    <img src="{{ asset('logo.png') }}" alt="BookVerse" class="w-full h-full object-cover">
                </div>
                <span class="text-2xl font-black text-gray-900 dark:text-white tracking-tight">Book<span class="text-red-500">Verse</span></span>
            </a>

            <!-- Search Bar (hidden on mobile) -->
            <div class="hidden md:flex flex-1 mx-8 max-w-lg search-wrapper">
                <div class="relative w-full">
                    <input type="text"
                        placeholder="Cari buku, penulis, kategori..."
                        class="w-full pl-11 pr-4 py-2.5 bg-gray-100 dark:bg-slate-700 border border-gray-200 dark:border-slate-600 rounded-xl text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 dark:placeholder-slate-400 focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 dark:focus:ring-red-900 transition-all">
                    <x-lucide-search class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                </div>
            </div>

            <!-- Nav Links -->
            <div class="hidden lg:flex items-center gap-1">
                <a href="/" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">Beranda</a>
                <a href="/katalog" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">Katalog</a>

                <!-- Kategori Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-1 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                        Kategori
                        <x-lucide-chevron-down class="w-4 h-4 transition-transform" x-bind:class="open ? 'rotate-180' : ''" />
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        class="absolute top-full left-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-gray-100 dark:border-slate-700 py-2 z-50">
                        @foreach(['Novel', 'Bisnis', 'Edukasi', 'Fiksi Ilmiah', 'Sejarah', 'Agama', 'Komik', 'Self Help'] as $cat)
                        <a href="/katalog?kategori={{ strtolower($cat) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-500">{{ $cat }}</a>
                        @endforeach
                    </div>
                </div>

                <a href="/promo" class="px-4 py-2 text-sm font-medium text-red-500 font-semibold rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">🔥 Promo</a>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center gap-2">
                <!-- Dark Mode -->
                <button id="dark-toggle"
                    class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-slate-700 transition-all"
                    title="Toggle Dark Mode">
                    <x-lucide-moon class="w-5 h-5 block dark:hidden" />
                    <x-lucide-sun class="w-5 h-5 hidden dark:block text-yellow-400" />
                </button>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-slate-700 transition-all">
                    <x-lucide-shopping-cart class="w-5 h-5" />
                    @php
                        $cartCount = auth()->check() ? auth()->user()->cart?->items()->sum('quantity') ?? 0 : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-2">
                    @guest
                        <a href="/login" class="btn-outline-primary text-sm py-2 px-4">Masuk</a>
                        <a href="/register" class="btn-primary text-sm py-2 px-4">Daftar</a>
                    @else
                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2 px-3 py-2 bg-gray-50 dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white font-bold text-xs">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                                <x-lucide-chevron-down class="w-4 h-4 text-gray-400 transition-transform" x-bind:class="open ? 'rotate-180' : ''" />
                            </button>
                            
                            <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-gray-100 dark:border-slate-700 py-2 z-50">
                                @if(Auth::user()->role === 'admin')
                                    <a href="/admin/dashboard" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700"><x-lucide-layout-dashboard class="w-4 h-4" /> Dashboard Admin</a>
                                @elseif(Auth::user()->role === 'seller')
                                    <a href="/seller/dashboard" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700"><x-lucide-store class="w-4 h-4" /> Dashboard Seller</a>
                                @else
                                    <a href="/buyer/dashboard" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700"><x-lucide-user class="w-4 h-4" /> Profil Saya</a>
                                @endif
                                
                                <div class="h-px bg-gray-200 dark:bg-slate-700 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 text-left">
                                        <x-lucide-log-out class="w-4 h-4" /> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- Mobile Menu Button -->
                <button data-collapse-toggle="mobile-menu" type="button"
                    class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-700 transition-all">
                    <x-lucide-menu class="w-5 h-5" />
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden lg:hidden" id="mobile-menu">
            <div class="py-4 border-t border-gray-200 dark:border-slate-700 space-y-2">
                <div class="relative mb-3">
                    <input type="text" placeholder="Cari buku..." class="w-full pl-10 pr-4 py-2.5 bg-gray-100 dark:bg-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                </div>
                <a href="/" class="block px-3 py-2 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700">Beranda</a>
                <a href="/katalog" class="block px-3 py-2 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700">Katalog</a>
                <a href="/promo" class="block px-3 py-2 text-sm text-red-500 font-semibold rounded-lg hover:bg-red-50">🔥 Promo</a>
                <div class="mt-3">
                    @guest
                        <div class="flex gap-2">
                            <a href="/login" class="flex-1 text-center btn-outline-primary text-sm py-2">Masuk</a>
                            <a href="/register" class="flex-1 text-center btn-primary text-sm py-2">Daftar</a>
                        </div>
                    @else
                        <div class="flex flex-col gap-2 border-t border-gray-200 dark:border-slate-700 pt-3 mt-2">
                            <div class="flex items-center gap-2 mb-2 px-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white font-bold text-sm">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <a href="/admin/dashboard" class="block px-3 py-2 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700"><x-lucide-layout-dashboard class="w-4 h-4 inline-block mr-1" /> Dashboard Admin</a>
                            @elseif(Auth::user()->role === 'seller')
                                <a href="/seller/dashboard" class="block px-3 py-2 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700"><x-lucide-store class="w-4 h-4 inline-block mr-1" /> Dashboard Seller</a>
                            @else
                                <a href="/buyer/dashboard" class="block px-3 py-2 text-sm text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700"><x-lucide-user class="w-4 h-4 inline-block mr-1" /> Profil Saya</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20"><x-lucide-log-out class="w-4 h-4 inline-block mr-1" /> Keluar</button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer for fixed navbar -->
<div class="h-16"></div>
