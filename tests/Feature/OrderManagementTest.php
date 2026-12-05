<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer', array $overrides = []): User
    {
        static $counter = 1;
        $num = $counter++;

        return User::create(array_merge([
            'name' => ucfirst($role) . " {$num}",
            'email' => "{$role}{$num}@ovenoma.test",
            'phone' => "0812000000{$num}",
            'password' => 'password123',
            'role' => $role,
        ], $overrides));
    }

    private function createProduct(int $stock = 10): Product
    {
        $category = Category::firstOrCreate(
            ['name' => 'Croissant'],
            ['description' => 'Pastry artisan', 'is_active' => true]
        );

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Almond Croissant de Paris',
            'description' => 'Croissant mentega AOP',
            'price' => 38000,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    private function createSlot(int $capacity = 5): PickupSlot
    {
        return PickupSlot::create([
            'pickup_date' => now()->addDay()->toDateString(),
            'start_time' => '16:00:00',
            'end_time' => '18:00:00',
            'capacity' => $capacity,
            'is_active' => true,
        ]);
    }

    private function placeOrder(User $user, Product $product, PickupSlot $slot, int $qty = 1, bool $paid = false): Order
    {
        $this->actingAs($user)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => $qty,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'pickup_slot_id' => $slot->id,
        ]);

        $order = Order::query()->latest('id')->firstOrFail();

        if ($paid) {
            $this->actingAs($user)->post(route('checkout.payment.confirm', $order));
            $order->refresh();
        }

        return $order;
    }

    public function test_customer_can_view_only_own_order_history_and_filter_by_status(): void
    {
        $customerA = $this->createUser('customer', ['name' => 'Pelanggan A']);
        $customerB = $this->createUser('customer', ['name' => 'Pelanggan B']);
        $product = $this->createProduct(20);
        $slot = $this->createSlot(10);

        $orderPending = $this->placeOrder($customerA, $product, $slot, 1, false);
        $orderPaid = $this->placeOrder($customerA, $product, $slot, 1, true);
        $orderOther = $this->placeOrder($customerB, $product, $slot, 1, true);

        $this->actingAs($customerA)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($orderPending->order_number)
            ->assertSee($orderPaid->order_number)
            ->assertDontSee($orderOther->order_number);

        $this->actingAs($customerA)
            ->get(route('orders.index', ['status' => 'pending_payment']))
            ->assertOk()
            ->assertSee($orderPending->order_number)
            ->assertDontSee($orderPaid->order_number);
    }

    public function test_customer_can_view_own_order_detail_but_forbidden_for_others(): void
    {
        $customerA = $this->createUser('customer');
        $customerB = $this->createUser('customer');
        $product = $this->createProduct(10);
        $slot = $this->createSlot(5);

        $order = $this->placeOrder($customerA, $product, $slot, 2, true);

        $this->actingAs($customerA)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('PPN (11%)')
            ->assertSee('Almond Croissant de Paris');

        $this->actingAs($customerB)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_customer_can_cancel_unpaid_order_but_cannot_cancel_paid_order(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(5);
        $slot = $this->createSlot(2);

        $pendingOrder = $this->placeOrder($customer, $product, $slot, 2, false);
        $this->assertSame(3, $product->fresh()->availableStock());

        $this->actingAs($customer)
            ->post(route('orders.cancel', $pendingOrder), ['reason' => 'Salah pilih jam'])
            ->assertRedirect(route('orders.show', $pendingOrder));

        $pendingOrder->refresh();
        $this->assertSame('cancelled', $pendingOrder->order_status);
        $this->assertSame('failed', $pendingOrder->payment->status);
        $this->assertSame('released', $pendingOrder->stockReservations()->first()->status);
        $this->assertSame(5, $product->fresh()->availableStock());
        $this->assertSame(2, $slot->fresh()->remainingCapacity());

        $paidOrder = $this->placeOrder($customer, $product, $slot, 1, true);

        $this->actingAs($customer)
            ->post(route('orders.cancel', $paidOrder))
            ->assertSessionHasErrors('status');

        $this->assertSame('paid', $paidOrder->fresh()->order_status);
    }

    public function test_non_admin_cannot_access_admin_order_management(): void
    {
        $this->get(route('admin.orders.index'))->assertRedirect(route('login'));

        $customer = $this->createUser('customer');
        $product = $this->createProduct();
        $slot = $this->createSlot();
        $order = $this->placeOrder($customer, $product, $slot, 1, true);

        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.orders.show', $order))->assertForbidden();
        $this->actingAs($customer)->patch(route('admin.orders.update-status', $order), [
            'status' => 'processing',
        ])->assertForbidden();
    }

    public function test_admin_can_search_and_advance_order_through_full_lifecycle(): void
    {
        $admin = $this->createUser('admin', ['name' => 'Admin Ovenoma']);
        $customer = $this->createUser('customer', ['name' => 'Budi Customer']);
        $product = $this->createProduct(10);
        $slot = $this->createSlot(5);

        $order = $this->placeOrder($customer, $product, $slot, 1, true);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['q' => $order->order_number]))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Budi Customer');

        foreach (['processing', 'ready_for_pickup', 'completed'] as $nextStatus) {
            $this->actingAs($admin)
                ->patch(route('admin.orders.update-status', $order), ['status' => $nextStatus])
                ->assertRedirect();

            $this->assertSame($nextStatus, $order->fresh()->order_status);
        }

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'changed_by' => $admin->id,
            'old_status' => 'ready_for_pickup',
            'new_status' => 'completed',
        ]);
    }

    public function test_admin_cancelling_paid_order_restores_stock_and_creates_refund(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(10);
        $slot = $this->createSlot(5);

        $order = $this->placeOrder($customer, $product, $slot, 2, true);
        $this->assertSame(8, $product->fresh()->stock);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'cancelled',
                'note' => 'Kendala teknis oven',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('cancelled', $order->order_status);
        $this->assertSame('refunded', $order->payment->status);
        $this->assertSame('released', $order->stockReservations()->first()->status);
        $this->assertSame(10, $product->fresh()->stock);

        $this->assertDatabaseHas('refunds', [
            'order_id' => $order->id,
            'amount' => $order->total_amount,
            'status' => 'completed',
            'processed_by' => $admin->id,
            'reason' => 'Kendala teknis oven',
        ]);
    }

    public function test_admin_cannot_skip_to_invalid_status_transition(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(10);
        $slot = $this->createSlot(5);

        $order = $this->placeOrder($customer, $product, $slot, 1, true);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'completed'])
            ->assertSessionHasErrors('status');

        $this->assertSame('paid', $order->fresh()->order_status);
    }
}
