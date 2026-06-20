@extends('layouts.dashboard')
@section('title', 'Kelola Kategori - Admin BookVerse')
@section('page-title', 'Kelola Kategori')
@section('page-subtitle', 'Manajemen kategori buku')

@section('sidebar-links')
<a href="/admin/dashboard" class="sidebar-link"><span><x-lucide-pie-chart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/admin/users" class="sidebar-link"><span><x-lucide-users class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola User</span></a>
<a href="/admin/sellers" class="sidebar-link"><span><x-lucide-store class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Verifikasi Seller</span></a>
<a href="/admin/books" class="sidebar-link"><span><x-lucide-book-open class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Buku</span></a>
<a href="/admin/categories" class="sidebar-link active"><span><x-lucide-tags class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Kelola Kategori</span></a>
<a href="/admin/orders" class="sidebar-link"><span><x-lucide-shopping-cart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Semua Pesanan</span></a>
<a href="/admin/finance" class="sidebar-link"><span><x-lucide-circle-dollar-sign class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Laporan Keuangan</span></a>
<a href="/admin/settings" class="sidebar-link"><span><x-lucide-settings class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pengaturan</span></a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ===== FORM ADD / EDIT ===== --}}
    <div class="lg:col-span-1" x-data="{
        editMode: false,
        editId: null,
        form: { name: '', description: '', icon: '' },
        startEdit(id, name, desc, icon) {
            this.editMode = true; this.editId = id;
            this.form = { name, description: desc, icon };
        },
        resetForm() { this.editMode = false; this.editId = null; this.form = { name:'', description:'', icon:'' }; }
    }">
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm sticky top-20">
            <h3 class="font-bold text-gray-900 dark:text-white mb-5 flex items-center gap-2">
                <span x-show="editMode" style="display:none"><x-lucide-edit class="w-4 h-4 inline" /> Edit Kategori</span>
                <span x-show="!editMode">+ Tambah Kategori Baru</span>
            </h3>

            {{-- ADD FORM --}}
            <form x-show="!editMode" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="cth. Novel, Teknologi..." class="form-input text-sm" required value="{{ old('name') }}">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Ikon Emoji</label>
                    <input type="text" name="icon" placeholder="📚" class="form-input text-sm text-2xl" maxlength="4" value="{{ old('icon') }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3" placeholder="Deskripsi singkat..." class="form-input text-sm resize-none w-full">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn-primary w-full text-sm py-2.5">+ Tambah Kategori</button>
            </form>

            {{-- EDIT FORM --}}
            <template x-for="cat in []" :key="cat"><!-- alpine placeholder --></template>
            <div x-show="editMode" style="display:none" class="space-y-4">
                <form :action="'/admin/categories/' + editId + '?_method=PUT'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Nama Kategori</label>
                        <input type="text" name="name" x-model="form.name" class="form-input text-sm" required>
                    </div>
                    <div class="mt-3">
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Ikon Emoji</label>
                        <input type="text" name="icon" x-model="form.icon" class="form-input text-sm text-2xl" maxlength="4">
                    </div>
                    <div class="mt-3">
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" x-model="form.description" class="form-input text-sm resize-none w-full"></textarea>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <button type="submit" class="btn-primary flex-1 text-sm py-2.5">Simpan Perubahan</button>
                        <button type="button" @click="resetForm()" class="border border-gray-200 dark:border-slate-600 text-gray-600 dark:text-gray-400 text-sm px-4 py-2.5 rounded-lg hover:bg-gray-50 transition-colors">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== CATEGORY LIST ===== --}}
    <div class="lg:col-span-2" x-data="categoryData()">
        <div class="space-y-3">
            @forelse($categories as $category)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-4 hover:shadow-md transition-all">
                <div class="flex items-center gap-4">
                    {{-- Icon --}}
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0 bg-red-50 dark:bg-red-900/10 border border-red-100 dark:border-red-800">
                        {!! $category->icon ?? '📚' !!}
                    </div>
                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $category->name }}</h4>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $category->is_active ? 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' : 'bg-gray-100 dark:bg-slate-700 text-gray-400' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3 mt-0.5">
                            <span class="text-xs text-gray-400">/{{ $category->slug }}</span>
                            <span class="text-xs text-gray-500 dark:text-slate-400">{{ $category->books_count }} buku</span>
                        </div>
                        @if($category->description)
                        <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $category->description }}</p>
                        @endif
                    </div>
                    {{-- Actions --}}
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button
                            @click="$dispatch('start-edit', {
                                id: {{ $category->id }},
                                name: '{{ addslashes($category->name) }}',
                                desc: '{{ addslashes($category->description ?? '') }}',
                                icon: '{{ $category->icon ?? '' }}'
                            })"
                            class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors"
                            title="Edit">
                            <x-lucide-edit class="w-3.5 h-3.5" />
                        </button>
                        @if($category->books_count === 0)
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                              onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-400 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus">
                                <x-lucide-trash-2 class="w-3.5 h-3.5" />
                            </button>
                        </form>
                        @else
                        <div class="w-8 h-8 rounded-lg bg-gray-50 dark:bg-slate-700 text-gray-300 flex items-center justify-center" title="Tidak bisa dihapus (ada {{ $category->books_count }} buku)">
                            <x-lucide-trash-2 class="w-3.5 h-3.5" />
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-10 text-center border border-gray-100 dark:border-slate-700">
                <x-lucide-tags class="w-12 h-12 mx-auto text-gray-300 mb-3" />
                <p class="text-gray-500">Belum ada kategori. Tambahkan kategori pertama!</p>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $categories->links() }}</div>
    </div>
</div>

@push('scripts')
<script>
    function categoryData() {
        return {};
    }
    // Listen for edit event from category buttons
    document.addEventListener('start-edit', (e) => {
        // Find Alpine component on the sidebar div
        const sidebarDiv = document.querySelector('[x-data]');
        if (sidebarDiv && sidebarDiv._x_dataStack) {
            const comp = sidebarDiv._x_dataStack[0];
            comp.startEdit(e.detail.id, e.detail.name, e.detail.desc, e.detail.icon);
        }
    });
</script>
@endpush

@endsection
