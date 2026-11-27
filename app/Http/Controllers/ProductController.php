<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of active products.
     */
    public function index()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('catalog', compact('products'));
    }

    /**
     * Display the specified product details.
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        // Loyalty points: 1 point per Rp10.000 spent (price is stored as decimal)
        $points = floor($product->price / 10000);
        return view('product_detail', compact('product', 'points'));
    }
}
