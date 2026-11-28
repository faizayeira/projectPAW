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
        $products = Product::with('category')->where('is_active', true)->orderBy('name')->get();
        return view('catalog', compact('products'));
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
