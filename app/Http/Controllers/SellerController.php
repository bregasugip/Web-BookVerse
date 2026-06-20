<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\SellerProfile;
use App\Models\Review;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function dashboard()
    {
        $sellerId = Auth::id();
        $totalBooks = Book::where('seller_id', $sellerId)->count();
        $totalOrders = OrderItem::where('seller_id', $sellerId)->count();
        $totalRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->where('status', 'delivered');
            })->sum('subtotal');

        $recentOrders = OrderItem::with('order', 'book')
            ->where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact('totalBooks', 'totalOrders', 'totalRevenue', 'recentOrders'));
    }

    public function books()
    {
        $books = Book::with('category')
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('seller.books', compact('books'));
    }

    public function booksCreate()
    {
        $categories = Category::all();
        return view('seller.books_create', compact('categories'));
    }

    public function booksStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20|unique:books,isbn',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:'.(now()->year + 1),
            'pages' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Book::create([
            'seller_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'author' => $request->author,
            'isbn' => $request->isbn,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'pages' => $request->pages,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'is_active' => true,
        ]);

        return redirect()->route('seller.books')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function booksEdit($id)
    {
        $book = Book::where('seller_id', Auth::id())->findOrFail($id);
        $categories = Category::all();
        return view('seller.books_edit', compact('book', 'categories'));
    }

    public function booksUpdate(Request $request, $id)
    {
        $book = Book::where('seller_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20|unique:books,isbn,'.$book->id,
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:'.(now()->year + 1),
            'pages' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $book->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $book->id,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'pages' => $request->pages,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('seller.books')->with('success', 'Buku berhasil diperbarui!');
    }

    public function booksDestroy($id)
    {
        $book = Book::where('seller_id', Auth::id())->findOrFail($id);
        $book->delete();

        return redirect()->route('seller.books')->with('success', 'Buku berhasil dihapus!');
    }

    public function orders()
    {
        $sellerId = Auth::id();
        $orders = OrderItem::with('order', 'book')
            ->where('seller_id', $sellerId)
            ->latest()
            ->paginate(10);

        // Dummy data jika DB kosong
        $dummyOrders = null;
        if ($orders->isEmpty()) {
            $dummyOrders = collect([
                ['id' => 'BV-2026-001', 'buyer' => 'Rizky Pratama',    'book' => 'Atomic Habits',       'qty' => 2, 'subtotal' => 178000, 'date' => '18 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-002', 'buyer' => 'Siti Aminah',      'book' => 'Deep Work',           'qty' => 1, 'subtotal' => 184000, 'date' => '18 Jun 2026', 'status' => 'shipped'],
                ['id' => 'BV-2026-003', 'buyer' => 'Budi Santoso',     'book' => 'Sapiens',             'qty' => 1, 'subtotal' => 115000, 'date' => '17 Jun 2026', 'status' => 'processing'],
                ['id' => 'BV-2026-004', 'buyer' => 'Dewi Rahayu',      'book' => 'The Lean Startup',    'qty' => 1, 'subtotal' => 185000, 'date' => '17 Jun 2026', 'status' => 'processing'],
                ['id' => 'BV-2026-005', 'buyer' => 'Ahmad Fauzi',      'book' => 'Ikigai',              'qty' => 2, 'subtotal' => 158000, 'date' => '16 Jun 2026', 'status' => 'pending'],
                ['id' => 'BV-2026-006', 'buyer' => 'Lina Marlina',     'book' => 'Rich Dad Poor Dad',   'qty' => 1, 'subtotal' => 89000,  'date' => '16 Jun 2026', 'status' => 'pending'],
                ['id' => 'BV-2026-007', 'buyer' => 'Hendra Wijaya',    'book' => 'The Alchemist',       'qty' => 3, 'subtotal' => 237000, 'date' => '15 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-008', 'buyer' => 'Putri Handayani',  'book' => 'Atomic Habits',       'qty' => 1, 'subtotal' => 89000,  'date' => '14 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-009', 'buyer' => 'Fajar Nugroho',    'book' => 'Deep Work',           'qty' => 1, 'subtotal' => 184000, 'date' => '13 Jun 2026', 'status' => 'cancelled'],
                ['id' => 'BV-2026-010', 'buyer' => 'Maya Sari',        'book' => 'Sapiens',             'qty' => 2, 'subtotal' => 230000, 'date' => '12 Jun 2026', 'status' => 'delivered'],
            ]);
        }

        return view('seller.orders', compact('orders', 'dummyOrders'));
    }

    public function revenue()
    {
        $sellerId = Auth::id();
        $deliveredRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->where('status', 'delivered');
            })->sum('subtotal');

        $pendingRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->where('status', 'pending');
            })->sum('subtotal');

        $monthlyRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->where('status', 'delivered');
            })
            ->whereMonth('created_at', now()->month)
            ->sum('subtotal');

        $history = OrderItem::with('order', 'book')
            ->where('seller_id', $sellerId)
            ->latest()
            ->paginate(10);

        // Dummy data jika DB kosong
        $dummyHistory = null;
        if ($history->isEmpty()) {
            $deliveredRevenue = 12500000;
            $pendingRevenue   = 2470000;
            $monthlyRevenue   = 12500000;

            $dummyHistory = collect([
                ['id' => 'BV-2026-001', 'book' => 'Atomic Habits',    'price' => 89000,  'qty' => 2, 'subtotal' => 178000,  'date' => '18 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-002', 'book' => 'Deep Work',        'price' => 184000, 'qty' => 1, 'subtotal' => 184000,  'date' => '18 Jun 2026', 'status' => 'shipped'],
                ['id' => 'BV-2026-003', 'book' => 'Sapiens',          'price' => 115000, 'qty' => 1, 'subtotal' => 115000,  'date' => '17 Jun 2026', 'status' => 'processing'],
                ['id' => 'BV-2026-004', 'book' => 'The Lean Startup', 'price' => 185000, 'qty' => 1, 'subtotal' => 185000,  'date' => '17 Jun 2026', 'status' => 'processing'],
                ['id' => 'BV-2026-005', 'book' => 'Ikigai',           'price' => 79000,  'qty' => 2, 'subtotal' => 158000,  'date' => '16 Jun 2026', 'status' => 'pending'],
                ['id' => 'BV-2026-006', 'book' => 'Rich Dad Poor Dad','price' => 89000,  'qty' => 1, 'subtotal' => 89000,   'date' => '16 Jun 2026', 'status' => 'pending'],
                ['id' => 'BV-2026-007', 'book' => 'The Alchemist',    'price' => 79000,  'qty' => 3, 'subtotal' => 237000,  'date' => '15 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-008', 'book' => 'Atomic Habits',    'price' => 89000,  'qty' => 1, 'subtotal' => 89000,   'date' => '14 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-009', 'book' => 'Deep Work',        'price' => 184000, 'qty' => 1, 'subtotal' => 184000,  'date' => '13 Jun 2026', 'status' => 'cancelled'],
                ['id' => 'BV-2026-010', 'book' => 'Sapiens',          'price' => 115000, 'qty' => 2, 'subtotal' => 230000,  'date' => '12 Jun 2026', 'status' => 'delivered'],
            ]);
        }

        return view('seller.revenue', compact('deliveredRevenue', 'pendingRevenue', 'monthlyRevenue', 'history', 'dummyHistory'));
    }

    public function reviews()
    {
        $sellerId = Auth::id();
        $bookIds = Book::where('seller_id', $sellerId)->pluck('id');
        $reviews = Review::with('user', 'book')
            ->whereIn('book_id', $bookIds)
            ->latest()
            ->paginate(10);
        return view('seller.reviews', compact('reviews'));
    }

    public function profile()
    {
        $sellerProfile = Auth::user()->sellerProfile ?? new SellerProfile();
        return view('seller.profile', compact('sellerProfile'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();
        SellerProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'store_name' => $request->store_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'description' => $request->description,
            ]
        );

        return redirect()->back()->with('success', 'Profil toko berhasil diperbarui!');
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        // Dummy notifikasi sinkron dengan navbar jika DB kosong
        $dummyNotifications = null;
        if ($notifications->isEmpty()) {
            $dummyNotifications = collect([
                ['type' => 'sale',    'icon' => 'shopping-bag',    'color' => 'green',  'title' => 'Buku Anda Terjual! 🎉',          'message' => 'Atomic Habits dipesan oleh Rizky Pratama. Segera konfirmasi pesanan.',          'time' => '10 menit yang lalu', 'read' => false],
                ['type' => 'warning', 'icon' => 'alert-triangle',  'color' => 'yellow', 'title' => 'Stok Buku Hampir Habis ⚠️',      'message' => 'Stok buku "Deep Work" hanya tersisa 2 pcs. Segera tambah stok.',               'time' => '3 jam yang lalu',    'read' => false],
                ['type' => 'info',    'icon' => 'star',            'color' => 'amber',  'title' => 'Ulasan Baru Diterima ★',         'message' => 'Siti Aminah memberikan ulasan bintang 5 untuk buku "Sapiens".',                'time' => '5 jam yang lalu',    'read' => false],
                ['type' => 'sale',    'icon' => 'shopping-bag',    'color' => 'green',  'title' => 'Pesanan Baru Masuk',              'message' => 'Budi Santoso memesan 1 buku "Sapiens". Total Rp 115.000.',                     'time' => '8 jam yang lalu',    'read' => true],
                ['type' => 'info',    'icon' => 'truck',           'color' => 'blue',   'title' => 'Pengiriman Dikonfirmasi',         'message' => 'Pesanan #BV-2026-007 (The Alchemist) telah dikirim via JNE Express.',          'time' => '1 hari yang lalu',   'read' => true],
                ['type' => 'sale',    'icon' => 'check-circle',    'color' => 'green',  'title' => 'Pesanan Selesai',                 'message' => 'Pesanan #BV-2026-008 dari Putri Handayani telah berhasil diterima.',            'time' => '2 hari yang lalu',   'read' => true],
                ['type' => 'info',    'icon' => 'message-circle',  'color' => 'purple', 'title' => 'Pertanyaan dari Pembeli',         'message' => 'Ahmad Fauzi menanyakan: "Apakah buku Ikigai tersedia versi hardcover?"',       'time' => '2 hari yang lalu',   'read' => true],
                ['type' => 'system',  'icon' => 'settings',        'color' => 'slate',  'title' => 'Update Kebijakan Platform',       'message' => 'BookVerse memperbarui kebijakan pengiriman. Harap baca pembaruan terbaru.',      'time' => '3 hari yang lalu',   'read' => true],
                ['type' => 'sale',    'icon' => 'shopping-bag',    'color' => 'green',  'title' => 'Buku Anda Terjual!',              'message' => 'Maya Sari memesan 2 buku "Sapiens". Total Rp 230.000.',                        'time' => '4 hari yang lalu',   'read' => true],
                ['type' => 'warning', 'icon' => 'x-circle',        'color' => 'red',    'title' => 'Pesanan Dibatalkan',              'message' => 'Pesanan #BV-2026-009 dari Fajar Nugroho telah dibatalkan oleh pembeli.',        'time' => '5 hari yang lalu',   'read' => true],
            ]);

            if (session('seller_notifications_read')) {
                $dummyNotifications = $dummyNotifications->map(function($notif) {
                    $notif['read'] = true;
                    return $notif;
                });
            }
        }

        return view('seller.notifications', compact('notifications', 'dummyNotifications'));
    }
}

