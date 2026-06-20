@extends('layouts.dashboard')
@section('title', 'Kelola User - Admin BookVerse')
@section('page-title', 'Kelola User')
@section('page-subtitle', 'Manajemen pengguna platform BookVerse')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link active"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
    $statCards = [
        ['lucide-users',       $userCounts['total'],   'Total Pengguna',      'text-blue-500',   'border-blue-300'],
        ['lucide-shopping-bag',$userCounts['buyer'],   'Pembeli Terdaftar',   'text-green-500',  'border-green-300'],
        ['lucide-store',       $userCounts['seller'],  'Penjual Terdaftar',   'text-purple-500', 'border-purple-300'],
        ['lucide-ban',         $userCounts['blocked'], 'Akun Diblokir',       'text-red-500',    'border-red-300'],
    ];
    @endphp
    @foreach($statCards as [$icon, $count, $label, $textClass, $borderClass])
    <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border-l-4 {{ $borderClass }} shadow-sm flex items-center gap-3">
        <x-dynamic-component :component="$icon" class="w-6 h-6 {{ $textClass }} flex-shrink-0" />
        <div>
            <p class="text-2xl font-black text-gray-900 dark:text-white">{{ number_format($count) }}</p>
            <p class="text-xs text-gray-400">{{ $label }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Search & Filter --}}
<form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email..." class="form-input pl-9 text-sm w-64">
            <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        </div>
        <select name="role" class="form-input text-sm w-36" onchange="this.form.submit()">
            <option value="">Semua Peran</option>
            <option value="buyer"  {{ request('role') === 'buyer'  ? 'selected' : '' }}>Pembeli</option>
            <option value="seller" {{ request('role') === 'seller' ? 'selected' : '' }}>Penjual</option>
            <option value="admin"  {{ request('role') === 'admin'  ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit" class="btn-primary text-sm px-4 py-2">Cari</button>
        @if(request()->hasAny(['search','role']))
        <a href="{{ route('admin.users') }}" class="text-sm text-gray-500 hover:text-red-500 transition-colors self-center">Reset</a>
        @endif
    </div>
</form>

{{-- Users Table --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-900/30">
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Pengguna</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Email</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Peran</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Bergabung</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700">
                @forelse($users as $user)
                @php
                    $gradients = ['buyer'=>'from-blue-400 to-indigo-500','seller'=>'from-orange-400 to-red-500','admin'=>'from-purple-500 to-violet-600'];
                    $grad = $gradients[$user->role] ?? 'from-gray-400 to-gray-600';
                    $isBlocked = isset($user->blocked_at);
                @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br {{ $grad }} flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $user->name }}</p>
                                @if($user->role === 'seller' && $user->sellerProfile)
                                <p class="text-xs text-gray-400">{{ $user->sellerProfile->store_name }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-sm text-gray-600 dark:text-gray-400">{{ $user->email }}</td>
                    <td class="px-4 py-3.5">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $user->role === 'admin'  ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400' :
                               ($user->role === 'seller' ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400' :
                                'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400') }}">
                            {{ $user->role === 'admin' ? 'Admin' : ($user->role === 'seller' ? 'Penjual' : 'Pembeli') }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-500 dark:text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3.5">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $isBlocked ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' }}">
                            {{ $isBlocked ? '● Diblokir' : '● Aktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            {{-- Block/Unblock --}}
                            @if($user->role !== 'admin')
                            <form action="{{ route('admin.users.toggle-block', $user->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="w-7 h-7 rounded-lg {{ $isBlocked ? 'bg-green-50 dark:bg-green-900/20 text-green-500 hover:bg-green-100' : 'bg-red-50 dark:bg-red-900/20 text-red-500 hover:bg-red-100' }} flex items-center justify-center transition-colors"
                                    title="{{ $isBlocked ? 'Aktifkan' : 'Blokir' }}">
                                    @if($isBlocked)
                                        <x-lucide-unlock class="w-3.5 h-3.5" />
                                    @else
                                        <x-lucide-ban class="w-3.5 h-3.5" />
                                    @endif
                                </button>
                            </form>

                            {{-- Delete --}}
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan!')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-7 h-7 rounded-lg bg-gray-50 dark:bg-slate-700 text-gray-400 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition-colors"
                                    title="Hapus">
                                    <x-lucide-trash-2 class="w-3.5 h-3.5" />
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-gray-300 dark:text-slate-600 px-2">Admin</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-gray-500">
                        <x-lucide-users class="w-12 h-12 mx-auto mb-2 text-gray-300" />
                        <p>Tidak ada pengguna ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100 dark:border-slate-700">
        {{ $users->withQueryString()->links() }}
    </div>
</div>
@endsection
