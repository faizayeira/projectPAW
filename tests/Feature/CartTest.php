<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(): User
    {
        return User::create([
            'name' => 'Cart Tester',
            'email' => 'cart.tester@ovenoma.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }

    private function createProduct(float $price = 38000, int $stock = 5): Product
    {
        $category = Category::firstOrCreate(
            ['name' => 'Croissant'],
            ['description' => 'Pastry artisan', 'is_active' => true]
        );

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Almond Croissant de Paris',
            'description' => 'Croissant mentega',
            'price' => $price,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    public function test_cart_quantity_update_and_delete_return_ajax_json_without_reload(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct(38000, 3);

        $cart = Cart::create(['user_id' => $customer->id]);
        $item = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        // AJAX quantity increment succeeds and recalculates totals
        $this->actingAs($customer)
            ->patchJson(route('cart.update', $item->id), ['quantity' => 2])
            ->assertOk()
            ->assertJson([
                'item_id' => $item->id,
                'quantity' => 2,
                'stock' => 3,
                'item_subtotal' => 76000,
                'cart_count' => 2,
                'subtotal' => 76000,
            ]);

        // AJAX quantity exceeding stock returns 422 JSON
        $this->actingAs($customer)
            ->patchJson(route('cart.update', $item->id), ['quantity' => 5])
            ->assertStatus(422)
            ->assertJson([
                'max_stock' => 3,
            ]);

        $this->assertSame(2, $item->fresh()->quantity);

        // AJAX delete removes item and marks cart empty
        $this->actingAs($customer)
            ->deleteJson(route('cart.destroy', $item->id))
            ->assertOk()
            ->assertJson([
                'item_id' => $item->id,
                'cart_count' => 0,
                'subtotal' => 0,
                'is_empty' => true,
            ]);

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }
}
