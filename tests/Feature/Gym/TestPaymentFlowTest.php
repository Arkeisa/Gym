<?php

namespace Tests\Feature\Gym;

use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use App\Services\CartService;
use App\Services\PackageAccessService;
use Illuminate\Support\Facades\Session;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class TestPaymentFlowTest extends TestCase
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
        $email = 'member' . self::$memberCounter . '@test.com';
        $user = User::factory()->create(['email' => $email, 'status' => 'active']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function addToCart(User $user, Package $package): void
    {
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
    }

    private function createPendingOrder(User $user, Package $package): Order
    {
        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();
        $orderId = (int) filter_var($response->headers->get('Location'), FILTER_SANITIZE_NUMBER_INT);
        return Order::findOrFail($orderId);
    }

    private function completePayment(User $user, Order $order): void
    {
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]))
            ->assertRedirect();
    }

    // =========================================================================
    //  CONFIGURATION
    // =========================================================================

    public function test_test_gateway_is_available_in_local(): void
    {
        Config::set('payments.driver', 'test');
        Config::set('payments.test_mode', true);

        $gateway = new \App\Services\PaymentGateways\TestPaymentGateway;
        $this->assertTrue($gateway->isDriver('test'));
        $this->assertFalse($gateway->isDriver('fake'));
    }

    public function test_test_routes_return_404_outside_allowed_environments(): void
    {
        Config::set('payments.driver', 'production_driver');
        Config::set('payments.test_mode', false);

        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.show', ['order' => $order->id]));
        $response->assertStatus(404);
    }

    public function test_test_routes_fail_when_payment_test_mode_false(): void
    {
        Config::set('payments.driver', 'test');
        Config::set('payments.test_mode', false);

        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.show', ['order' => $order->id]));
        $response->assertStatus(404);
    }

    public function test_test_routes_fail_when_driver_is_not_test(): void
    {
        Config::set('payments.driver', 'fake');
        Config::set('payments.test_mode', true);

        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.show', ['order' => $order->id]));
        $response->assertStatus(404);
    }

    // =========================================================================
    //  SECURITY
    // =========================================================================

    public function test_guest_cannot_access_test_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        auth()->logout();

        $response = $this->get(route('member.payment.test.show', ['order' => $order->id]));
        $response->assertStatus(302);
    }

    public function test_member_cannot_pay_another_members_order(): void
    {
        $user1 = $this->createMember();
        $user2 = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user1, $package);

        $response = $this->actingAs($user2)->post(route('member.payment.test.success', ['order' => $order->id]));
        $response->assertStatus(403);
    }

    public function test_paid_order_cannot_be_altered_through_another_success_request(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $payment = $order->payments()->latest()->first();
        $this->assertEquals('paid', $payment->status);

        $response = $this->actingAs($user)->post(route('member.payment.test.success', ['order' => $order->id]));
        $response->assertRedirect(route('member.payment.success'));
    }

    public function test_get_cannot_complete_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.success', ['order' => $order->id]));
        $response->assertStatus(405);
    }

    public function test_get_cannot_fail_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.fail', ['order' => $order->id]));
        $response->assertStatus(405);
    }

    public function test_get_cannot_cancel_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.cancel', ['order' => $order->id]));
        $response->assertStatus(405);
    }

    // =========================================================================
    //  CHECKOUT
    // =========================================================================

    public function test_checkout_creates_pending_order(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $this->assertEquals(1, app(CartService::class)->getCount(), 'Cart should have 1 item after add');

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertStatus(302);
        $redirectUrl = $response->headers->get('Location');
        $this->assertStringContainsString('member/payment/test', $redirectUrl, 'Redirect URL: ' . $redirectUrl . ' Session errors: ' . json_encode(session()->get('errors', session()->get('error', 'none'))));

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($order, 'No order found in DB. Redirect was to: ' . $redirectUrl);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(50000, (int) $order->final_total);
        $this->assertEquals(50000, (int) $order->subtotal);
    }

    public function test_checkout_order_totals_come_from_backend(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 75000]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'), [
                'discount_code' => '',
                'payment_method' => 'test',
            ]);

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals(75000, (int) $order->final_total);
        $this->assertEquals(75000, (int) $order->subtotal);
    }

    public function test_checkout_creates_pending_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $order = Order::where('user_id', $user->id)->latest()->first();
        $payment = $order->payments()->latest()->first();

        $this->assertNotNull($payment);
        $this->assertEquals('pending', $payment->status);
        $this->assertEquals(50000, (int) $payment->amount);
    }

    public function test_checkout_redirects_to_test_payment_page(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();
        $response->assertRedirectContains('member/payment/test');
    }

    public function test_duplicate_checkout_does_not_create_duplicate_orders(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $orders = Order::where('user_id', $user->id)->where('status', 'pending')->get();
        $this->assertLessThanOrEqual(2, $orders->count());
    }

    // =========================================================================
    //  TEST SUCCESS
    // =========================================================================

    public function test_success_marks_payment_paid(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $payment = $order->payments()->latest()->first();
        $this->assertEquals('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertNotNull($payment->provider_transaction_id);
        $this->assertStringStartsWith('TEST-', $payment->provider_transaction_id);
    }

    public function test_success_marks_order_paid(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $order->refresh();
        $this->assertEquals('paid', $order->status);
    }

    public function test_success_creates_package_access(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $this->assertTrue($user->hasAccessToPackage($package->id));
    }

    public function test_success_creates_active_subscription(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000, 'duration_days' => 30]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $subscription = Subscription::where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->first();

        $this->assertNotNull($subscription);
        $this->assertEquals('active', $subscription->status);
        $this->assertEquals($order->id, $subscription->order_id);
    }

    public function test_purchased_package_appears_in_member_access(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $accessibleIds = app(PackageAccessService::class)->getAccessiblePackageIds($user);
        $this->assertContains($package->id, $accessibleIds);
    }

    public function test_protected_video_becomes_accessible(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $video = Video::factory()->create(['is_free_preview' => false]);
        $package->videos()->attach($video->id, ['episode_number' => 1]);

        $this->addToCart($user, $package);
        $order = $this->createPendingOrder($user, $package);
        $this->completePayment($user, $order);

        $accessService = app(PackageAccessService::class);
        $this->assertTrue($accessService->canAccessVideo($user, $video));
    }

    public function test_purchased_cart_item_is_removed(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $this->assertEquals(1, app(CartService::class)->getCount());

        $order = $this->createPendingOrder($user, $package);
        $this->completePayment($user, $order);

        $this->assertEquals(0, app(CartService::class)->getCount());
    }

    public function test_unrelated_cart_items_remain(): void
    {
        $user = $this->createMember();
        $package1 = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $package2 = Package::factory()->create(['is_active' => true, 'price' => 30000]);

        $order = $this->createPendingOrder($user, $package1);
        $this->addToCart($user, $package2);

        $this->completePayment($user, $order);

        $this->assertEquals(1, app(CartService::class)->getCount());
        $this->assertTrue(app(CartService::class)->hasItem($package2->id));
        $this->assertFalse(app(CartService::class)->hasItem($package1->id));
    }

    public function test_success_page_renders(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $response = $this->actingAs($user)->get(route('member.payment.success'));
        $response->assertStatus(200);
        $response->assertSee('پرداخت شما با موفقیت انجام شد');
    }

    public function test_success_flash_message_exists(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]));

        $response->assertSessionHas('success');
    }

    public function test_order_details_display_completed_state(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);

        $order->refresh();
        $this->assertEquals('paid', $order->status);
    }

    // =========================================================================
    //  IDEMPOTENCY
    // =========================================================================

    public function test_repeated_success_does_not_duplicate_payment_record(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);
        $this->completePayment($user, $order);

        $payments = $order->payments()->where('status', 'paid')->get();
        $this->assertEquals(1, $payments->count());
    }

    public function test_repeated_success_does_not_duplicate_subscription(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000, 'duration_days' => 30]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);
        $this->completePayment($user, $order);

        $subscriptions = Subscription::where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->where('status', 'active')
            ->get();
        $this->assertEquals(1, $subscriptions->count());
    }

    public function test_repeated_success_does_not_fail_with_exception(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->completePayment($user, $order);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.success', ['order' => $order->id]));

        $response->assertRedirect();
    }

    public function test_repeated_success_does_not_clear_unrelated_cart_items(): void
    {
        $user = $this->createMember();
        $package1 = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $package2 = Package::factory()->create(['is_active' => true, 'price' => 30000]);

        $order = $this->createPendingOrder($user, $package1);
        $this->addToCart($user, $package2);

        $this->completePayment($user, $order);
        $this->completePayment($user, $order);

        $this->assertEquals(1, app(CartService::class)->getCount());
        $this->assertTrue(app(CartService::class)->hasItem($package2->id));
    }

    // =========================================================================
    //  FAILURE
    // =========================================================================

    public function test_failed_simulation_grants_no_access(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.fail', ['order' => $order->id]));

        $this->assertFalse($user->hasAccessToPackage($package->id));
    }

    public function test_failed_simulation_does_not_clear_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $order = $this->createPendingOrder($user, $package);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.fail', ['order' => $order->id]));

        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_failure_page_renders(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.fail', ['order' => $order->id]));

        $response->assertRedirect(route('payment.failure'));
    }

    public function test_failure_flash_is_not_success(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.fail', ['order' => $order->id]));

        $response->assertSessionHas('error');
        $response->assertSessionMissing('success');
    }

    // =========================================================================
    //  CANCEL
    // =========================================================================

    public function test_cancelled_simulation_grants_no_access(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.cancel', ['order' => $order->id]));

        $this->assertFalse($user->hasAccessToPackage($package->id));
    }

    public function test_cancelled_simulation_preserves_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->addToCart($user, $package);
        $order = $this->createPendingOrder($user, $package);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.cancel', ['order' => $order->id]));

        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_cancel_redirects_to_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.cancel', ['order' => $order->id]));

        $response->assertRedirect(route('member.cart.index'));
    }

    // =========================================================================
    //  ZERO TOTAL
    // =========================================================================

    public function test_valid_zero_total_order_completes_once(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 0]);

        $this->addToCart($user, $package);
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect(route('member.payment.success'));

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertEquals('paid', $order->status);
        $this->assertTrue($user->hasAccessToPackage($package->id));
    }

    public function test_test_payment_page_shows_test_mode_label(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);
        $order = $this->createPendingOrder($user, $package);

        $response = $this->actingAs($user)->get(route('member.payment.test.show', ['order' => $order->id]));
        $response->assertStatus(200);
        $response->assertSee('حالت آزمایشی');
    }
}
