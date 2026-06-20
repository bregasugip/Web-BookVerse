<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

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
            
        return view('admin.books', compact('books')); // Reuse existing view or create seller.books
    }
}
