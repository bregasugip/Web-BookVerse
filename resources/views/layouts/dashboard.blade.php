<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: true, darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - BookVerse</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-gray-50 dark:bg-slate-900 antialiased">
<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="sidebar-bookverse flex-shrink-0 transition-all duration-300"
           :class="sidebarOpen ? 'w-64' : 'w-16'">

        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 py-6 border-b border-white/10">
            <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-cover">
            </div>
            <span class="text-white font-bold text-xl tracking-tight" x-show="sidebarOpen" x-transition>Book<span class="text-red-400">Verse</span></span>
        </div>

        <!-- Nav Links -->
        <nav class="p-4 space-y-1 overflow-y-auto flex-1">
            @yield('sidebar-links')
        </nav>

        <!-- User Profile at Bottom -->
        <div class="p-4 border-t border-white/10 mt-auto" x-show="sidebarOpen">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-400 to-orange-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-slate-400 text-xs truncate">{{ auth()->user()->email ?? 'user@example.com' }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- TOP BAR -->
        <header class="bg-white dark:bg-slate-800 border-b border-gray-200 dark:border-slate-700 px-6 py-4 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-4">
                <!-- Toggle Sidebar -->
                <button @click="sidebarOpen = !sidebarOpen"
                    class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                    <x-lucide-menu class="w-5 h-5" />
                </button>
                <div>
                    <h1 class="text-lg font-bold text-gray-800 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-500 dark:text-slate-400">@yield('page-subtitle', '')</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Dark Mode -->
                <button id="dark-toggle" @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                    class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                    <x-lucide-moon x-show="!darkMode" class="w-5 h-5" />
                    <x-lucide-sun x-show="darkMode" class="w-5 h-5 text-yellow-400" />
                </button>

                <!-- Notifications -->
                @php
                    $unreadCount = 0;
                    $isUnread = true;
                    if(auth()->check()) {
                        if(auth()->user()->role === 'seller') {
                            $isUnread = !session('seller_notifications_read');
                            $unreadCount = $isUnread ? 3 : 0;
                        } elseif(auth()->user()->role === 'admin') {
                            $isUnread = !session('admin_notifications_read');
                            $unreadCount = $isUnread ? 2 : 0;
                        }
                    }
                @endphp
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors relative">
                        <x-lucide-bell class="w-5 h-5" />
                        @if($unreadCount > 0)
                        <span class="cart-badge">{{ $unreadCount }}</span>
                        @endif
                    </button>

                    {{-- Notifications Dropdown --}}
                    <div x-show="open" @click.outside="open = false" x-transition
                        class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-gray-200 dark:border-slate-700 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between">
                            <span class="font-bold text-sm text-gray-900 dark:text-white">Notifikasi</span>
                            @php
                                $markAllUrl = match(auth()->user()->role ?? '') {
                                    'admin'  => '/admin/notifications/mark-all-read',
                                    'seller' => '/seller/notifications/mark-all-read',
                                    default  => '/buyer/notifications/mark-all-read',
                                };
                            @endphp
                            <a href="{{ $markAllUrl }}" class="text-xs text-blue-500 hover:text-blue-600 font-semibold transition-colors">Tandai semua dibaca</a>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 dark:divide-slate-700">
                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <!-- Admin Notifications -->
                                <a href="/admin/users" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors relative">
                                    @if($isUnread)<div class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full"></div>@endif
                                    <div class="w-8 h-8 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-user-plus class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Penjual baru terdaftar</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Gramedia Official mendaftar sebagai toko.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">10 menit yang lalu</p>
                                    </div>
                                </a>
                                <a href="/admin/orders" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors relative">
                                    @if($isUnread)<div class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full"></div>@endif
                                    <div class="w-8 h-8 rounded-full bg-green-50 dark:bg-green-900/30 text-green-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-shopping-cart class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Pesanan baru masuk</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Rizky Pratama membeli Atomic Habits.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">2 jam yang lalu</p>
                                    </div>
                                </a>
                                <a href="/admin/settings" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors relative">
                                    <div class="w-8 h-8 rounded-full bg-red-50 dark:bg-red-900/30 text-red-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-shield-alert class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Upaya login mencurigakan</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Percobaan login gagal dari IP 192.168.1.50.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">1 hari yang lalu</p>
                                    </div>
                                </a>
                            @elseif(auth()->check() && auth()->user()->role === 'seller')
                                <!-- Seller Notifications (sinkron dengan halaman notifikasi) -->
                                <a href="/seller/orders" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors relative">
                                    @if($isUnread)<div class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full"></div>@endif
                                    <div class="w-8 h-8 rounded-full bg-green-50 dark:bg-green-900/30 text-green-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-shopping-bag class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Buku Anda Terjual! 🎉</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Atomic Habits dipesan oleh Rizky Pratama.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">10 menit yang lalu</p>
                                    </div>
                                </a>
                                <a href="/seller/books" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors relative">
                                    @if($isUnread)<div class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full"></div>@endif
                                    <div class="w-8 h-8 rounded-full bg-yellow-50 dark:bg-yellow-900/30 text-yellow-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-alert-triangle class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Stok Buku Hampir Habis ⚠️</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Stok buku "Deep Work" hanya sisa 2 pcs.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">3 jam yang lalu</p>
                                    </div>
                                </a>
                                <a href="/seller/reviews" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors relative">
                                    @if($isUnread)<div class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full"></div>@endif
                                    <div class="w-8 h-8 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-star class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Ulasan Baru Diterima ★</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Siti Aminah memberi bintang 5 untuk "Sapiens".</p>
                                        <p class="text-[10px] text-gray-400 mt-1">5 jam yang lalu</p>
                                    </div>
                                </a>

                            @else
                                <!-- Buyer Notifications -->
                                <a href="/buyer/orders" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-truck class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Pesanan sedang dikirim</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Paket #BV-2024-012 diserahkan ke JNE.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">15 menit yang lalu</p>
                                    </div>
                                </a>
                                <a href="/buyer/orders" class="flex gap-3 p-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <div class="w-8 h-8 rounded-full bg-green-50 dark:bg-green-900/30 text-green-500 flex items-center justify-center flex-shrink-0">
                                        <x-lucide-check class="w-4 h-4" />
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Pembayaran berhasil</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Pembayaran untuk #BV-2024-012 diverifikasi.</p>
                                        <p class="text-[10px] text-gray-400 mt-1">2 jam yang lalu</p>
                                    </div>
                                </a>
                            @endif
                        </div>
                        <div class="px-4 py-3 bg-gray-50 dark:bg-slate-900/40 text-center border-t border-gray-100 dark:border-slate-700">
                            @php
                                $notifPageUrl = match(auth()->user()->role ?? '') {
                                    'admin'  => '/admin/notifications',
                                    'seller' => '/seller/notifications',
                                    default  => '/buyer/notifications',
                                };
                            @endphp
                            <a href="{{ $notifPageUrl }}" class="text-xs text-blue-500 hover:text-blue-600 font-bold transition-colors inline-flex items-center gap-1">
                                Lihat semua notifikasi <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dropdown User -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-400 to-orange-400 flex items-center justify-center text-white font-bold text-xs">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <x-lucide-chevron-down class="w-4 h-4 text-gray-500" />
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition
                        class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-gray-200 dark:border-slate-700 z-50 py-2">
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700">
                            <x-lucide-user class="w-4 h-4" />
                            Profil Saya
                        </a>
                        <a href="/" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700">
                            <x-lucide-home class="w-4 h-4" />
                            Ke Beranda
                        </a>
                        <hr class="my-1 border-gray-200 dark:border-slate-600">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                                <x-lucide-log-out class="w-4 h-4" />
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-700 dark:text-green-400 flex items-center gap-2">
                <x-lucide-check-circle class="w-5 h-5 flex-shrink-0" />
                {{ session('success') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
