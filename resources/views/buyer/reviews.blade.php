@extends('layouts.dashboard')
@section('title', 'Ulasan Saya - BookVerse')
@section('page-title', 'Ulasan Saya')
@section('page-subtitle', 'Ulasan yang telah kamu berikan')

@section('sidebar-links')
<a href="/buyer/dashboard" class="sidebar-link"><span><x-lucide-home class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Dashboard</span></a>
<a href="/buyer/orders" class="sidebar-link"><span><x-lucide-shopping-bag class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Pesanan Saya</span></a>
<a href="/buyer/wishlist" class="sidebar-link"><span><x-lucide-heart class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Wishlist</span></a>
<a href="/buyer/reviews" class="sidebar-link active"><span><x-lucide-star class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Ulasan Saya</span></a>
<a href="/buyer/addresses" class="sidebar-link"><span><x-lucide-map-pin class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Alamat</span></a>
<a href="/buyer/profile" class="sidebar-link"><span><x-lucide-user class="w-5 h-5 inline-block" /></span><span x-show="sidebarOpen" x-transition>Profil</span></a>
@endsection

@section('content')

{{-- Pending Review Form (when coming from order page) --}}
@if(request('order_id'))
@php
    $pendingOrder = \App\Models\Order::where('user_id', auth()->id())
        ->where('id', request('order_id'))
        ->where('status', 'delivered')
        ->with('items.book')
        ->first();
@endphp
@if($pendingOrder)
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6 mb-6">
    <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
        <x-lucide-star class="w-5 h-5 text-yellow-500" /> Berikan Ulasan — Pesanan {{ $pendingOrder->order_number }}
    </h3>
    @foreach($pendingOrder->items as $item)
    @if($item->book)
    <div class="mb-6 p-4 bg-gray-50 dark:bg-slate-900/40 rounded-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-13 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex-shrink-0 flex items-center justify-center overflow-hidden">
                @if($item->book->image)
                    <img src="{{ asset('storage/' . $item->book->image) }}" class="w-full h-full object-cover" alt="">
                @else
                    <p class="text-white text-[9px] text-center px-0.5">{{ Str::limit($item->book->title, 8) }}</p>
                @endif
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $item->book->title }}</p>
                <p class="text-xs text-gray-400">{{ $item->book->author }}</p>
            </div>
        </div>
        <form action="{{ route('buyer.reviews.store') }}" method="POST">
            @csrf
            <input type="hidden" name="book_id" value="{{ $item->book->id }}">
            <input type="hidden" name="order_id" value="{{ $pendingOrder->id }}">
            {{-- Star Rating --}}
            <div class="mb-3" x-data="{ rating: 5 }">
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">Rating</label>
                <div class="flex gap-1">
                    @for($s = 1; $s <= 5; $s++)
                    <button type="button" @click="rating = {{ $s }}" class="text-2xl transition-transform hover:scale-110 focus:outline-none"
                        :class="rating >= {{ $s }} ? 'text-yellow-400' : 'text-gray-300'">★</button>
                    @endfor
                </div>
                <input type="hidden" name="rating" :value="rating">
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1.5">Ulasan (opsional)</label>
                <textarea name="review" rows="3" placeholder="Bagikan pengalamanmu membaca buku ini..."
                    class="form-input text-sm resize-none w-full"></textarea>
            </div>
            <button type="submit" class="btn-primary text-sm px-5 py-2">Kirim Ulasan</button>
        </form>
    </div>
    @endif
    @endforeach
</div>
@endif
@endif

{{-- Reviews List --}}
@if($reviews->isEmpty())
<div class="bg-white dark:bg-slate-800 rounded-2xl p-14 text-center border border-gray-100 dark:border-slate-700">
    <x-lucide-star class="w-16 h-16 mx-auto text-gray-300 mb-4" />
    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Belum ada ulasan</h3>
    <p class="text-gray-500 mb-6">Beli dan terima buku, lalu berikan ulasanmu!</p>
    <a href="{{ route('buyer.orders') }}" class="btn-primary px-8 py-3">Lihat Pesanan</a>
</div>
@else
<div class="space-y-4">
    @foreach($reviews as $review)
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-5 flex gap-4">
        {{-- Book Cover --}}
        <div class="w-14 h-18 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex-shrink-0 flex items-center justify-center overflow-hidden shadow-md">
            @if($review->book?->image)
                <img src="{{ asset('storage/' . $review->book->image) }}" class="w-full h-full object-cover" alt="">
            @else
                <p class="text-white text-[9px] text-center px-1 leading-tight">{{ Str::limit($review->book?->title ?? '?', 8) }}</p>
            @endif
        </div>
        {{-- Content --}}
        <div class="flex-1">
            <p class="font-bold text-gray-900 dark:text-white text-sm">{{ $review->book?->title ?? 'Buku tidak tersedia' }}</p>
            <p class="text-xs text-gray-400 mb-2">{{ $review->book?->author }}</p>
            {{-- Stars --}}
            <div class="flex gap-0.5 mb-2">
                @for($s = 1; $s <= 5; $s++)
                    <span class="text-lg {{ $s <= $review->rating ? 'text-yellow-400' : 'text-gray-200 dark:text-slate-600' }}">★</span>
                @endfor
                <span class="text-xs text-gray-400 ml-1 self-center">{{ $review->rating }}/5</span>
            </div>
            @if($review->review)
            <p class="text-sm text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-slate-900/40 rounded-lg p-3 italic">"{{ $review->review }}"</p>
            @endif
            <p class="text-xs text-gray-400 mt-2">{{ $review->created_at->format('d M Y') }}</p>
        </div>
    </div>
    @endforeach
    <div class="mt-4">{{ $reviews->links() }}</div>
</div>
@endif

@endsection
