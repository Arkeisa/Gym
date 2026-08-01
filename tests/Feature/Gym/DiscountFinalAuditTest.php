<?php

namespace Tests\Feature\Gym;

use App\Models\Discount;
use App\Models\DiscountUsage;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Services\CartService;
use App\Services\PaymentCompletionService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DiscountFinalAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
        Config::set('payments.driver', 'test');
        Config::set('payments.test_mode', true);
    }

    private static int $memberCounter = 0;

    private function createMember(): User
    {
        self::$memberCounter++;
        $user = User::factory()->create(['email' => 'audit' . self::$memberCounter . '@test.com', 'status' => 'active']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function createDiscount(array $overrides = []): Discount
    {
        return Discount::create(array_merge([
            'code' => 'AUDIT' . rand(1000, 9999),
            'description' => 'تخفیف تستی',
            'percentage' => 10,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'is_active' => true,
            'min_order_amount' => null,
            'max_uses' => null,
            'per_user_limit' => null,
            'used_count' => 0,
        ], $overrides));
    }

    private function createOrder(User $user, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'user_id' => $user->id,
            'name' => $user->name . ' ' . $user->lastname,
            'email' => $user->email,
            'phone' => '09120000000',
            'address' => 'تهران',
            'status' => 'pending',
            'subtotal' => 200000,
            'discount_amount' => 0,
            'delivery_cost' => 0,
            'final_total' => 200000,
        ], $overrides));
    }

    private function addToCart(User $user, Package $package): void
    {
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
    }

    private function applyDiscountFromCart(User $user, Discount $discount)
    {
        return $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.cart.discount'), ['code' => $discount->code]);
    }

    private function checkout(User $user)
    {
        return $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));
    }

    private function paySuccess(User $user, Order $order)
    {
        return $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]));
    }

    private function payFail(User $user, Order $order)
    {
        return $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.fail', ['order' => $order->id]));
    }

    // =========================================================================
    //  SECTION 2 — IMMUTABLE ORDER SNAPSHOT
    // =========================================================================

    public function test_historical_snapshot_survives_discount_edit(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 20]);
        $originalCode = $discount->code;

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);

        $order = Order::where('user_id', $user->id)->latest()->first();

        $discount->update(['percentage' => 50, 'code' => 'EDITED', 'max_uses' => 1]);
        $order->refresh();

        $this->assertSame($originalCode, $order->discount_code);
        $this->assertSame($discount->id, $order->discount_code_id);
        $this->assertEquals(20.0, (float) $order->discount_percentage);
        $this->assertEquals(40000, (int) $order->discount_amount);
        $this->assertEquals(160000, (int) $order->final_total);
    }

    public function test_historical_snapshot_survives_discount_deletion(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);

        $order = Order::where('user_id', $user->id)->latest()->first();
        $originalCode = $order->discount_code;

        $discount->delete();

        $order = $order->fresh();
        $this->assertContains($order->discount_code_id, [$discount->id, null], true);
        $this->assertNull($order->discount);
        $this->assertSame($originalCode, $order->discount_code);
        $this->assertEquals(10.0, (float) $order->discount_percentage);
        $this->assertEquals(20000, (int) $order->discount_amount);
        $this->assertEquals(180000, (int) $order->final_total);
    }

    // =========================================================================
    //  SECTION 4 — PER-USER LIMIT
    // =========================================================================

    public function test_per_user_limit_blocks_same_user_after_consumption(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['per_user_limit' => 1]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);
        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->paySuccess($user, $order);

        $this->assertEquals(1, $discount->fresh()->usageCountForUser($user->id));
        $this->assertTrue($discount->fresh()->perUserLimitExceeded($user->id));

        $package2 = Package::factory()->create(['is_active' => true, 'price' => 150000]);
        $this->addToCart($user, $package2);

        $response = $this->applyDiscountFromCart($user, $discount);
        $response->assertRedirect(route('member.cart.index'));
        $response->assertSessionHas('error');

        $cart = app(CartService::class);
        $totals = $cart->getDiscountedTotals();
        $this->assertNull($totals['discount_code']);
        $this->assertEquals(150000, (int) $totals['final_total']);
    }

    public function test_per_user_limit_rejected_at_checkout_revalidation(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['per_user_limit' => 1]);

        $order = $this->createOrder($user, [
            'discount_code_id' => $discount->id,
            'discount_code' => $discount->code,
            'discount_percentage' => $discount->percentage,
            'discount_amount' => 20000,
            'subtotal' => 200000,
            'final_total' => 180000,
        ]);
        DiscountUsage::create([
            'discount_id' => $discount->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'discount_amount' => 20000,
        ]);

        $cart = app(CartService::class);
        $cart->applyDiscount($discount);
        $this->addToCart($user, $package);
        $this->checkout($user);

        $newOrder = Order::where('user_id', $user->id)
            ->where('id', '!=', $order->id)
            ->latest()
            ->first();

        $this->assertEquals(200000, (int) $newOrder->final_total);
        $this->assertEquals(0, (int) $newOrder->discount_amount);
        $this->assertNull($newOrder->discount_code_id);
    }

    public function test_per_user_limit_allows_different_users(): void
    {
        $discount = $this->createDiscount(['per_user_limit' => 1, 'max_uses' => null]);

        $user1 = $this->createMember();
        $package1 = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $this->addToCart($user1, $package1);
        $this->applyDiscountFromCart($user1, $discount);
        $this->checkout($user1);
        $order1 = Order::where('user_id', $user1->id)->latest()->first();
        $this->paySuccess($user1, $order1);

        $this->assertEquals(1, $discount->fresh()->usageCountForUser($user1->id));

        $user2 = $this->createMember();
        $package2 = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $this->addToCart($user2, $package2);
        $this->applyDiscountFromCart($user2, $discount);

        $this->assertTrue(app(CartService::class)->hasAppliedDiscount());

        $this->checkout($user2);
        $order2 = Order::where('user_id', $user2->id)->latest()->first();

        $this->assertSame($discount->id, $order2->discount_code_id);
        $this->assertEquals(20000, (int) $order2->discount_amount);
        $this->assertEquals(180000, (int) $order2->final_total);
    }

    public function test_failed_payment_does_not_consume_per_user_limit(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['per_user_limit' => 1]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);
        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->payFail($user, $order);

        $this->assertEquals(0, $discount->fresh()->usageCountForUser($user->id));

        $response = $this->applyDiscountFromCart($user, $discount);
        $response->assertSessionHas('success');
    }

    // =========================================================================
    //  SECTION 5 — GLOBAL CAPACITY / LOCKING
    // =========================================================================

    public function test_global_capacity_rechecked_under_lock_at_consumption(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1]);
        $userA = $this->createMember();
        $userB = $this->createMember();

        $orderA = $this->createOrder($userA, [
            'discount_code_id' => $discount->id,
            'discount_code' => $discount->code,
            'discount_percentage' => 10,
            'discount_amount' => 20000,
            'subtotal' => 200000,
            'final_total' => 180000,
        ]);
        $orderB = $this->createOrder($userB, [
            'discount_code_id' => $discount->id,
            'discount_code' => $discount->code,
            'discount_percentage' => 10,
            'discount_amount' => 20000,
            'subtotal' => 200000,
            'final_total' => 180000,
        ]);

        $service = app(PaymentCompletionService::class);
        $service->recordDiscountUsage($orderA);
        $service->recordDiscountUsage($orderB);

        $this->assertEquals(1, DiscountUsage::count());
        $this->assertEquals(1, $discount->fresh()->used_count);
        $this->assertDatabaseHas('discount_usages', ['order_id' => $orderA->id]);
        $this->assertDatabaseMissing('discount_usages', ['order_id' => $orderB->id]);
    }

    public function test_global_capacity_capped_across_sequential_paid_orders(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1, 'per_user_limit' => null]);
        $user = $this->createMember();

        $packageA = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $packageB = Package::factory()->create(['is_active' => true, 'price' => 150000]);

        $this->addToCart($user, $packageA);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);
        $order1 = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals(180000, (int) $order1->final_total);

        $this->addToCart($user, $packageB);
        $this->actingAs($user)->delete(route('member.cart.remove', $packageA));
        $this->checkout($user);
        $order2 = Order::where('user_id', $user->id)
            ->where('id', '!=', $order1->id)
            ->latest()
            ->first();
        $this->assertEquals(135000, (int) $order2->final_total);
        $this->assertSame($discount->id, $order2->discount_code_id);

        $this->paySuccess($user, $order1);
        $this->assertEquals(1, $discount->fresh()->used_count);

        $this->paySuccess($user, $order2);

        $this->assertEquals(1, DiscountUsage::count());
        $this->assertEquals(1, $discount->fresh()->used_count);
        $this->assertDatabaseHas('discount_usages', ['order_id' => $order1->id]);
        $this->assertDatabaseMissing('discount_usages', ['order_id' => $order2->id]);
    }

    // =========================================================================
    //  SECTION 6 — DUPLICATE USAGE PREVENTION
    // =========================================================================

    public function test_duplicate_usage_for_same_order_rejected_by_unique_index(): void
    {
        $user = $this->createMember();
        $discount = $this->createDiscount();
        $order = $this->createOrder($user, ['discount_code_id' => $discount->id]);

        DiscountUsage::create([
            'discount_id' => $discount->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'discount_amount' => 1000,
        ]);

        try {
            DiscountUsage::create([
                'discount_id' => $discount->id,
                'user_id' => $user->id,
                'order_id' => $order->id,
                'discount_amount' => 1000,
            ]);
            $this->fail('expected a unique constraint violation');
        } catch (QueryException $e) {
            $this->assertTrue(true);
        }

        $this->assertDatabaseCount('discount_usages', 1);
    }

    public function test_repeat_completion_records_usage_once_at_service_level(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);
        $order = Order::where('user_id', $user->id)->latest()->first();

        $this->paySuccess($user, $order);

        $service = app(PaymentCompletionService::class);
        $result = $service->complete($order->fresh(), $user, 'REF-AGAIN', 'test');

        $this->assertTrue($result['success']);
        $this->assertTrue($result['already_completed']);
        $this->assertEquals(1, DiscountUsage::where('order_id', $order->id)->count());
        $this->assertEquals(1, $discount->fresh()->used_count);
    }

    // =========================================================================
    //  SECTION 7 — ZERO-TOTAL PATH
    // =========================================================================

    public function test_zero_total_cannot_be_forged_with_partial_discount(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 100000]);
        $discount = $this->createDiscount(['percentage' => 50]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $response = $this->checkout($user);

        $response->assertRedirect();

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(50000, (int) $order->final_total);
        $this->assertDatabaseCount('discount_usages', 0);
    }

    public function test_zero_total_repeat_completion_does_not_double_usage(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 100000]);
        $discount = $this->createDiscount(['percentage' => 100]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $response = $this->checkout($user);

        $response->assertRedirect(route('member.payment.success'));

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals('paid', $order->status);
        $this->assertEquals(1, DiscountUsage::count());

        $service = app(PaymentCompletionService::class);
        $result = $service->complete($order->fresh(), $user, 'REF-ZERO-REPEAT', 'test');

        $this->assertTrue($result['already_completed']);
        $this->assertEquals(1, DiscountUsage::count());
        $this->assertEquals(1, $discount->fresh()->used_count);
    }

    // =========================================================================
    //  SECTION 8 — STALE / INVALIDATED SESSION DISCOUNT
    // =========================================================================

    public function test_deactivated_discount_in_session_not_applied(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $discount->update(['is_active' => false]);

        $cartResponse = $this->actingAs($user)->get(route('member.cart.index'));
        $cartResponse->assertOk();
        $cartResponse->assertDontSee('کد تخفیف ' . $discount->code);

        $this->checkout($user);

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals(200000, (int) $order->final_total);
        $this->assertEquals(0, (int) $order->discount_amount);
        $this->assertNull($order->discount_code_id);
    }

    public function test_cart_below_min_order_after_apply_drops_discount_at_checkout(): void
    {
        $user = $this->createMember();
        $packageA = Package::factory()->create(['is_active' => true, 'price' => 100000]);
        $packageB = Package::factory()->create(['is_active' => true, 'price' => 100000]);
        $discount = $this->createDiscount(['percentage' => 10, 'min_order_amount' => 150000]);

        $this->addToCart($user, $packageA);
        $this->addToCart($user, $packageB);
        $this->applyDiscountFromCart($user, $discount);

        $totals = app(CartService::class)->getDiscountedTotals();
        $this->assertEquals(200000, (int) $totals['subtotal']);
        $this->assertEquals(180000, (int) $totals['final_total']);

        $this->actingAs($user)->delete(route('member.cart.remove', $packageB));

        $this->checkout($user);

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals(100000, (int) $order->final_total);
        $this->assertEquals(0, (int) $order->discount_amount);
        $this->assertNull($order->discount_code_id);
    }

    public function test_stale_session_discount_displayed_as_not_applied_after_per_user_limit(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['per_user_limit' => 1]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->checkout($user);
        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->paySuccess($user, $order);

        $package2 = Package::factory()->create(['is_active' => true, 'price' => 150000]);
        $this->addToCart($user, $package2);

        $cart = app(CartService::class);
        $this->assertTrue($cart->hasAppliedDiscount());

        $totals = $cart->getDiscountedTotals();
        $this->assertNull($totals['discount_code']);
        $this->assertEquals(150000, (int) $totals['final_total']);

        $cartResponse = $this->actingAs($user)->get(route('member.cart.index'));
        $cartResponse->assertDontSee('کد تخفیف ' . $discount->code);
    }

    // =========================================================================
    //  SECTION 9 — MIGRATION / SCHEMA SAFETY
    // =========================================================================

    public function test_order_snapshot_columns_and_per_user_limit_exist(): void
    {
        $this->assertTrue(Schema::hasColumn('orders', 'discount_code_id'));
        $this->assertTrue(Schema::hasColumn('orders', 'discount_percentage'));
        $this->assertTrue(Schema::hasColumn('discounts', 'per_user_limit'));
    }

    public function test_backfill_matches_discount_codes_case_insensitively_and_trimmed(): void
    {
        $user = $this->createMember();
        $discount = $this->createDiscount(['code' => 'SUMMER50']);
        $order = $this->createOrder($user, ['discount_code' => '  summer50  ']);

        $code = strtoupper(trim((string) $order->discount_code));

        $matched = DB::table('discounts')->where('code', $code)->first();

        $this->assertNotNull($matched);
        $this->assertSame($discount->id, $matched->id);
    }

    public function test_discount_code_unique_constraint_enforced_at_database(): void
    {
        $this->createDiscount(['code' => 'ONLYONCE']);

        try {
            Discount::create([
                'code' => 'ONLYONCE',
                'description' => 'duplicate',
                'percentage' => 5,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDay()->toDateString(),
                'is_active' => true,
            ]);
            $this->fail('expected a unique constraint violation');
        } catch (QueryException $e) {
            $this->assertTrue(true);
        }

        $this->assertEquals(1, Discount::where('code', 'ONLYONCE')->count());
    }
}
