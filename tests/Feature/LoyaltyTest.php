<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\LoyaltyAccount;
use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoyaltyTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer'): User
    {
        static $counter = 1;
        $num = $counter++;

        return User::create([
            'name' => ucfirst($role) . " Loyalty {$num}",
            'email' => "{$role}.loyalty{$num}@ovenoma.test",
            'phone' => "0813000000{$num}",
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    private function createProduct(float $price = 38000, int $stock = 20): Product
    {
        $category = Category::firstOrCreate(
            ['name' => 'Croissant'],
            ['description' => 'Pastry artisan', 'is_active' => true]
        );

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Almond Croissant de Paris',
            'description' => 'Croissant mentega AOP',
            'price' => $price,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    private function createSlot(): PickupSlot
    {
        return PickupSlot::create([
            'pickup_date' => now()->addDay()->toDateString(),
            'start_time' => '16:00:00',
            'end_time' => '18:00:00',
            'capacity' => 10,
            'is_active' => true,
        ]);
    }

    private function placePaidOrder(User $customer, Product $product, PickupSlot $slot, int $qty = 1, ?string $promoCode = null): Order
    {
        $this->actingAs($customer)->post(route('checkout.store'), [
            'mode' => 'direct',
            'product_id' => $product->id,
            'quantity' => $qty,
            'name' => $customer->name,
            'phone' => $customer->phone,
            'email' => $customer->email,
            'pickup_slot_id' => $slot->id,
            'promo_code' => $promoCode,
        ]);

        $order = Order::query()->where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->actingAs($customer)->post(route('checkout.payment.confirm', $order));

        return $order->fresh();
    }

    public function test_points_are_awarded_only_when_order_becomes_completed(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(38000);
        $slot = $this->createSlot();

        // Subtotal = 38.000, Total (+11% PPN) = 42.180 => eligible net subtotal = 38.000 => 3 points
        $order = $this->placePaidOrder($customer, $product, $slot);
        $this->assertSame('paid', $order->order_status);
        $this->assertDatabaseMissing('loyalty_transactions', ['order_id' => $order->id, 'type' => 'earn']);

        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'processing']);
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'ready_for_pickup']);

        $this->assertDatabaseMissing('loyalty_transactions', ['order_id' => $order->id, 'type' => 'earn']);
        $this->assertNull(LoyaltyAccount::where('user_id', $customer->id)->first());

        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'completed'])
            ->assertRedirect();

        $account = LoyaltyAccount::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(3, (int) $account->points_balance);

        $this->assertDatabaseHas('loyalty_transactions', [
            'loyalty_account_id' => $account->id,
            'order_id' => $order->id,
            'points' => 3,
            'type' => 'earn',
        ]);

        // Idempotent guard: calling award helper again does not double-credit points
        $secondAward = app(LoyaltyService::class)->awardPointsForCompletedOrder($order->fresh());
        $this->assertSame(0, $secondAward);
        $this->assertSame(3, (int) $account->fresh()->points_balance);
        $this->assertSame(1, LoyaltyTransaction::where('order_id', $order->id)->where('type', 'earn')->count());
    }

    public function test_points_calculation_follows_loyalty_settings_and_subtotal_after_discount(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(55000);
        $slot = $this->createSlot();

        // Configure custom rule: 2 points per Rp 20.000 spent
        $this->actingAs($admin)->put(route('admin.loyalty.update-settings'), [
            'minimum_purchase' => 20000,
            'points_earned' => 2,
            'is_active' => 1,
        ])->assertRedirect();

        Promotion::create([
            'code' => 'HEMAT15K',
            'name' => 'Potongan 15rb',
            'description' => 'Potongan langsung Rp 15.000',
            'discount_type' => 'fixed',
            'discount_value' => 15000,
            'minimum_order' => 30000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
            'is_active' => true,
        ]);

        // Subtotal = 55.000, Discount = 15.000 => Net Subtotal = 40.000 => floor(40000 / 20000) * 2 = 4 points
        $order = $this->placePaidOrder($customer, $product, $slot, 1, 'HEMAT15K');
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'processing']);
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'ready_for_pickup']);
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'completed']);

        $account = LoyaltyAccount::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(4, (int) $account->points_balance);
    }

    public function test_no_points_are_awarded_when_loyalty_scheme_is_inactive(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(50000);
        $slot = $this->createSlot();

        $this->actingAs($admin)->put(route('admin.loyalty.update-settings'), [
            'minimum_purchase' => 10000,
            'points_earned' => 1,
        ])->assertRedirect();

        $order = $this->placePaidOrder($customer, $product, $slot);
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'processing']);
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'ready_for_pickup']);
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), ['status' => 'completed']);

        $this->assertNull(LoyaltyAccount::where('user_id', $customer->id)->first());
        $this->assertSame(0, LoyaltyTransaction::where('order_id', $order->id)->count());
    }

    public function test_cancelling_reward_redemption_refunds_points_and_restores_stock(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');

        $account = LoyaltyAccount::create([
            'user_id' => $customer->id,
            'points_balance' => 50,
        ]);

        $reward = Reward::create([
            'name' => 'Gratis Almond Croissant',
            'description' => '1 pcs croissant pilihan',
            'points_required' => 20,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->post(route('loyalty.redeem', $reward->id))
            ->assertRedirect(route('loyalty.index'));

        $account->refresh();
        $reward->refresh();
        $this->assertSame(30, (int) $account->points_balance);
        $this->assertSame(4, (int) $reward->stock);

        $redemption = RewardRedemption::where('loyalty_account_id', $account->id)->firstOrFail();
        $this->assertSame('pending', $redemption->status);

        $this->actingAs($admin)
            ->patch(route('admin.loyalty.update-status', $redemption->id), ['status' => 'cancelled'])
            ->assertRedirect();

        $this->assertSame('cancelled', $redemption->fresh()->status);
        $this->assertSame(50, (int) $account->fresh()->points_balance);
        $this->assertSame(5, (int) $reward->fresh()->stock);

        $this->assertDatabaseHas('loyalty_transactions', [
            'loyalty_account_id' => $account->id,
            'reward_redemption_id' => $redemption->id,
            'points' => 20,
            'type' => 'adjusment',
        ]);

        // Re-submitting status change on already-cancelled redemption must not double-refund
        $this->actingAs($admin)
            ->patch(route('admin.loyalty.update-status', $redemption->id), ['status' => 'cancelled'])
            ->assertSessionHasErrors('status');

        $this->assertSame(50, (int) $account->fresh()->points_balance);
        $this->assertSame(5, (int) $reward->fresh()->stock);
    }

    public function test_customer_pages_display_dynamic_point_rules_and_estimates(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(40000);
        $this->createSlot();

        DB::table('loyalty_settings')->insert([
            'id' => 1,
            'minimum_purchase' => 20000,
            'points_earned' => 3,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 40.000 / 20.000 * 3 = 6 poin
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rp 20.000 = 3 Poin')
            ->assertSee('+6 Poin');

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('+6 Poin');

        $this->get(route('product.detail', $product))
            ->assertOk()
            ->assertSee('Estimasi +6 Poin Loyalty')
            ->assertSee('kelipatan Rp 20.000');

        $this->actingAs($customer)
            ->get(route('checkout', $product))
            ->assertOk()
            ->assertSee('Estimasi Poin Loyalty')
            ->assertSee('+6 Poin');

        $this->actingAs($customer)
            ->postJson(route('checkout.promo-preview'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 2,
                'promo_code' => '',
            ])
            ->assertOk()
            ->assertJsonPath('estimated_points', 12);

        $this->actingAs($customer)
            ->get(route('loyalty.index'))
            ->assertOk()
            ->assertSee('3 poin setiap kelipatan Rp 20.000')
            ->assertSee('Status Penukaran Reward Saya');
    }

    public function test_registration_creates_loyalty_account_and_member_code_is_consistent(): void
    {
        $admin = $this->createUser('admin');

        $this->post(route('register'), [
            'name' => 'Member Baru OVEnoma',
            'email' => 'member.baru@ovenoma.test',
            'phone' => '081299988877',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $registered = User::where('email', 'member.baru@ovenoma.test')->firstOrFail();
        $account = LoyaltyAccount::where('user_id', $registered->id)->firstOrFail();

        $this->assertSame(0, (int) $account->points_balance);
        $memberCode = $account->memberCode();
        $this->assertMatchesRegularExpression('/^OVN-\d{5}$/', $memberCode);

        $this->actingAs($registered)
            ->get(route('loyalty.index'))
            ->assertOk()
            ->assertSee($memberCode);

        $this->actingAs($admin)
            ->get(route('admin.loyalty.index'))
            ->assertOk()
            ->assertSee($memberCode);

        $this->actingAs($admin)
            ->get(route('admin.customers.index', ['search' => $memberCode]))
            ->assertOk()
            ->assertSee($memberCode)
            ->assertSee('Member Baru OVEnoma');
    }

    public function test_admin_can_crud_rewards_and_cannot_delete_redeemed_reward(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');

        // Non-admin blocked
        $this->actingAs($customer)
            ->post(route('admin.loyalty.rewards.store'), [
                'name' => 'Unauthorized Reward',
                'points_required' => 10,
                'stock' => 5,
            ])
            ->assertStatus(403);

        // Create
        $this->actingAs($admin)
            ->post(route('admin.loyalty.rewards.store'), [
                'name' => 'Gratis Brioche Bun',
                'description' => '1 pcs brioche hangat',
                'points_required' => 15,
                'stock' => 8,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.loyalty.index'));

        $reward = Reward::where('name', 'Gratis Brioche Bun')->firstOrFail();
        $this->assertTrue($reward->is_active);

        // Update
        $this->actingAs($admin)
            ->put(route('admin.loyalty.rewards.update', $reward), [
                'name' => 'Gratis Brioche Special',
                'description' => 'Brioche panggang mentega Prancis',
                'points_required' => 18,
                'stock' => 12,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.loyalty.index'));

        $reward->refresh();
        $this->assertSame('Gratis Brioche Special', $reward->name);
        $this->assertSame(18, (int) $reward->points_required);
        $this->assertSame(12, (int) $reward->stock);

        // Toggle inactive & active back
        $this->actingAs($admin)
            ->patch(route('admin.loyalty.rewards.toggle', $reward))
            ->assertRedirect(route('admin.loyalty.index'));
        $this->assertFalse($reward->fresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.loyalty.rewards.toggle', $reward))
            ->assertRedirect(route('admin.loyalty.index'));
        $this->assertTrue($reward->fresh()->is_active);

        // Cannot delete if redeemed
        $account = LoyaltyAccount::create(['user_id' => $customer->id, 'points_balance' => 30]);
        $this->actingAs($customer)->post(route('loyalty.redeem', $reward->id))->assertRedirect();

        $this->actingAs($admin)
            ->delete(route('admin.loyalty.rewards.destroy', $reward))
            ->assertRedirect(route('admin.loyalty.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('rewards', ['id' => $reward->id]);

        // Unredeemed reward can be deleted cleanly
        $unused = Reward::create([
            'name' => 'Reward Sementara',
            'points_required' => 10,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.loyalty.rewards.destroy', $unused))
            ->assertRedirect(route('admin.loyalty.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('rewards', ['id' => $unused->id]);
    }

    public function test_checkout_lists_active_promotions_and_homepage_links_to_loyalty_card(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(60000);
        $this->createSlot();

        Promotion::create([
            'code' => 'OVENOMA10',
            'name' => 'Diskon 10% OVEnoma',
            'description' => 'Diskon 10% semua produk',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'minimum_order' => 50000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Lihat &amp; Tukar Reward', false)
            ->assertSee(route('loyalty.index'), false);

        $this->actingAs($customer)
            ->get(route('checkout', $product))
            ->assertOk()
            ->assertSee('Pilih Promo / Voucher Reward (1 tersedia)')
            ->assertSee('OVENOMA10')
            ->assertSee('Diskon 10% OVEnoma')
            ->assertSee('Min. Rp 50.000');
    }

    public function test_voucher_reward_flow_checkout_exclusivity_and_cancellation_restore(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(50000);
        $slot = $this->createSlot();

        Promotion::create([
            'code' => 'OVENOMA10',
            'name' => 'Diskon 10% OVEnoma',
            'description' => 'Diskon 10% semua produk',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'minimum_order' => 40000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
            'is_active' => true,
        ]);

        // Admin validates percentage <= 100 and creates fixed voucher reward
        $this->actingAs($admin)
            ->post(route('admin.loyalty.rewards.store'), [
                'name' => 'Voucher Tidak Valid',
                'reward_type' => 'voucher',
                'discount_type' => 'percentage',
                'discount_value' => 150,
                'points_required' => 10,
                'stock' => 5,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('discount_value');

        $this->actingAs($admin)
            ->post(route('admin.loyalty.rewards.store'), [
                'name' => 'Voucher Potongan Rp 15.000',
                'description' => 'Potongan Rp 15.000 saat checkout',
                'reward_type' => 'voucher',
                'discount_type' => 'fixed',
                'discount_value' => 15000,
                'points_required' => 30,
                'stock' => 10,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.loyalty.index'));

        $voucherReward = Reward::where('name', 'Voucher Potongan Rp 15.000')->firstOrFail();
        LoyaltyAccount::create(['user_id' => $customer->id, 'points_balance' => 40]);

        // Redeeming a voucher reward marks it immediately approved
        $this->actingAs($customer)
            ->post(route('loyalty.redeem', $voucherReward->id))
            ->assertRedirect(route('loyalty.index'));

        $redemption = RewardRedemption::where('reward_id', $voucherReward->id)->firstOrFail();
        $this->assertSame('approved', $redemption->status);

        // Checkout dropdown lists both voucher reward and store promo
        $this->actingAs($customer)
            ->get(route('checkout', $product))
            ->assertOk()
            ->assertSee('Pilih Promo / Voucher Reward (2 tersedia)')
            ->assertSee('Voucher Reward Saya (Loyalty)')
            ->assertSee('Voucher Potongan Rp 15.000')
            ->assertSee('Promo &amp; Diskon Toko', false);

        // Preview rejects using BOTH promo code and voucher reward simultaneously
        $this->actingAs($customer)
            ->postJson(route('checkout.promo-preview'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 1,
                'promo_code' => 'OVENOMA10',
                'reward_redemption_id' => $redemption->id,
            ])
            ->assertStatus(422);

        // Preview voucher calculates 50.000 - 15.000 = 35.000 net subtotal + 11% PPN (3.850) = 38.850
        $this->actingAs($customer)
            ->postJson(route('checkout.promo-preview'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 1,
                'promo_code' => '',
                'reward_redemption_id' => $redemption->id,
            ])
            ->assertOk()
            ->assertJsonPath('discount_source', 'voucher')
            ->assertJsonPath('totals.discount_amount', 15000)
            ->assertJsonPath('totals.net_subtotal', 35000)
            ->assertJsonPath('totals.total_amount', 38850);

        // Store order with voucher marks redemption completed and rejects combining with promo
        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 1,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'pickup_slot_id' => $slot->id,
                'promo_code' => 'OVENOMA10',
                'reward_redemption_id' => $redemption->id,
            ])
            ->assertSessionHasErrors('promo_code');

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 1,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'pickup_slot_id' => $slot->id,
                'reward_redemption_id' => $redemption->id,
            ])
            ->assertRedirect();

        $order = Order::query()->where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame($redemption->id, $order->reward_redemption_id);
        $this->assertEquals(15000.0, (float) $order->discount_amount);
        $this->assertEquals(38850.0, (float) $order->total_amount);
        $this->assertSame('completed', $redemption->fresh()->status);

        // Cannot reuse an already-completed voucher
        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'mode' => 'direct',
                'product_id' => $product->id,
                'quantity' => 1,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'pickup_slot_id' => $slot->id,
                'reward_redemption_id' => $redemption->id,
            ])
            ->assertSessionHasErrors('reward_redemption_id');

        // Cancelling the pending order restores the voucher back to 'approved'
        $this->actingAs($customer)
            ->post(route('orders.cancel', $order))
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->order_status);
        $this->assertSame('approved', $redemption->fresh()->status);
    }
}
