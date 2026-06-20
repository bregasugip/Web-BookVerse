<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\OrderItem;
use App\Models\SellerProfile;
use App\Models\Review;
use App\Models\Notification;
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

    public function orders()
    {
        $sellerId = Auth::id();
        $orders = OrderItem::with('order', 'book')
            ->where('seller_id', $sellerId)
            ->latest()
            ->paginate(10);
        return view('seller.orders', compact('orders'));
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

        return view('seller.revenue', compact('deliveredRevenue', 'pendingRevenue', 'monthlyRevenue', 'history'));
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
        return view('seller.notifications', compact('notifications'));
    }
}

