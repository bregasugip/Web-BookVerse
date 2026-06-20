<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\SellerProfile;
use App\Models\Review;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    // ─── DASHBOARD ───────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $sellerId = Auth::id();

        $totalBooks  = Book::where('seller_id', $sellerId)->count();
        $totalOrders = OrderItem::where('seller_id', $sellerId)->distinct('order_id')->count('order_id');

        $totalRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
            ->sum('subtotal');

        $pendingOrders = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', fn($q) => $q->whereIn('status', ['paid', 'processing']))
            ->distinct('order_id')->count('order_id');

        $lowStockBooks = Book::where('seller_id', $sellerId)
            ->where('stock', '<=', 5)->where('stock', '>', 0)->count();

        $recentOrders = OrderItem::with(['order.user', 'book'])
            ->where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'totalBooks', 'totalOrders', 'totalRevenue',
            'pendingOrders', 'lowStockBooks', 'recentOrders'
        ));
    }

    // ─── BOOK MANAGEMENT ─────────────────────────────────────────────────────────
    public function books()
    {
        $books = Book::with('category')
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('seller.books', compact('books'));
    }

    public function booksCreate()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('seller.books_create', compact('categories'));
    }

    public function booksStore(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'price'            => 'required|numeric|min:0',
            'stock'            => 'required|integer|min:0',
            'isbn'             => 'nullable|string|max:25|unique:books,isbn',
            'publisher'        => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . (now()->year + 1),
            'pages'            => 'nullable|integer|min:1',
            'description'      => 'nullable|string',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books', 'public');
        }

        Book::create([
            'seller_id'        => Auth::id(),
            'category_id'      => $request->category_id,
            'title'            => $request->title,
            'slug'             => Str::slug($request->title) . '-' . Str::random(6),
            'author'           => $request->author,
            'isbn'             => $request->isbn,
            'publisher'        => $request->publisher,
            'publication_year' => $request->publication_year,
            'pages'            => $request->pages,
            'description'      => $request->description,
            'price'            => $request->price,
            'stock'            => $request->stock,
            'image'            => $imagePath,
            'is_active'        => true,
        ]);

        return redirect()->route('seller.books')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function booksEdit($id)
    {
        $book       = Book::where('seller_id', Auth::id())->findOrFail($id);
        $categories = Category::active()->orderBy('name')->get();
        return view('seller.books_edit', compact('book', 'categories'));
    }

    public function booksUpdate(Request $request, $id)
    {
        $book = Book::where('seller_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'category_id'      => 'required|exists:categories,id',
            'price'            => 'required|numeric|min:0',
            'stock'            => 'required|integer|min:0',
            'isbn'             => 'nullable|string|max:25|unique:books,isbn,' . $book->id,
            'publisher'        => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . (now()->year + 1),
            'pages'            => 'nullable|integer|min:1',
            'description'      => 'nullable|string',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'category_id'      => $request->category_id,
            'title'            => $request->title,
            'slug'             => Str::slug($request->title) . '-' . $book->id,
            'author'           => $request->author,
            'isbn'             => $request->isbn,
            'publisher'        => $request->publisher,
            'publication_year' => $request->publication_year,
            'pages'            => $request->pages,
            'description'      => $request->description,
            'price'            => $request->price,
            'stock'            => $request->stock,
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('seller.books')->with('success', 'Buku berhasil diperbarui!');
    }

    public function booksDestroy($id)
    {
        $book = Book::where('seller_id', Auth::id())->findOrFail($id);

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }
        $book->delete();

        return redirect()->route('seller.books')->with('success', 'Buku berhasil dihapus!');
    }

    // ─── ORDER MANAGEMENT ────────────────────────────────────────────────────────
    public function orders(Request $request)
    {
        $sellerId = Auth::id();
        $query = OrderItem::with(['order.user', 'book'])
            ->where('seller_id', $sellerId);

        if ($request->filled('status')) {
            $query->whereHas('order', fn($q) => $q->where('status', $request->status));
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        $dummyOrders = null;
        if ($orders->isEmpty() && !$request->hasAny(['status'])) {
            $dummyOrders = collect([
                ['id' => 'BV-2026-001', 'buyer' => 'Rizky Pratama',   'book' => 'Atomic Habits',     'qty' => 2, 'subtotal' => 178000, 'date' => '18 Jun 2026', 'status' => 'delivered'],
                ['id' => 'BV-2026-002', 'buyer' => 'Siti Aminah',     'book' => 'Deep Work',         'qty' => 1, 'subtotal' => 184000, 'date' => '18 Jun 2026', 'status' => 'shipped'],
                ['id' => 'BV-2026-003', 'buyer' => 'Budi Santoso',    'book' => 'Sapiens',           'qty' => 1, 'subtotal' => 115000, 'date' => '17 Jun 2026', 'status' => 'processing'],
                ['id' => 'BV-2026-004', 'buyer' => 'Dewi Rahayu',     'book' => 'The Lean Startup',  'qty' => 1, 'subtotal' => 185000, 'date' => '17 Jun 2026', 'status' => 'processing'],
                ['id' => 'BV-2026-005', 'buyer' => 'Ahmad Fauzi',     'book' => 'Ikigai',            'qty' => 2, 'subtotal' => 158000, 'date' => '16 Jun 2026', 'status' => 'pending'],
                ['id' => 'BV-2026-006', 'buyer' => 'Hendra Wijaya',   'book' => 'The Alchemist',     'qty' => 3, 'subtotal' => 237000, 'date' => '15 Jun 2026', 'status' => 'delivered'],
            ]);
        }

        return view('seller.orders', compact('orders', 'dummyOrders'));
    }

    public function orderDetail($id)
    {
        $exists = OrderItem::where('seller_id', Auth::id())
            ->where('order_id', $id)->exists();

        if (!$exists) abort(403);

        $order = Order::with(['user', 'items.book'])->findOrFail($id);

        $sellerItems = OrderItem::with('book')
            ->where('seller_id', Auth::id())
            ->where('order_id', $id)
            ->get();

        return view('seller.order-detail', compact('order', 'sellerItems'));
    }

    public function shipOrder($id)
    {
        $exists = OrderItem::where('seller_id', Auth::id())
            ->where('order_id', $id)->exists();

        if (!$exists) abort(403);

        $order = Order::findOrFail($id);

        if (!in_array($order->status, ['paid', 'processing'])) {
            return back()->with('error', 'Pesanan tidak dapat dikirim pada status ini.');
        }

        $order->update(['status' => 'shipped', 'shipped_at' => now()]);

        return back()->with('success', 'Pesanan #' . $order->order_number . ' berhasil ditandai sebagai dikirim.');
    }

    // ─── REVENUE ─────────────────────────────────────────────────────────────────
    public function revenue()
    {
        $sellerId = Auth::id();

        $deliveredRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
            ->sum('subtotal');

        $pendingRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', fn($q) => $q->whereIn('status', ['pending', 'paid', 'processing']))
            ->sum('subtotal');

        $monthlyRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', fn($q) => $q->where('status', 'delivered')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year))
            ->sum('subtotal');

        $history = OrderItem::with(['order', 'book'])
            ->where('seller_id', $sellerId)
            ->latest()
            ->paginate(10);

        $dummyHistory = null;
        if ($history->isEmpty()) {
            $deliveredRevenue = 12500000;
            $pendingRevenue   = 2470000;
            $monthlyRevenue   = 12500000;
            $dummyHistory = collect([
                ['id'=>'BV-2026-001','book'=>'Atomic Habits',   'price'=>89000, 'qty'=>2,'subtotal'=>178000,'date'=>'18 Jun 2026','status'=>'delivered'],
                ['id'=>'BV-2026-002','book'=>'Deep Work',       'price'=>184000,'qty'=>1,'subtotal'=>184000,'date'=>'18 Jun 2026','status'=>'shipped'],
                ['id'=>'BV-2026-003','book'=>'Sapiens',         'price'=>115000,'qty'=>1,'subtotal'=>115000,'date'=>'17 Jun 2026','status'=>'processing'],
                ['id'=>'BV-2026-004','book'=>'The Lean Startup','price'=>185000,'qty'=>1,'subtotal'=>185000,'date'=>'17 Jun 2026','status'=>'processing'],
                ['id'=>'BV-2026-005','book'=>'Ikigai',          'price'=>79000, 'qty'=>2,'subtotal'=>158000,'date'=>'16 Jun 2026','status'=>'pending'],
                ['id'=>'BV-2026-006','book'=>'The Alchemist',   'price'=>79000, 'qty'=>3,'subtotal'=>237000,'date'=>'15 Jun 2026','status'=>'delivered'],
            ]);
        }

        return view('seller.revenue', compact('deliveredRevenue', 'pendingRevenue', 'monthlyRevenue', 'history', 'dummyHistory'));
    }

    // ─── REVIEWS ─────────────────────────────────────────────────────────────────
    public function reviews()
    {
        $bookIds = Book::where('seller_id', Auth::id())->pluck('id');
        $reviews = Review::with(['user', 'book'])
            ->whereIn('book_id', $bookIds)
            ->latest()
            ->paginate(15);

        return view('seller.reviews', compact('reviews'));
    }

    // ─── PROFILE ─────────────────────────────────────────────────────────────────
    public function profile()
    {
        $sellerProfile = Auth::user()->sellerProfile ?? new SellerProfile(['user_id' => Auth::id()]);
        return view('seller.profile', compact('sellerProfile'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'store_name'  => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'address'     => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        SellerProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'store_name'  => $request->store_name,
                'phone'       => $request->phone,
                'address'     => $request->address,
                'description' => $request->description,
            ]
        );

        return back()->with('success', 'Profil toko berhasil diperbarui!');
    }

    // ─── NOTIFICATIONS ───────────────────────────────────────────────────────────
    public function notifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()->paginate(15);

        $dummyNotifications = null;
        if ($notifications->isEmpty()) {
            $dummyNotifications = collect([
                ['icon'=>'shopping-bag', 'color'=>'green', 'title'=>'Buku Anda Terjual! 🎉',      'message'=>'Atomic Habits dipesan oleh Rizky Pratama.',        'time'=>'10 menit lalu', 'read'=>false],
                ['icon'=>'alert-triangle','color'=>'yellow','title'=>'Stok Hampir Habis ⚠️',       'message'=>'"Deep Work" hanya tersisa 2 pcs.',                 'time'=>'3 jam lalu',    'read'=>false],
                ['icon'=>'star',         'color'=>'amber', 'title'=>'Ulasan Baru Diterima ★',      'message'=>'Siti Aminah memberi bintang 5 untuk "Sapiens".',   'time'=>'5 jam lalu',    'read'=>false],
                ['icon'=>'truck',        'color'=>'blue',  'title'=>'Pengiriman Dikonfirmasi',      'message'=>'Pesanan #BV-2026-007 dikirim via JNE Express.',    'time'=>'1 hari lalu',   'read'=>true],
                ['icon'=>'check-circle', 'color'=>'green', 'title'=>'Pesanan Selesai',               'message'=>'Pesanan #BV-2026-008 telah diterima pembeli.',     'time'=>'2 hari lalu',   'read'=>true],
                ['icon'=>'x-circle',     'color'=>'red',   'title'=>'Pesanan Dibatalkan',            'message'=>'Pesanan #BV-2026-009 dibatalkan oleh pembeli.',    'time'=>'5 hari lalu',   'read'=>true],
            ]);

            if (session('seller_notifications_read')) {
                $dummyNotifications = $dummyNotifications->map(fn($n) => array_merge($n, ['read' => true]));
            }
        }

        return view('seller.notifications', compact('notifications', 'dummyNotifications'));
    }
}
