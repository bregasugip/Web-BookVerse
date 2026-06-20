<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Auth - BookVerse')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            /* Fallback styles in case Vite fails */
            :root { --primary: #E8533A; --primary-hover: #D04128; --bg-light: #F8FAFC; --bg-dark: #0F172A; }
            body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); color: #1E293B; }
            .dark body { background-color: var(--bg-dark); color: #F8FAFC; }
            .btn-primary { background: linear-gradient(135deg, #E8533A, #F97316); color: white; border-radius: 0.75rem; font-weight: 600; padding: 0.5rem 1.25rem; transition: all 0.3s; display: inline-flex; items-center; gap: 0.5rem; }
            .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(232, 83, 58, 0.4); }
            .form-input { width: 100%; border-radius: 0.75rem; border: 1px solid #E2E8F0; padding: 0.75rem 1rem; transition: all 0.2s; background: white; }
            .form-input:focus { border-color: #E8533A; box-shadow: 0 0 0 3px rgba(232, 83, 58, 0.2); outline: none; }
            .dark .form-input { background: #1E293B; border-color: #334155; color: white; }
            .dark .form-input:focus { border-color: #E8533A; }
        </style>
    @endif
    
    <script>
        // Init dark mode
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-slate-900 text-gray-900 dark:text-white antialiased min-h-screen flex items-center justify-center p-4">

    <!-- Dark Mode Toggle (Absolute) -->
    <button id="theme-toggle" type="button" class="absolute top-4 right-4 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-xl text-sm p-2.5">
        <x-lucide-moon id="theme-toggle-dark-icon" class="hidden w-5 h-5" />
        <x-lucide-sun id="theme-toggle-light-icon" class="hidden w-5 h-5" />
    </button>

    @yield('content')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    @stack('scripts')
</body>
</html>
