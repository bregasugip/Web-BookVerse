<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{slug}', [HomeController::class, 'show'])->name('katalog.show');
Route::get('/promo', function () {
    return view('promo');
})->name('promo');

Route::get('/dashboard', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') return redirect('/admin/dashboard');
        if (auth()->user()->role === 'seller') return redirect('/seller/dashboard');
        return redirect('/buyer/dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::middleware('auth')->group(function () {
    // Profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
});

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\BuyerController;

// Rute khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/finance', [AdminController::class, 'finance'])->name('finance');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/mark-all-read', function() {
        session(['admin_notifications_read' => true]);
        return redirect('/admin/notifications')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});

// Rute khusus Seller
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [SellerController::class, 'books'])->name('books');
    Route::get('/books/create', [SellerController::class, 'booksCreate'])->name('books.create');
    Route::post('/books', [SellerController::class, 'booksStore'])->name('books.store');
    Route::get('/books/{id}/edit', [SellerController::class, 'booksEdit'])->name('books.edit');
    Route::put('/books/{id}', [SellerController::class, 'booksUpdate'])->name('books.update');
    Route::delete('/books/{id}', [SellerController::class, 'booksDestroy'])->name('books.destroy');
    Route::get('/orders', [SellerController::class, 'orders'])->name('orders');
    Route::get('/revenue', [SellerController::class, 'revenue'])->name('revenue');
    Route::get('/reviews', [SellerController::class, 'reviews'])->name('reviews');
    Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
    Route::post('/profile', [SellerController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/notifications', [SellerController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/mark-all-read', function() {
        session(['seller_notifications_read' => true]);
        return redirect('/seller/notifications')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});

// Rute khusus Buyer
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [BuyerController::class, 'orders'])->name('orders');
    Route::get('/wishlist', [BuyerController::class, 'wishlist'])->name('wishlist');
    Route::get('/reviews', [BuyerController::class, 'reviews'])->name('reviews');
    Route::get('/addresses', [BuyerController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [BuyerController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/addresses/{id}', [BuyerController::class, 'updateAddress'])->name('addresses.update');
    Route::post('/addresses/{id}/primary', [BuyerController::class, 'makeAddressPrimary'])->name('addresses.primary');
    Route::get('/notifications', [BuyerController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/mark-all-read', function() {
        session(['buyer_notifications_read' => true]);
        return redirect('/buyer/notifications')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});

require __DIR__.'/auth.php';
