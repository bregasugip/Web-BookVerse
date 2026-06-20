@extends('layouts.dashboard')
@section('title', 'Alamat Pengiriman - BookVerse')
@section('page-title', 'Alamat Pengiriman')
@section('page-subtitle', 'Kelola alamat pengiriman untuk pesanan Anda.')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-home class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/buyer/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-bag class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Saya</span>
</a>
<a href="/buyer/wishlist" class="sidebar-link ">
    <span class="text-lg"><x-lucide-heart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Wishlist</span>
</a>
<a href="/buyer/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan Saya</span>
</a>
<a href="/buyer/addresses" class="sidebar-link active">
    <span class="text-lg"><x-lucide-map-pin class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Alamat Pengiriman</span>
</a>
@endsection

@section('content')
<div x-data="{ modalOpen: false, modalMode: 'add', currentAddress: { id: '', label: '', name: '', phone: '', address: '' } }">
    <div class="flex justify-end mb-4">
        <button @click="modalOpen = true; modalMode = 'add'; currentAddress = { id: '', label: '', name: '', phone: '', address: '' }" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 transition-colors">
            <x-lucide-plus class="w-4 h-4" />
            Tambah Alamat Baru
        </button>
    </div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($dummyAddresses as $address)
        <div class="bg-white dark:bg-slate-800 rounded-2xl border {{ $address['is_primary'] ? 'border-blue-500 dark:border-blue-500 shadow-blue-100 dark:shadow-none' : 'border-gray-200 dark:border-slate-700' }} shadow-sm p-6 relative">
            @if($address['is_primary'])
                <span class="absolute top-4 right-4 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-bold px-2 py-1 rounded-md">Utama</span>
            @endif
            
            <div class="flex items-center gap-2 mb-3">
                <span class="font-bold text-gray-900 dark:text-white">{{ $address['label'] }}</span>
            </div>
            
            <h4 class="font-bold text-gray-900 dark:text-white">{{ $address['name'] }}</h4>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">{{ $address['phone'] }}</p>
            <p class="text-sm text-gray-700 dark:text-slate-300 mt-3 leading-relaxed">
                {{ $address['address'] }}
            </p>
            
            <div class="mt-6 flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                <button @click="modalOpen = true; modalMode = 'edit'; currentAddress = {{ json_encode($address) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Edit</button>
                @if(!$address['is_primary'])
                    <span class="text-gray-300 dark:text-slate-600">|</span>
                    <form action="/buyer/addresses/{{ $address['id'] }}/primary" method="POST" class="inline m-0 p-0">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white">Jadikan Utama</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 p-12 text-center">
            <x-lucide-map class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-slate-600 opacity-50" />
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Belum Ada Alamat</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">Anda belum menambahkan alamat pengiriman apapun.</p>
        </div>
    @endforelse
</div>

    <!-- Modal Form Alamat -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity bg-slate-900/75 dark:bg-slate-900/90" @click="modalOpen = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-800 rounded-2xl shadow-xl sm:align-middle border border-gray-100 dark:border-slate-700">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="modalMode === 'add' ? 'Tambah Alamat Baru' : 'Edit Alamat'"></h3>
                    <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                        <x-lucide-x class="w-5 h-5" />
                    </button>
                </div>
                
                <form :action="modalMode === 'add' ? '/buyer/addresses' : '/buyer/addresses/' + currentAddress.id" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="modalMode === 'add' ? 'POST' : 'PUT'">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Label Alamat (cth: Rumah, Kantor)</label>
                            <input type="text" name="label" x-model="currentAddress.label" required class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Penerima</label>
                            <input type="text" name="name" x-model="currentAddress.name" required class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" x-model="currentAddress.phone" required class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat Lengkap</label>
                            <textarea name="address" x-model="currentAddress.address" required rows="3" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 dark:bg-slate-700 dark:text-gray-300 dark:border-slate-600 dark:hover:bg-slate-600">Batal</button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 shadow-sm transition-colors">Simpan Alamat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
