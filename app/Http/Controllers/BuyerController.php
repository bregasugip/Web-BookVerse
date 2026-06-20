<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function dashboard()
    {
        $recentOrders = Order::where('user_id', Auth::id())
            ->with('items.book')
            ->latest()
            ->take(5)
            ->get();
            
        return view('buyer.dashboard', compact('recentOrders'));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('buyer.orders', compact('orders'));
    }

    public function wishlist()
    {
        // Data dummy untuk presentasi
        $dummyWishlist = collect([
            ['id' => 1, 'title' => 'The Pragmatic Programmer', 'author' => 'David Thomas', 'price' => 250000, 'image' => null, 'stock' => 10],
            ['id' => 2, 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'price' => 300000, 'image' => null, 'stock' => 5],
        ]);
        return view('buyer.wishlist', compact('dummyWishlist'));
    }

    public function reviews()
    {
        // Data dummy ulasan
        $dummyReviews = collect([
            ['id' => 1, 'book' => 'The Pragmatic Programmer', 'rating' => 5, 'comment' => 'Buku yang sangat bagus untuk programmer pemula maupun berpengalaman.', 'date' => '15 Jun 2026'],
            ['id' => 2, 'book' => 'Clean Code', 'rating' => 4, 'comment' => 'Materi sangat berbobot, tapi bahasanya agak kaku di beberapa bab.', 'date' => '10 Jun 2026'],
        ]);
        return view('buyer.reviews', compact('dummyReviews'));
    }

    public function addresses()
    {
        // Data dummy alamat
        $dummyAddresses = collect([
            ['id' => 1, 'label' => 'Rumah', 'name' => 'Haidar Parras', 'phone' => '081234567890', 'address' => 'Jl. Kebon Jeruk No. 12, RT 01/RW 02, Jakarta Barat, 11530', 'is_primary' => true],
            ['id' => 2, 'label' => 'Kantor', 'name' => 'Haidar Parras', 'phone' => '081234567890', 'address' => 'Gedung Sudirman Center Lt. 15, Jl. Jend. Sudirman, Jakarta Selatan, 12190', 'is_primary' => false],
        ]);
        return view('buyer.addresses', compact('dummyAddresses'));
    }

    public function storeAddress(Request $request)
    {
        return back()->with('success', 'Alamat baru berhasil ditambahkan.');
    }

    public function updateAddress(Request $request, $id)
    {
        return back()->with('success', 'Alamat berhasil diperbarui.');
    }

    public function makeAddressPrimary($id)
    {
        return back()->with('success', 'Alamat berhasil diatur sebagai utama.');
    }

    public function notifications()
    {
        // Dummy notifikasi buyer
        $dummyNotifications = collect([
            ['type' => 'info',    'icon' => 'truck',          'color' => 'blue',   'title' => 'Pesanan sedang dikirim',          'message' => 'Paket #BV-2024-012 diserahkan ke JNE.',                          'time' => '15 menit yang lalu', 'read' => false],
            ['type' => 'sale',    'icon' => 'check-circle',   'color' => 'green',  'title' => 'Pembayaran berhasil',             'message' => 'Pembayaran untuk #BV-2024-012 diverifikasi.',                   'time' => '2 jam yang lalu',    'read' => false],
        ]);

        if (session('buyer_notifications_read')) {
            $dummyNotifications = $dummyNotifications->map(function($notif) {
                $notif['read'] = true;
                return $notif;
            });
        }

        return view('buyer.notifications', compact('dummyNotifications'));
    }
}
