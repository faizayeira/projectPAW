<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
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

        // 8. Dummy Cart Count (biar error ilang)
        $cartCount = 0; 

        return view('catalog', compact(
            'products', 
            'categories', 
            'search', 
            'selectedCategory', 
            'sort', 
            'cartCount'
        ));
    }

    /**
     * Display the specified product details.
     */
    public function show(Product $product)
    {
        $points = floor($product->price / 10000);
        return view('product_detail', compact('product', 'points'));
    }
}