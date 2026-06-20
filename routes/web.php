<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\BuyerController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC ROUTES ────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{slug}', [HomeController::class, 'show'])->name('katalog.show');
Route::get('/promo', fn() => view('promo'))->name('promo');

// ─── DASHBOARD REDIRECT ───────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    if (auth()->check()) {
        return match(auth()->user()->role) {
            'admin'  => redirect('/admin/dashboard'),
            'seller' => redirect('/seller/dashboard'),
            default  => redirect('/buyer/dashboard'),
        };
    }
    return redirect('/login');
})->middleware(['auth', 'verified'])->name('dashboard');

// ─── AUTHENTICATED SHARED ROUTES ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Breeze Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart (accessible by any logged in user)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
});

// ─── ADMIN ROUTES ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{id}', [AdminController::class, 'userShow'])->name('users.show');
    Route::patch('/users/{id}/toggle-block', [AdminController::class, 'toggleBlockUser'])->name('users.toggle-block');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.destroy');

    // Seller Verification
    Route::get('/sellers', [AdminController::class, 'sellers'])->name('sellers');
    Route::post('/sellers/{id}/approve', [AdminController::class, 'approveSeller'])->name('sellers.approve');
    Route::post('/sellers/{id}/reject', [AdminController::class, 'rejectSeller'])->name('sellers.reject');

    // Book Management
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::delete('/books/{id}', [AdminController::class, 'destroyBook'])->name('books.destroy');
    Route::patch('/books/{id}/toggle', [AdminController::class, 'toggleBook'])->name('books.toggle');

    // Category Management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('orders.show');
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');

    // Finance
    Route::get('/finance', [AdminController::class, 'finance'])->name('finance');

    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');

    // Notifications
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/mark-all-read', function () {
        session(['admin_notifications_read' => true]);
        return redirect('/admin/notifications')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});

// ─── SELLER ROUTES ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');

    // Book CRUD
    Route::get('/books', [SellerController::class, 'books'])->name('books');
    Route::get('/books/create', [SellerController::class, 'booksCreate'])->name('books.create');
    Route::post('/books', [SellerController::class, 'booksStore'])->name('books.store');
    Route::get('/books/{id}/edit', [SellerController::class, 'booksEdit'])->name('books.edit');
    Route::put('/books/{id}', [SellerController::class, 'booksUpdate'])->name('books.update');
    Route::delete('/books/{id}', [SellerController::class, 'booksDestroy'])->name('books.destroy');

    // Order Management
    Route::get('/orders', [SellerController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [SellerController::class, 'orderDetail'])->name('orders.show');
    Route::patch('/orders/{id}/ship', [SellerController::class, 'shipOrder'])->name('orders.ship');

    // Other Pages
    Route::get('/revenue', [SellerController::class, 'revenue'])->name('revenue');
    Route::get('/reviews', [SellerController::class, 'reviews'])->name('reviews');

    // Profile
    Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
    Route::post('/profile', [SellerController::class, 'profileUpdate'])->name('profile.update');

    // Notifications
    Route::get('/notifications', [SellerController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/mark-all-read', function () {
        session(['seller_notifications_read' => true]);
        return redirect('/seller/notifications')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});

// ─── BUYER ROUTES ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {

    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [BuyerController::class, 'profile'])->name('profile');

    // Orders
    Route::get('/orders', [BuyerController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [BuyerController::class, 'orderDetail'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [BuyerController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/{id}/confirm', [BuyerController::class, 'confirmDelivered'])->name('orders.confirm');

    // Reviews
    Route::get('/reviews', [BuyerController::class, 'reviews'])->name('reviews');
    Route::post('/reviews', [BuyerController::class, 'storeReview'])->name('reviews.store');

    // Wishlist
    Route::get('/wishlist', [BuyerController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/add', [BuyerController::class, 'addWishlist'])->name('wishlist.add');
    Route::delete('/wishlist/{id}', [BuyerController::class, 'removeWishlist'])->name('wishlist.remove');

    // Addresses
    Route::get('/addresses', [BuyerController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [BuyerController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/addresses/{id}', [BuyerController::class, 'updateAddress'])->name('addresses.update');
    Route::post('/addresses/{id}/primary', [BuyerController::class, 'makeAddressPrimary'])->name('addresses.primary');
    Route::delete('/addresses/{id}', [BuyerController::class, 'deleteAddress'])->name('addresses.delete');

    // Notifications
    Route::get('/notifications', [BuyerController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/mark-all-read', function () {
        session(['buyer_notifications_read' => true]);
        return redirect('/buyer/notifications')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    })->name('notifications.mark-all-read');
});

require __DIR__.'/auth.php';
