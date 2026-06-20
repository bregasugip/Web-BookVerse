<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BuyerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $recentOrders = Order::where('user_id', $user->id)
            ->with('items.book')
            ->latest()
            ->take(5)
            ->get();

        $orderCounts = Order::where('user_id', $user->id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $wishlistCount = Wishlist::where('user_id', $user->id)->count();
        $reviewCount   = Review::where('user_id', $user->id)->count();
        $totalOrders   = Order::where('user_id', $user->id)->count();

        return view('buyer.dashboard', compact(
            'recentOrders', 'orderCounts', 'wishlistCount', 'reviewCount', 'totalOrders'
        ));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.book')
            ->latest()
            ->paginate(10);

        $orderCounts = Order::where('user_id', Auth::id())
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('buyer.orders', compact('orders', 'orderCounts'));
    }

    public function orderDetail($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.book.seller')
            ->findOrFail($id);

        return view('buyer.order-detail', compact('order'));
    }

    public function cancelOrder($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'paid'])
            ->findOrFail($id);

        // Restore stock
        foreach ($order->items as $item) {
            $item->book->increment('stock', $item->quantity);
        }

        $order->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()->route('buyer.orders')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function confirmDelivered($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('status', 'shipped')
            ->findOrFail($id);

        $order->update([
            'status'       => 'delivered',
            'delivered_at' => now(),
        ]);

        return redirect()->route('buyer.orders')
            ->with('success', 'Pesanan telah dikonfirmasi diterima. Terima kasih!');
    }

    public function wishlist()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('book.category')
            ->latest()
            ->paginate(12);

        return view('buyer.wishlist', compact('wishlists'));
    }

    public function addWishlist(Request $request)
    {
        $request->validate(['book_id' => 'required|exists:books,id']);

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
            ]);
        }

        return back()->with('success', 'Buku ditambahkan ke wishlist.');
    }

    public function removeWishlist($id)
    {
        Wishlist::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Buku dihapus dari wishlist.');
    }

    public function reviews()
    {
        $reviews = Review::where('user_id', Auth::id())
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('buyer.reviews', compact('reviews'));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'book_id'  => 'required|exists:books,id',
            'order_id' => 'required|exists:orders,id',
            'rating'   => 'required|integer|between:1,5',
            'review'   => 'nullable|string|max:1000',
        ]);

        // Verify buyer purchased this book in this order
        $order = Order::where('user_id', Auth::id())
            ->where('id', $request->order_id)
            ->where('status', 'delivered')
            ->firstOrFail();

        $hasPurchased = $order->items()->where('book_id', $request->book_id)->exists();
        if (!$hasPurchased) {
            return back()->with('error', 'Kamu hanya bisa mengulas buku yang telah dibeli.');
        }

        // Prevent duplicate reviews
        $alreadyReviewed = Review::where('user_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->where('order_id', $request->order_id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk buku ini.');
        }

        Review::create([
            'user_id'  => Auth::id(),
            'book_id'  => $request->book_id,
            'order_id' => $request->order_id,
            'rating'   => $request->rating,
            'review'   => $request->review,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }

    public function profile()
    {
        return view('buyer.profile');
    }

    public function addresses()
    {
        if (!session()->has('dummy_addresses')) {
            session(['dummy_addresses' => collect([
                ['id' => 1, 'label' => 'Rumah', 'name' => Auth::user()->name, 'phone' => '081234567890', 'address' => 'Jl. Kebon Jeruk No. 12, RT 01/RW 02, Jakarta Barat, 11530', 'is_primary' => true],
                ['id' => 2, 'label' => 'Kantor', 'name' => Auth::user()->name, 'phone' => '081234567890', 'address' => 'Gedung Sudirman Center Lt. 15, Jl. Jend. Sudirman, Jakarta Selatan, 12190', 'is_primary' => false],
            ])]);
        }
        $dummyAddresses = session('dummy_addresses');

        return view('buyer.addresses', compact('dummyAddresses'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'label'   => 'required|string|max:50',
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $addresses = session('dummy_addresses', collect());
        $newId = ($addresses->max('id') ?? 0) + 1;

        $addresses->push([
            'id'         => $newId,
            'label'      => $request->label,
            'name'       => $request->name,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'is_primary' => $addresses->isEmpty(),
        ]);

        session(['dummy_addresses' => $addresses]);
        return back()->with('success', 'Alamat baru berhasil ditambahkan.');
    }

    public function updateAddress(Request $request, $id)
    {
        $addresses = session('dummy_addresses', collect());
        $addresses = $addresses->map(function ($addr) use ($request, $id) {
            if ($addr['id'] == $id) {
                $addr['label']   = $request->label;
                $addr['name']    = $request->name;
                $addr['phone']   = $request->phone;
                $addr['address'] = $request->address;
            }
            return $addr;
        });
        session(['dummy_addresses' => $addresses]);

        return back()->with('success', 'Alamat berhasil diperbarui.');
    }

    public function makeAddressPrimary($id)
    {
        $addresses = session('dummy_addresses', collect());
        $addresses = $addresses->map(function ($addr) use ($id) {
            $addr['is_primary'] = ($addr['id'] == $id);
            return $addr;
        });
        session(['dummy_addresses' => $addresses]);

        return back()->with('success', 'Alamat utama berhasil diubah.');
    }

    public function deleteAddress($id)
    {
        $addresses = session('dummy_addresses', collect());
        $addresses = $addresses->filter(fn($addr) => $addr['id'] != $id)->values();
        session(['dummy_addresses' => $addresses]);

        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    public function notifications()
    {
        $dummyNotifications = collect([
            ['type' => 'info',  'icon' => 'truck',        'color' => 'blue',  'title' => 'Pesanan sedang dikirim',    'message' => 'Paket #BV-2024-012 diserahkan ke JNE.',           'time' => '15 menit yang lalu', 'read' => false],
            ['type' => 'sale',  'icon' => 'check-circle', 'color' => 'green', 'title' => 'Pembayaran berhasil',       'message' => 'Pembayaran untuk #BV-2024-012 diverifikasi.',     'time' => '2 jam yang lalu',    'read' => false],
            ['type' => 'info',  'icon' => 'package',      'color' => 'purple','title' => 'Pesanan Diproses',          'message' => 'Pesanan #BV-2024-011 sedang dikemas oleh toko.',  'time' => '1 hari yang lalu',   'read' => true],
            ['type' => 'sale',  'icon' => 'star',         'color' => 'amber', 'title' => 'Yuk beri ulasan!',          'message' => 'Kamu sudah menerima pesanan #BV-2024-010.',       'time' => '2 hari yang lalu',   'read' => true],
        ]);

        if (session('buyer_notifications_read')) {
            $dummyNotifications = $dummyNotifications->map(fn($n) => array_merge($n, ['read' => true]));
        }

        return view('buyer.notifications', compact('dummyNotifications'));
    }
}
