<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cart = Cart::with('items.product')
            ->firstOrCreate([
                'user_id' => Auth::id(),
            ]);

        $cartCount = $cart->items->sum('quantity');

        $subtotal = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact(
            'cart',
            'cartCount',
            'subtotal'
        ));
    }

    // Menambahkan produk ke keranjang
    public function add(Product $product)
    {
        if (!$product->is_active || $product->stock < 1) {
            return back()->with(
                'error',
                'Produk sedang tidak tersedia.'
            );
        }

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $cartItem = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($cartItem?->quantity ?? 0) + 1;

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok tersedia.'
            );
        }

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Mengubah jumlah produk
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::query()
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with('product')
            ->findOrFail($id);

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia.'
            );
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    // Menghapus produk dari keranjang
    public function destroy(int $id)
    {
        $cartItem = CartItem::query()
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        $cartItem->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }
}

