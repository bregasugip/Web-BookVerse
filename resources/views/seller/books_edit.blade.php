@extends('layouts.dashboard')
@section('title', 'Edit Buku - Seller BookVerse')
@section('page-title', 'Edit Buku')
@section('page-subtitle', 'Perbarui detail produk buku Anda')

@section('sidebar-links')
<a href="/seller/dashboard" class="sidebar-link ">
    <span class="text-lg"><x-lucide-pie-chart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Dashboard</span>
</a>
<a href="/seller/books" class="sidebar-link active">
    <span class="text-lg"><x-lucide-book-open class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Kelola Buku</span>
</a>
<a href="/seller/orders" class="sidebar-link ">
    <span class="text-lg"><x-lucide-shopping-cart class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pesanan Masuk</span>
</a>
<a href="/seller/revenue" class="sidebar-link ">
    <span class="text-lg"><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Pendapatan</span>
</a>
<a href="/seller/reviews" class="sidebar-link ">
    <span class="text-lg"><x-lucide-star class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Ulasan</span>
</a>
<a href="/seller/profile" class="sidebar-link ">
    <span class="text-lg"><x-lucide-store class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Profil Toko</span>
</a>
<a href="/seller/notifications" class="sidebar-link ">
    <span class="text-lg"><x-lucide-bell class="w-5 h-5 inline-block text-current" /></span>
    <span x-show="sidebarOpen" x-transition>Notifikasi</span>
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-700 pb-5 mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Form Edit Buku</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400">Ubah informasi produk "{{ $book->title }}" Anda.</p>
            </div>
            <a href="{{ route('seller.books') }}" class="text-gray-500 hover:text-gray-700 text-xs font-semibold flex items-center gap-1">
                <x-lucide-arrow-left class="w-4 h-4" /> Kembali
            </a>
        </div>

        <form action="{{ route('seller.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('put')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Judul Buku <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" required 
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Penulis / Pengarang <span class="text-red-500">*</span></label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required 
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('author')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required 
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Harga (Rupiah) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', (int)$book->price) }}" required min="0"
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Stok Buku <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" required min="0"
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('stock')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('isbn')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Penerbit</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('publisher')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Tahun Terbit</label>
                    <input type="number" name="publication_year" value="{{ old('publication_year', $book->publication_year) }}" min="1900" max="{{ now()->year + 1 }}"
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('publication_year')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Jumlah Halaman</label>
                    <input type="number" name="pages" value="{{ old('pages', $book->pages) }}" min="1"
                        class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">
                    @error('pages')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Deskripsi / Sinopsis Buku</label>
                <textarea name="description" rows="5"
                    class="form-input text-sm w-full rounded-xl border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Image Upload --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 mb-1.5">Foto Cover Buku</label>
                <div class="border-2 border-dashed border-gray-200 dark:border-slate-600 rounded-xl p-6 text-center hover:border-red-400 transition-colors"
                     x-data="{ preview: '{{ $book->image ? asset('storage/' . $book->image) : '' }}' }"
                     @dragover.prevent
                     @drop.prevent="const f=event.dataTransfer.files[0]; if(f){const r=new FileReader();r.onload=e=>preview=e.target.result;r.readAsDataURL(f); $refs.imgInput.files=event.dataTransfer.files;}">
                    <input type="file" name="image" accept="image/*" class="hidden" id="imageInputEdit" x-ref="imgInput"
                           @change="const f=$event.target.files[0]; if(f){const r=new FileReader();r.onload=e=>preview=e.target.result;r.readAsDataURL(f);}">
                    <div x-show="!preview">
                        <x-lucide-image class="w-10 h-10 mx-auto text-gray-300 mb-2" />
                        <p class="text-sm text-gray-500">Drag & drop atau <label for="imageInputEdit" class="text-red-500 cursor-pointer hover:text-red-600 font-semibold">pilih file</label></p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — Maks. 2MB · Kosongkan jika tidak ingin mengubah gambar</p>
                    </div>
                    <div x-show="preview" class="flex flex-col items-center gap-3">
                        <img :src="preview" class="h-32 object-contain rounded-lg shadow-md">
                        <div class="flex gap-3">
                            <label for="imageInputEdit" class="text-xs text-blue-500 hover:text-blue-600 font-semibold cursor-pointer">Ganti gambar</label>
                            <button type="button" @click="preview=null; $refs.imgInput.value=''" class="text-xs text-red-500 hover:text-red-600 font-semibold">× Hapus gambar</button>
                        </div>
                    </div>
                </div>
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="border-t border-gray-100 dark:border-slate-700 pt-5 flex justify-end gap-3">
                <a href="{{ route('seller.books') }}" class="btn-outline-primary text-sm px-5 py-2.5 rounded-xl font-bold">Batal</a>
                <button type="submit" class="btn-primary text-sm px-5 py-2.5 rounded-xl font-bold shadow-md hover:shadow-lg">
                    <x-lucide-save class="w-4 h-4 inline-block text-current mr-1.5" /> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
