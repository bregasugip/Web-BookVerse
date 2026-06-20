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
}
