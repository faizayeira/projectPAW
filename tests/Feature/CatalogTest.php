<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_shows_only_home_and_catalog_in_navbar_and_supports_search_filter_sort(): void
    {
        $bread = Category::create(['name' => 'Bread', 'is_active' => true]);
        $pastry = Category::create(['name' => 'Artisan Pastry', 'is_active' => true]);

        Product::create([
            'category_id' => $bread->id,
            'name' => 'Sourdough Loaf',
            'price' => 55000,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $pastry->id,
            'name' => 'Butter Croissant',
            'price' => 35000,
            'stock' => 8,
            'is_active' => true,
        ]);

        // Basic catalog view without About Us in nav
        $this->get(route('catalog'))
            ->assertStatus(200)
            ->assertSee('Katalog Produk')
            ->assertSee('Sourdough Loaf')
            ->assertSee('Butter Croissant')
            ->assertDontSee('>About Us<', false);

        // Search
        $this->get(route('catalog', ['q' => 'Croissant']))
            ->assertStatus(200)
            ->assertSee('Butter Croissant')
            ->assertDontSee('Sourdough Loaf');

        // Filter by category
        $this->get(route('catalog', ['category' => $bread->id]))
            ->assertStatus(200)
            ->assertSee('Sourdough Loaf')
            ->assertDontSee('Butter Croissant');

        // Sort by price ascending
        $response = $this->get(route('catalog', ['sort' => 'price_asc']));
        $response->assertStatus(200);
        $response->assertSeeInOrder(['Butter Croissant', 'Sourdough Loaf']);
    }

    public function test_catalog_displays_authenticated_user_cart_count_from_database(): void
    {
        $user = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081234567891',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $category = Category::create(['name' => 'Pastry', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kouign-Amann',
            'price' => 34000,
            'stock' => 6,
            'is_active' => true,
        ]);

        $cart = Cart::create(['user_id' => $user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $this->actingAs($user)
            ->get(route('catalog'))
            ->assertStatus(200)
            ->assertSee('handleCartClick(5, true)', false);
    }
}
