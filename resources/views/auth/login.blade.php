@extends('layouts.auth')
@section('title', 'Login - BookVerse')

@section('content')
<div class="w-full max-w-md">
    <!-- Logo -->
    <div class="text-center mb-8">
        <a href="/" class="inline-flex items-center gap-2">
            <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                <x-lucide-book-open class="w-6 h-6 text-white" />
            </div>
            <span class="text-2xl font-black text-gray-900 dark:text-white tracking-tight">Book<span class="text-red-500">Verse</span></span>
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-gray-100 dark:border-slate-700 p-8">
        <h1 class="text-2xl font-black text-gray-900 dark:text-white mb-2">Selamat Datang Kembali! 👋</h1>
        <p class="text-gray-500 dark:text-slate-400 text-sm mb-8">Silakan masuk ke akun Anda untuk melanjutkan.</p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                <div class="relative">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                        class="form-input pl-10" placeholder="nama@email.com">
                    <x-lucide-at-sign class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-red-500 hover:text-red-600 transition-colors">Lupa Password?</a>
                    @endif
                </div>
                <div class="relative" x-data="{ show: false }">
                    <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" 
                        class="form-input pl-10 pr-10" placeholder="••••••••">
                    <x-lucide-lock class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <x-lucide-eye x-show="!show" class="w-5 h-5" />
                        <x-lucide-eye-off x-show="show" style="display: none;" class="w-5 h-5" />
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-red-500 shadow-sm focus:ring-red-500 dark:bg-slate-900 dark:border-slate-700 dark:focus:ring-red-600 dark:focus:ring-offset-slate-800" name="remember">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
                Masuk
            </button>
        </form>

        <div class="mt-8 text-center text-sm text-gray-500 dark:text-slate-400">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-bold text-red-500 hover:text-red-600 transition-colors">Daftar sekarang</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        themeToggleLightIcon.classList.remove('hidden');
    } else {
        themeToggleDarkIcon.classList.remove('hidden');
    }

    var themeToggleBtn = document.getElementById('theme-toggle');

    themeToggleBtn.addEventListener('click', function() {
        themeToggleDarkIcon.classList.toggle('hidden');
        themeToggleLightIcon.classList.toggle('hidden');

        if (localStorage.getItem('color-theme')) {
            if (localStorage.getItem('color-theme') === 'light') {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            }
        } else {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        }
    });
</script>
@endpush
