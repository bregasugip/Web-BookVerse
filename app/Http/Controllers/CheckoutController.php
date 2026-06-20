<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $cartItems = $cart->items()->with('book.seller')->get();
        $subtotal = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        // Simulasi ongkir flat
        $shippingCost = 20000;
        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact('cartItems', 'subtotal', 'shippingCost', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:10',
        ]);

        $cart = Cart::where('user_id', Auth::id())->first();
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        DB::beginTransaction();
        try {
            $cartItems = $cart->items()->with('book')->get();
            $subtotal = $cartItems->sum(function($item) { return $item->quantity * $item->price; });
            $shippingCost = 20000;
            $total = $subtotal + $shippingCost;

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'status' => 'paid',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'dummy_auto',
                'amount' => $total,
                'status' => 'verified',
                'verified_at' => now(),
                'notes' => 'Pembayaran otomatis berhasil (Sistem Dummy)',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $item->book_id,
                    'seller_id' => $item->book->seller_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->quantity * $item->price,
                ]);

                // Kurangi stok
                $item->book->decrement('stock', $item->quantity);
            }

            // Hapus isi keranjang
            $cart->items()->delete();

            DB::commit();
            return redirect()->route('buyer.dashboard')->with('success', 'Pesanan berhasil dibuat dan pembayaran otomatis berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan.');
        }
    }
}
