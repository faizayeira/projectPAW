<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@ovenoma.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'customer',
        ], $overrides));
    }

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(
            ['name' => 'Croissant'],
            ['description' => 'Pastry artisan', 'is_active' => true]
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Almond Croissant de Paris',
            'description' => 'Croissant mentega AOP dengan isian almond',
            'composition' => 'Tepung, mentega, almond, gula',
            'price' => 38000,
            'stock' => 10,
            'is_active' => true,
        ], $overrides));
    }

    private function createSlot(array $overrides = []): PickupSlot
    {
        return PickupSlot::create(array_merge([
            'pickup_date' => now()->addDay()->toDateString(),
            'start_time' => '16:00:00',
            'end_time' => '18:00:00',
            'capacity' => 5,
            'is_active' => true,
        ], $overrides));
    }

    public function test_guest_is_redirected_to_login_when_accessing_checkout(): void
    {
        $product = $this->createProduct();

        $this->get(route('checkout.index'))->assertRedirect(route('login'));
        $this->get(route('checkout', $product))->assertRedirect(route('login'));
    }

    public function test_direct_buy_checkout_creates_order_reservation_payment_history_and_updates_user(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(['price' => 38000, 'stock' => 10]);
        $slot = $this->createSlot(['capacity' => 5]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 2,
            'name' => 'Budi Diperbarui',
            'phone' => '081999888777',
            'email' => $user->email,
            'pickup_slot_id' => $slot->id,
            'notes' => 'Pisahkan kotak croissant',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.payment', $order));

        // 2 * 38000 = 76000; PPN 11% = 8360; total = 84360
        $this->assertSame('pending_payment', $order->order_status);
        $this->assertEquals(76000.00, (float) $order->subtotal);
        $this->assertEquals(0.00, (float) $order->discount_amount);
        $this->assertEquals(8360.00, $order->tax_amount);
        $this->assertEquals(84360.00, (float) $order->total_amount);
        $this->assertSame('Pisahkan kotak croissant', $order->notes);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Almond Croissant de Paris',
            'quantity' => 2,
            'subtotal' => 76000,
        ]);

        $this->assertDatabaseHas('stock_reservations', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'changed_by' => $user->id,
            'old_status' => null,
            'new_status' => 'pending_payment',
        ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'status' => 'pending',
            'amount' => 84360,
        ]);

        $user->refresh();
        $this->assertSame('Budi Diperbarui', $user->name);
        $this->assertSame('081999888777', $user->phone);

        // Physical stock untouched until paid, available stock reduced by active reservation
        $product->refresh();
        $this->assertSame(10, $product->stock);
        $this->assertSame(8, $product->availableStock());
    }

    public function test_cart_checkout_applies_promo_calculates_ppn_after_discount_and_clears_cart(): void
    {
        $user = $this->createCustomer();
        $croissant = $this->createProduct(['name' => 'Almond Croissant de Paris', 'price' => 38000, 'stock' => 10]);
        $sourdough = $this->createProduct(['name' => 'Campagne Sourdough Loaf', 'price' => 55000, 'stock' => 10]);
        $canele = $this->createProduct(['name' => 'Canele de Bordeaux', 'price' => 38000, 'stock' => 10]);
        $slot = $this->createSlot();

        $promo = Promotion::create([
            'code' => 'OVENOMA10',
            'name' => 'Diskon 10%',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'minimum_order' => 50000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $cart = Cart::create(['user_id' => $user->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $croissant->id, 'quantity' => 2]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $sourdough->id, 'quantity' => 1]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $canele->id, 'quantity' => 1]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'mode' => 'cart',
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'pickup_slot_id' => $slot->id,
            'promo_code' => 'ovenoma10',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.payment', $order));

        // Subtotal: 169000; 10% promo: 16900; Net: 152100; PPN 11%: 16731; Total: 168831
        $this->assertSame($promo->id, $order->promotion_id);
        $this->assertEquals(169000.00, (float) $order->subtotal);
        $this->assertEquals(16900.00, (float) $order->discount_amount);
        $this->assertEquals(16731.00, $order->tax_amount);
        $this->assertEquals(168831.00, (float) $order->total_amount);

        $this->assertDatabaseCount('cart_items', 0);
        $this->assertCount(3, $order->items);
    }

    public function test_promo_preview_validates_valid_and_below_minimum_promotions(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(['price' => 38000, 'stock' => 10]);

        Promotion::create([
            'code' => 'HEMAT15K',
            'name' => 'Potongan 15K',
            'discount_type' => 'fixed',
            'discount_value' => 15000,
            'minimum_order' => 100000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->postJson(route('checkout.promo-preview'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 2, // 76.000 < 100.000
                'promo_code' => 'HEMAT15K',
            ])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);

        $this->actingAs($user)
            ->postJson(route('checkout.promo-preview'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 3, // 114.000 >= 100.000
                'promo_code' => 'HEMAT15K',
            ])
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'code' => 'HEMAT15K',
                'totals' => [
                    'subtotal' => 114000,
                    'discount_amount' => 15000,
                    'net_subtotal' => 99000,
                    'tax_amount' => 10890,
                    'total_amount' => 109890,
                ],
            ]);
    }

    public function test_checkout_blocks_when_available_stock_is_exhausted_by_active_reservations(): void
    {
        $userA = $this->createCustomer(['email' => 'a@ovenoma.test']);
        $userB = $this->createCustomer(['email' => 'b@ovenoma.test']);
        $product = $this->createProduct(['stock' => 3]);
        $slot = $this->createSlot(['capacity' => 5]);

        $this->actingAs($userA)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 2,
            'name' => $userA->name,
            'phone' => $userA->phone,
            'email' => $userA->email,
            'pickup_slot_id' => $slot->id,
        ])->assertRedirect();

        $this->actingAs($userB)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 2,
            'name' => $userB->name,
            'phone' => $userB->phone,
            'email' => $userB->email,
            'pickup_slot_id' => $slot->id,
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_checkout_blocks_when_pickup_slot_capacity_is_full(): void
    {
        $userA = $this->createCustomer(['email' => 'a@ovenoma.test']);
        $userB = $this->createCustomer(['email' => 'b@ovenoma.test']);
        $product = $this->createProduct(['stock' => 20]);
        $slot = $this->createSlot(['capacity' => 1]);

        $this->actingAs($userA)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 1,
            'name' => $userA->name,
            'phone' => $userA->phone,
            'email' => $userA->email,
            'pickup_slot_id' => $slot->id,
        ])->assertRedirect();

        $this->actingAs($userB)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 1,
            'name' => $userB->name,
            'phone' => $userB->phone,
            'email' => $userB->email,
            'pickup_slot_id' => $slot->id,
        ])->assertSessionHasErrors('pickup_slot_id');
    }

    public function test_confirming_qris_payment_commits_reservation_deducts_stock_and_shows_confirmation(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(['price' => 38000, 'stock' => 10]);
        $slot = $this->createSlot();

        $this->actingAs($user)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 2,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'pickup_slot_id' => $slot->id,
        ]);

        $order = Order::firstOrFail();

        $confirmResponse = $this->actingAs($user)->post(route('checkout.payment.confirm', $order));
        $confirmResponse->assertRedirect(route('checkout.confirmation', $order));

        $order->refresh();
        $product->refresh();
        $reservation = $order->stockReservations()->firstOrFail();

        $this->assertSame('paid', $order->order_status);
        $this->assertSame('paid', $order->payment->status);
        $this->assertNotNull($order->payment->paid_at);
        $this->assertSame('committed', $reservation->status);
        $this->assertNotNull($reservation->commited_at);
        $this->assertSame(8, $product->stock);
        $this->assertSame(8, $product->availableStock());

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'old_status' => 'pending_payment',
            'new_status' => 'paid',
        ]);

        $this->actingAs($user)
            ->get(route('checkout.confirmation', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('PPN (11%)')
            ->assertSee('Pesanan Berhasil!');
    }

    public function test_expired_pending_order_releases_stock_and_slot_capacity(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(['stock' => 5]);
        $slot = $this->createSlot(['capacity' => 1]);

        $this->actingAs($user)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 3,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'pickup_slot_id' => $slot->id,
        ]);

        $order = Order::firstOrFail();
        $order->update(['expires_at' => now()->subMinute()]);

        $this->actingAs($user)
            ->getJson(route('checkout.payment.status', $order))
            ->assertOk()
            ->assertJson([
                'order_status' => 'expired',
                'payment_status' => 'expired',
            ]);

        $order->refresh();
        $reservation = $order->stockReservations()->firstOrFail();
        $this->assertSame('expired', $reservation->status);
        $this->assertNotNull($reservation->released_at);
        $this->assertSame(5, $product->fresh()->availableStock());
        $this->assertSame(1, $slot->fresh()->remainingCapacity());
    }

    public function test_user_cannot_access_another_users_payment_or_confirmation(): void
    {
        $owner = $this->createCustomer(['email' => 'owner@ovenoma.test']);
        $other = $this->createCustomer(['email' => 'other@ovenoma.test']);
        $product = $this->createProduct();
        $slot = $this->createSlot();

        $this->actingAs($owner)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => 1,
            'name' => $owner->name,
            'phone' => $owner->phone,
            'email' => $owner->email,
            'pickup_slot_id' => $slot->id,
        ]);

        $order = Order::firstOrFail();

        $this->actingAs($other)->get(route('checkout.payment', $order))->assertForbidden();
        $this->actingAs($other)->post(route('checkout.payment.confirm', $order))->assertForbidden();
        $this->actingAs($other)->get(route('checkout.confirmation', $order))->assertForbidden();
    }

    public function test_checkout_auto_generates_upcoming_pickup_slots_when_existing_slots_are_expired(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(['stock' => 10]);

        // Only a past slot exists in DB
        $this->createSlot([
            'pickup_date' => now('Asia/Jakarta')->subDays(3)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('checkout', $product))
            ->assertOk()
            ->assertDontSee('Saat ini belum ada jadwal slot pengambilan yang tersedia.');

        $this->assertTrue(
            PickupSlot::whereDate('pickup_date', '>', now('Asia/Jakarta')->toDateString())->exists()
        );
    }
}
