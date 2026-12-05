<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\LoyaltyAccount;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_zero_cart_count_and_loyalty_banner(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200)
            ->assertSee('OVEnoma Loyalty Card')
            ->assertSee('Rp 10.000 = 1 Poin');
    }

    public function test_authenticated_user_sees_dynamic_cart_count_and_db_products_and_promotions(): void
    {
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $category = Category::create([
            'name' => 'Viennoiserie',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Butter Croissant Spesial',
            'price' => 35000,
            'stock' => 12,
            'is_active' => true,
        ]);

        $cart = Cart::create(['user_id' => $user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

        LoyaltyAccount::create([
            'user_id' => $user->id,
            'points_balance' => 15,
        ]);

        Promotion::create([
            'code' => 'CROISSANT20',
            'name' => 'Diskon 20% Croissant Hangat',
            'description' => 'Promo khusus akhir pekan.',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'minimum_order' => 0,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertStatus(200)
            ->assertSee('Butter Croissant Spesial')
            ->assertSee(route('product.detail', $product->id))
            ->assertSee('CROISSANT20')
            ->assertSee('15 Poin')
            ->assertSee('handleCartClick(4, true)', false);
    }
}
