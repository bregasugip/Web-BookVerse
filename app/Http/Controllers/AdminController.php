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
}
