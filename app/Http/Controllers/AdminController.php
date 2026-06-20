<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalBooks = Book::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total');

        return view('admin.dashboard', compact('totalUsers', 'totalBooks', 'totalOrders', 'totalRevenue'));
    }

    public function users()
    {
        $users = User::with('sellerProfile')->latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function books()
    {
        return view('admin.books');
    }

    public function orders()
    {
        return view('admin.orders');
    }

    public function finance()
    {
        return view('admin.finance');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function settingsUpdate(Request $request)
    {
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }

    public function categories()
    {
        $categories = Category::withCount('books')->latest()->paginate(10);
        return view('admin.categories', compact('categories'));
    }

    public function notifications()
    {
        // Dummy notifikasi admin
        $dummyNotifications = collect([
            ['type' => 'info',    'icon' => 'user-plus',      'color' => 'blue',   'title' => 'Penjual Baru Terdaftar',          'message' => 'Gramedia Official mendaftar sebagai toko baru.',                          'time' => '10 menit yang lalu', 'read' => false],
            ['type' => 'sale',    'icon' => 'shopping-cart',  'color' => 'green',  'title' => 'Pesanan Baru Masuk',               'message' => 'Rizky Pratama membeli Atomic Habits. Total Rp 89.000.',                   'time' => '2 jam yang lalu',    'read' => false],
            ['type' => 'warning', 'icon' => 'shield-alert',   'color' => 'red',    'title' => 'Upaya Login Mencurigakan',         'message' => 'Percobaan login gagal dari IP 192.168.1.50.',                             'time' => '1 hari yang lalu',   'read' => true],
            ['type' => 'info',    'icon' => 'settings',       'color' => 'slate',  'title' => 'Sistem Berjalan Normal',           'message' => 'Semua layanan platform beroperasi dengan baik.',                          'time' => '2 hari yang lalu',   'read' => true],
        ]);

        if (session('admin_notifications_read')) {
            $dummyNotifications = $dummyNotifications->map(function($notif) {
                $notif['read'] = true;
                return $notif;
            });
        }

        return view('admin.notifications', compact('dummyNotifications'));
    }
}

