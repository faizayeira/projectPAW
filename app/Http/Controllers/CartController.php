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
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Jumlah melebihi stok tersedia.',
                    'max_stock' => (int) $cartItem->product->stock,
                ], 422);
            }

            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia.'
            );
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        if ($request->expectsJson()) {
            $summary = $this->resolveCartSummary($cartItem->cart);

            return response()->json([
                'message' => 'Jumlah produk berhasil diperbarui.',
                'item_id' => $cartItem->id,
                'quantity' => (int) $cartItem->quantity,
                'stock' => (int) $cartItem->product->stock,
                'item_subtotal' => (float) ($cartItem->product->price * $cartItem->quantity),
                'cart_count' => $summary['cart_count'],
                'subtotal' => $summary['subtotal'],
            ]);
        }

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    // Menghapus produk dari keranjang
    public function destroy(Request $request, int $id)
    {
        $cartItem = CartItem::query()
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with('cart')
            ->findOrFail($id);

        $cart = $cartItem->cart;
        $cartItem->delete();

        if ($request->expectsJson()) {
            $summary = $this->resolveCartSummary($cart);

            return response()->json([
                'message' => 'Produk berhasil dihapus dari keranjang.',
                'item_id' => $id,
                'cart_count' => $summary['cart_count'],
                'subtotal' => $summary['subtotal'],
                'is_empty' => $summary['cart_count'] === 0,
            ]);
        }

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }

    /**
     * @return array{cart_count: int, subtotal: float}
     */
    private function resolveCartSummary(Cart $cart): array
    {
        $cart->load('items.product');
        $validItems = $cart->items->filter(fn ($item) => $item->product !== null);

        return [
            'cart_count' => (int) $validItems->sum('quantity'),
            'subtotal' => (float) $validItems->sum(fn ($item) => $item->product->price * $item->quantity),
        ];
    }
}

