<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $cartItems = $cart->items()->with('book.seller')->get();
        $subtotal = $cartItems->sum(function($item) {
            return $item->quantity * $item->book->price;
        });

        return view('keranjang.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $book = Book::findOrFail($request->book_id);
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('book_id', $book->id)
                            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'book_id' => $book->id,
                'quantity' => $request->quantity,
                'price' => $book->price
            ]);
        }

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $cartItem = CartItem::whereHas('cart', function($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove($id)
    {
        $cartItem = CartItem::whereHas('cart', function($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Buku dihapus dari keranjang.');
    }
}
