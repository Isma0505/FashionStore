<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.product.images', 'items.product.umkm');

        // Group items by UMKM
        $itemsByUmkm = $cart->items->groupBy('product.umkm_id');

        return view('cart.index', compact('cart', 'itemsByUmkm'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'integer|min:1|max:100',
        ]);

        $quantity = $request->input('quantity', 1);
        $cart = auth()->user()->getOrCreateCart();

        // Check if product already in cart
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $quantity
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $item)
    {
        // Check ownership
        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $item->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Keranjang diperbarui!');
    }

    public function remove(CartItem $item)
    {
        // Check ownership
        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public function count()
    {
        $cart = auth()->user()->cart;
        return response()->json([
            'count' => $cart ? $cart->item_count : 0
        ]);
    }
}
