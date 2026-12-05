<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lines = Cart::lines();

        return view('shop.cart', [
            'page' => $this->page('cart', 'Your cart'),
            'lines' => $lines,
            'total' => $lines->sum('subtotal'),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        Cart::add($product->id, (int) $request->input('qty', 1));

        if ($request->expectsJson()) {
            return response()->json(['count' => Cart::count(), 'message' => $product->name.' added to your cart']);
        }

        return back()->with('success', $product->name.' added to your cart.');
    }

    public function update(Request $request, Product $product)
    {
        Cart::set($product->id, (int) $request->input('qty', 1));

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Product $product)
    {
        Cart::set($product->id, 0);

        return back()->with('success', 'Item removed.');
    }
}
