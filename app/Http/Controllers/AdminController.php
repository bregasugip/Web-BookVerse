<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Order;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ─── DASHBOARD ───────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $totalUsers   = User::where('role', 'buyer')->count();
        $totalSellers = User::where('role', 'seller')->count();
        $totalBooks   = Book::count();
        $totalOrders  = Order::count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total');

        $orderStats = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalSellers', 'totalBooks',
            'totalOrders', 'totalRevenue', 'orderStats', 'recentOrders'
        ));
    }

    // ─── USER MANAGEMENT ─────────────────────────────────────────────────────────
    public function users(Request $request)
    {
        $query = User::with('sellerProfile')->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }

        $users = $query->paginate(15)->withQueryString();

        $userCounts = [
            'total'   => User::count(),
            'buyer'   => User::where('role', 'buyer')->count(),
            'seller'  => User::where('role', 'seller')->count(),
            'blocked' => User::whereNotNull('blocked_at')->count(),
        ];

        return view('admin.users', compact('users', 'userCounts'));
    }

    public function userShow($id)
    {
        $user = User::with('sellerProfile', 'orders', 'books')->findOrFail($id);
        return view('admin.user-show', compact('user'));
    }

    public function toggleBlockUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->blocked_at !== null) {
            $user->update(['blocked_at' => null]);
            $msg = 'Pengguna berhasil dibuka blokirnya.';
        } else {
            $user->update(['blocked_at' => now()]);
            $msg = 'Pengguna berhasil diblokir.';
        }

        return back()->with('success', $msg);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak dapat menghapus akun admin.');
        }
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // ─── SELLER VERIFICATION ──────────────────────────────────────────────────────
    public function sellers(Request $request)
    {
        $status = $request->get('status', 'pending');

        $sellers = User::where('role', 'seller')
            ->with('sellerProfile')
            ->whereHas('sellerProfile', fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $counts = [
            'pending'  => SellerProfile::where('status', 'pending')->count(),
            'approved' => SellerProfile::where('status', 'approved')->count(),
            'rejected' => SellerProfile::where('status', 'rejected')->count(),
        ];

        return view('admin.sellers', compact('sellers', 'status', 'counts'));
    }

    public function approveSeller($id)
    {
        $profile = SellerProfile::where('user_id', $id)->firstOrFail();
        $profile->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Seller berhasil disetujui.');
    }

    public function rejectSeller($id)
    {
        $profile = SellerProfile::where('user_id', $id)->firstOrFail();
        $profile->update(['status' => 'rejected']);

        return back()->with('success', 'Seller berhasil ditolak.');
    }

    // ─── BOOK MANAGEMENT ─────────────────────────────────────────────────────────
    public function books(Request $request)
    {
        $query = Book::with('category', 'seller')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('title', 'like', "%$s%")->orWhere('author', 'like', "%$s%"));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            match($request->status) {
                'active'       => $query->where('is_active', true)->where('stock', '>', 0),
                'inactive'     => $query->where('is_active', false),
                'out_of_stock' => $query->where('stock', 0),
                default        => null,
            };
        }

        $books      = $query->paginate(15)->withQueryString();
        $categories = Category::active()->get();

        return view('admin.books', compact('books', 'categories'));
    }

    public function destroyBook($id)
    {
        Book::findOrFail($id)->delete();
        return back()->with('success', 'Buku berhasil dihapus.');
    }

    public function toggleBook($id)
    {
        $book = Book::findOrFail($id);
        $book->update(['is_active' => !$book->is_active]);
        $msg = $book->is_active ? 'Buku diaktifkan.' : 'Buku dinonaktifkan.';
        return back()->with('success', $msg);
    }

    // ─── CATEGORY MANAGEMENT ─────────────────────────────────────────────────────
    public function categories()
    {
        $categories = Category::withCount('books')->orderBy('name')->paginate(20);
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:10',
        ]);

        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'icon'        => $request->icon,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:10',
        ]);

        $category->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'icon'        => $request->icon,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory($id)
    {
        $category = Category::withCount('books')->findOrFail($id);
        if ($category->books_count > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki buku.');
        }
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    // ─── ORDER MANAGEMENT ────────────────────────────────────────────────────────
    public function orders(Request $request)
    {
        $query = Order::with('user', 'items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('order_number', 'like', "%$s%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$s%"))
            );
        }

        $orders = $query->paginate(15)->withQueryString();

        $orderStats = [
            'total'      => Order::count(),
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'delivered'  => Order::where('status', 'delivered')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders', compact('orders', 'orderStats'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('user', 'items.book.seller', 'payment')->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,paid,processing,shipped,delivered,cancelled']);
        $order = Order::findOrFail($id);

        $data = ['status' => $request->status];
        if ($request->status === 'shipped') {
            $data['shipped_at'] = now();
        } elseif ($request->status === 'delivered') {
            $data['delivered_at'] = now();
        } elseif ($request->status === 'cancelled') {
            $data['cancelled_at'] = now();
            // Restore stock on cancellation
            foreach ($order->items as $item) {
                $item->book->increment('stock', $item->quantity);
            }
        }
        $order->update($data);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // ─── FINANCE ─────────────────────────────────────────────────────────────────
    public function finance()
    {
        $totalRevenue   = Order::where('status', 'delivered')->sum('total');
        $monthlyRevenue = Order::where('status', 'delivered')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $revenueByMonth = Order::where('status', 'delivered')
            ->whereYear('created_at', now()->year)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total) as revenue'))
            ->groupBy('month')
            ->pluck('revenue', 'month');

        return view('admin.finance', compact('totalRevenue', 'monthlyRevenue', 'revenueByMonth'));
    }

    // ─── SETTINGS ────────────────────────────────────────────────────────────────
    public function settings()
    {
        return view('admin.settings');
    }

    public function settingsUpdate(Request $request)
    {
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }

    // ─── NOTIFICATIONS ───────────────────────────────────────────────────────────
    public function notifications()
    {
        $pendingSellers = SellerProfile::where('status', 'pending')->count();
        $pendingOrders  = Order::where('status', 'pending')->count();

        $dummyNotifications = collect([
            ['type' => 'info',    'icon' => 'user-plus',     'color' => 'blue',  'title' => 'Penjual Baru Terdaftar',    'message' => 'Gramedia Official mendaftar sebagai toko baru.',                'time' => '10 menit yang lalu', 'read' => false],
            ['type' => 'sale',    'icon' => 'shopping-cart', 'color' => 'green', 'title' => 'Pesanan Baru Masuk',         'message' => 'Rizky Pratama membeli Atomic Habits. Total Rp 89.000.',        'time' => '2 jam yang lalu',    'read' => false],
            ['type' => 'warning', 'icon' => 'shield-alert',  'color' => 'red',   'title' => 'Upaya Login Mencurigakan',  'message' => 'Percobaan login gagal dari IP 192.168.1.50.',                  'time' => '1 hari yang lalu',   'read' => true],
            ['type' => 'info',    'icon' => 'settings',      'color' => 'slate', 'title' => 'Sistem Berjalan Normal',    'message' => 'Semua layanan platform beroperasi dengan baik.',               'time' => '2 hari yang lalu',   'read' => true],
        ]);

        if (session('admin_notifications_read')) {
            $dummyNotifications = $dummyNotifications->map(fn($n) => array_merge($n, ['read' => true]));
        }

        return view('admin.notifications', compact('dummyNotifications', 'pendingSellers', 'pendingOrders'));
    }
}
