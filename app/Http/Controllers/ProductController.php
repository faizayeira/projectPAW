<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Get the total item quantity in the authenticated user's cart.
     */
    private function getCartCount(): int
    {
        if (! Auth::check()) {
            return 0;
        }

        try {
            if (Schema::hasTable('carts') && Schema::hasTable('cart_items')) {
                $userId = Auth::id();

                return (int) CartItem::whereHas('cart', function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                })->sum('quantity');
            }
        } catch (\Throwable) {
            return 0;
        }

        return 0;
    }

    /**
     * Display a listing of active products with search, category filter, and sorting.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = (string) $request->query('category', 'all');
        $sort = (string) $request->query('sort', 'latest');

        $categories = collect();
        $products = collect();
        $cartCount = $this->getCartCount();

        if (Schema::hasTable('categories')) {
            $categories = Category::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        if (Schema::hasTable('products')) {
            $query = Product::query()
                ->with('category')
                ->where('products.is_active', true);

            if ($search !== '') {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('products.name', 'like', "%{$search}%")
                        ->orWhere('products.description', 'like', "%{$search}%")
                        ->orWhere('products.composition', 'like', "%{$search}%");
                });
            }

            if ($selectedCategory !== 'all' && ctype_digit($selectedCategory)) {
                $query->where('products.category_id', (int) $selectedCategory);
            } else {
                $selectedCategory = 'all';
            }

            match ($sort) {
                'price_asc' => $query->orderBy('products.price', 'asc')->orderBy('products.name', 'asc'),
                'price_desc' => $query->orderBy('products.price', 'desc')->orderBy('products.name', 'asc'),
                'category_asc' => $query
                    ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                    ->select('products.*')
                    ->orderBy('categories.name', 'asc')
                    ->orderBy('products.name', 'asc'),
                'name_asc' => $query->orderBy('products.name', 'asc'),
                default => $query->latest('products.id'),
            };

            $products = $query->get();
        }

        return view('catalog', compact(
            'products',
            'categories',
            'search',
            'selectedCategory',
            'sort',
            'cartCount',
        ));
    }

    /**
     * Display the specified product details.
     */
    public function show($id): View
    {
        $product = Product::with('category')->findOrFail($id);
        // Loyalty points: 1 point per Rp10.000 spent (price is stored as decimal)
        $points = floor($product->price / 10000);
        $cartCount = $this->getCartCount();

        return view('product_detail', compact('product', 'points', 'cartCount'));
    }
}
