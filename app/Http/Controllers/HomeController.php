<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\LoyaltyAccount;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly LoyaltyService $loyaltyService
    ) {
    }

    /**
     * Display the storefront homepage with dynamic products, promotions, cart count, and loyalty info.
     */
    public function index(): View
    {
        $cartCount = 0;
        $loyaltyPoints = null;
        $loyaltySettings = $this->loyaltyService->getSettings();
        $bestSellers = collect();
        $latestProducts = collect();
        $promotions = collect();

        try {
            if (Auth::check()) {
                $userId = Auth::id();

                if (Schema::hasTable('carts') && Schema::hasTable('cart_items')) {
                    $cartCount = (int) CartItem::whereHas('cart', function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    })->sum('quantity');
                }

                if (Schema::hasTable('loyalty_accounts')) {
                    $loyaltyPoints = (int) (LoyaltyAccount::where('user_id', $userId)->value('points_balance') ?? 0);
                }
            }

            if (Schema::hasTable('products')) {
                if (Schema::hasTable('order_items')) {
                    $bestSellers = Product::query()
                        ->with('category')
                        ->where('is_active', true)
                        ->withSum('orderItems', 'quantity')
                        ->orderByDesc('order_items_sum_quantity')
                        ->orderByDesc('id')
                        ->take(4)
                        ->get();
                } else {
                    $bestSellers = Product::query()
                        ->with('category')
                        ->where('is_active', true)
                        ->latest('id')
                        ->take(4)
                        ->get();
                }

                $latestProducts = Product::query()
                    ->with('category')
                    ->where('is_active', true)
                    ->latest('created_at')
                    ->latest('id')
                    ->take(4)
                    ->get();
            }

            if (Schema::hasTable('promotions')) {
                $now = now();
                $promotions = Promotion::query()
                    ->where('is_active', true)
                    ->where('start_at', '<=', $now)
                    ->where('end_at', '>=', $now)
                    ->orderBy('end_at')
                    ->take(5)
                    ->get();
            }
        } catch (\Throwable) {
            // Gracefully fall back to empty collections when database tables are not yet initialized.
        }

        return view('welcome', compact(
            'cartCount',
            'loyaltyPoints',
            'loyaltySettings',
            'bestSellers',
            'latestProducts',
            'promotions',
        ));
    }
}
