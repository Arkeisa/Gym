<?php

namespace Tests\Feature\Gym;

use App\Models\Discount;
use App\Models\DiscountUsage;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class DiscountCheckoutTest extends TestCase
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
        $user = User::factory()->create(['email' => 'member' . self::$memberCounter . '@test.com', 'status' => 'active']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function createDiscount(array $overrides = []): Discount
    {
        return Discount::create(array_merge([
            'code' => 'SUMMER' . rand(1000, 9999),
            'description' => 'تخفیف تستی',
            'percentage' => 10,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'is_active' => true,
            'min_order_amount' => null,
            'max_uses' => null,
            'used_count' => 0,
        ], $overrides));
    }

    private function addToCart(User $user, Package $package): void
    {
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
    }

    private function applyDiscountFromCart(User $user, Discount $discount): void
    {
        $this->actingAs($user)->post(route('member.cart.discount'), ['code' => $discount->code]);
    }

    // =========================================================================
    //  CART APPLY / REMOVE
    // =========================================================================

    public function test_apply_discount_from_cart_persists_to_session(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount();

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $cart = app(CartService::class);
        $this->assertTrue($cart->hasAppliedDiscount());
        $this->assertSame($discount->id, $cart->getAppliedDiscount()->id);
    }

    public function test_apply_discount_returns_error_for_invalid_code(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.cart.discount'), ['code' => 'NOPE']);

        $response->assertRedirect(route('member.cart.index'));
        $response->assertSessionHas('error');
        $this->assertFalse(app(CartService::class)->hasAppliedDiscount());
    }

    public function test_apply_discount_rejected_when_below_min_order_amount(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $discount = $this->createDiscount(['min_order_amount' => 100000]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.cart.discount'), ['code' => $discount->code]);

        $response->assertRedirect(route('member.cart.index'));
        $response->assertSessionHas('error');
        $this->assertFalse(app(CartService::class)->hasAppliedDiscount());
    }

    public function test_remove_discount_clears_session(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount();

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->assertTrue(app(CartService::class)->hasAppliedDiscount());

        $this->actingAs($user)->delete(route('member.cart.discount.remove'));

        $this->assertFalse(app(CartService::class)->hasAppliedDiscount());
    }

    public function test_cart_page_shows_applied_discount_and_final_total(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $response = $this->actingAs($user)->get(route('member.cart.index'));

        $response->assertOk();
        $response->assertSee('کد تخفیف ' . $discount->code);
        $response->assertSee('مبلغ قابل پرداخت');
    }

    public function test_checkout_page_shows_session_discount_prefilled(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $response = $this->actingAs($user)->get(route('member.checkout.show'));

        $response->assertOk();
        $response->assertSee($discount->code);
        $response->assertSee('پرداخت');
    }

    // =========================================================================
    //  CHECKOUT SNAPSHOT
    // =========================================================================

    public function test_checkout_snapshots_session_discount_into_order(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals(200000, (int) $order->subtotal);
        $this->assertEquals(20000, (int) $order->discount_amount);
        $this->assertEquals(180000, (int) $order->final_total);
        $this->assertSame($discount->id, $order->discount_code_id);
        $this->assertSame($discount->code, $order->discount_code);
        $this->assertEquals(10.0, (float) $order->discount_percentage);
    }

    public function test_checkout_does_not_consume_discount_until_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount();

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $this->assertEquals(0, $discount->fresh()->used_count);
        $this->assertDatabaseCount('discount_usages', 0);
    }

    public function test_forged_invalid_discount_code_is_ignored_at_checkout(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 75000]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'), ['discount_code' => 'FORGED123']);

        $response->assertRedirect();

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals(75000, (int) $order->final_total);
        $this->assertEquals(0, (int) $order->discount_amount);
        $this->assertNull($order->discount_code_id);
    }

    public function test_expired_discount_in_session_is_not_applied_at_checkout(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['end_date' => now()->subDay()->toDateString()]);

        $this->addToCart($user, $package);

        $cart = app(CartService::class);
        $cart->applyDiscount($discount);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals(200000, (int) $order->final_total);
        $this->assertNull($order->discount_code_id);
    }

    public function test_max_uses_reached_discount_cannot_be_applied_from_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['max_uses' => 5, 'used_count' => 5]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.cart.discount'), ['code' => $discount->code]);

        $response->assertRedirect(route('member.cart.index'));
        $response->assertSessionHas('error');
        $this->assertFalse(app(CartService::class)->hasAppliedDiscount());
    }

    // =========================================================================
    //  CHECKOUT SNAPSHOT
    // =========================================================================
    //  USAGE ACCOUNTING ON PAYMENT SUCCESS
    // =========================================================================

    public function test_discount_usage_recorded_on_successful_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $order = Order::where('user_id', $user->id)->latest()->first();

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]));

        $this->assertDatabaseHas('discount_usages', [
            'discount_id' => $discount->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'discount_amount' => 20000,
        ]);
        $this->assertEquals(1, $discount->fresh()->used_count);
    }

    public function test_repeated_success_records_discount_usage_once(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount(['percentage' => 10]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $order = Order::where('user_id', $user->id)->latest()->first();

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]));

        $this->assertEquals(1, DiscountUsage::where('order_id', $order->id)->count());
        $this->assertEquals(1, $discount->fresh()->used_count);
    }

    public function test_failed_payment_does_not_record_discount_usage(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 200000]);
        $discount = $this->createDiscount();

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $order = Order::where('user_id', $user->id)->latest()->first();

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.fail', ['order' => $order->id]));

        $this->assertDatabaseCount('discount_usages', 0);
        $this->assertEquals(0, $discount->fresh()->used_count);
    }

    public function test_zero_total_discount_order_completes_and_records_usage(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 100000]);
        $discount = $this->createDiscount(['percentage' => 100]);

        $this->addToCart($user, $package);
        $this->applyDiscountFromCart($user, $discount);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect(route('member.payment.success'));

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals('paid', $order->status);
        $this->assertEquals(0, (int) $order->final_total);

        $this->assertDatabaseHas('discount_usages', [
            'discount_id' => $discount->id,
            'order_id' => $order->id,
        ]);
        $this->assertEquals(1, $discount->fresh()->used_count);
    }
}
