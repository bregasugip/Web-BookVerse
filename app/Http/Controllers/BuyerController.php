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
