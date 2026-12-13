<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    public function __construct(
        private readonly LoyaltyService $loyaltyService
    ) {
    }

    /**
     * Display a listing of active products.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = (string) $request->query('category', 'all');
        $sort = (string) $request->query('sort', 'latest');

        $query = Product::with('category')->where('is_active', true);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($selectedCategory !== 'all' && ctype_digit($selectedCategory)) {
            $query->where('category_id', (int) $selectedCategory);
        } else {
            $selectedCategory = 'all';
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'category_asc':
                $query->join('categories', 'products.category_id', '=', 'categories.id')
                    ->orderBy('categories.name', 'asc')
                    ->select('products.*');
                break;
            default:
                $query->latest('id');
                break;
        }

        // 6. Eksekusi query
        $products = $query->get();
        
        // 7. Ambil data kategori buat dropdown filter
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();

        // 8. Hitung jumlah item keranjang user yang sedang login
        $cartCount = $this->resolveCartCount();
        $loyaltySettings = $this->loyaltyService->getSettings();

        return view('catalog', compact(
            'products',
            'categories',
            'search',
            'selectedCategory',
            'sort',
            'cartCount',
            'loyaltySettings'
        ));
    }

    /**
     * Display the specified product details.
     */
    public function show(Product $product)
    {
        $loyaltySettings = $this->loyaltyService->getSettings();
        $points = $this->loyaltyService->calculatePointsForAmount((float) $product->price);
        $cartCount = $this->resolveCartCount();

        return view('product_detail', compact('product', 'points', 'cartCount', 'loyaltySettings'));
    }

    private function resolveCartCount(): int
    {
        if (! Auth::check() || ! Schema::hasTable('carts') || ! Schema::hasTable('cart_items')) {
            return 0;
        }

        return (int) CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', Auth::id());
        })->sum('quantity');
    }
}