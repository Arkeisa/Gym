<?php

namespace Tests\Feature\Gym;

use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create(['email' => 'member@test.com']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    public function test_payment_gateway_interface_exists(): void
    {
        $this->assertTrue(interface_exists(\App\Contracts\PaymentGatewayInterface::class));
    }

    public function test_fake_gateway_is_available(): void
    {
        $gateway = new \App\Services\PaymentGateways\FakePaymentGateway;

        $this->assertTrue($gateway->isDriver('fake'));
        $this->assertFalse($gateway->isDriver('zarinpal'));
    }

    public function test_fake_gateway_initiate_returns_url(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['price' => 50000]);
        $order = Order::factory()->create(['user_id' => $user->id, 'final_total' => 50000]);
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'amount' => 50000,
            'status' => 'pending',
        ]);

        $gateway = new \App\Services\PaymentGateways\FakePaymentGateway;
        $response = $gateway->initiate($payment);

        $this->assertTrue($response['success']);
        $this->assertStringContainsString('payment/callback', $response['redirect_url']);
        $this->assertNotEmpty($response['transaction_id']);
    }

    public function test_fake_gateway_verify_succeeds(): void
    {
        $gateway = new \App\Services\PaymentGateways\FakePaymentGateway;
        $request = new \Illuminate\Http\Request([
            'transaction_id' => 'fake_123',
        ]);

        $response = $gateway->verify($request);

        $this->assertTrue($response['success']);
        $this->assertEquals('fake_123', $response['transaction_id']);
    }

    public function test_zarinpal_gateway_is_available(): void
    {
        $gateway = new \App\Services\PaymentGateways\ZarinpalPaymentGateway;

        $this->assertTrue($gateway->isDriver('zarinpal'));
        $this->assertFalse($gateway->isDriver('fake'));
    }

    public function test_payment_success_page(): void
    {
        $response = $this->get(route('payment.success'));

        $response->assertStatus(200);
        $response->assertSee('پرداخت');
    }

    public function test_payment_failure_page(): void
    {
        $response = $this->get(route('payment.failure'));

        $response->assertStatus(200);
        $response->assertSee('پرداخت');
    }

    public function test_payment_callback_without_transaction(): void
    {
        $response = $this->get(route('payment.callback'));

        $response->assertStatus(302);
    }

    public function test_payment_callback_with_fake_gateway_and_valid_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['price' => 50000, 'duration_days' => 30]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'final_total' => 50000,
            'status' => 'pending',
        ]);
        $order->items()->create([
            'package_id' => $package->id,
            'package_name' => $package->name,
            'price' => 50000,
            'original_price' => 50000,
            'quantity' => 1,
            'image' => '',
            'title' => $package->name,
        ]);

        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'amount' => 50000,
            'status' => 'pending',
            'provider_transaction_id' => 'fake_' . $order->id . '_' . time(),
        ]);

        $response = $this->actingAs($user)->get(route('payment.callback', [
            'gateway' => 'fake',
            'transaction_id' => $payment->provider_transaction_id,
            'payment_id' => $payment->id,
        ]));

        $response->assertStatus(302);
    }

    public function test_payment_service_creates_pending_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['price' => 50000]);
        $order = Order::factory()->create(['user_id' => $user->id, 'final_total' => 50000]);

        $paymentService = app(\App\Services\PaymentService::class);
        $payment = $paymentService->createPayment($order, $user, ['provider' => 'fake']);

        $this->assertEquals('pending', $payment->status);
        $this->assertEquals($order->id, $payment->order_id);
        $this->assertEquals($user->id, $payment->user_id);
    }

    public function test_payment_service_can_mark_as_paid(): void
    {
        $user = $this->createMember();
        $order = Order::factory()->create(['user_id' => $user->id, 'final_total' => 50000]);
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $paymentService = app(\App\Services\PaymentService::class);
        $paymentService->markPaid($payment);

        $this->assertEquals('paid', $payment->fresh()->status);
        $this->assertEquals('paid', $order->fresh()->status);
    }

    public function test_checkout_requires_authentication(): void
    {
        $response = $this->post(route('checkout.initiate'), [
            'payment_method' => 'fake',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_checkout_with_empty_cart_redirects(): void
    {
        $user = $this->createMember();

        $response = $this->actingAs($user)->post(route('checkout.initiate'), [
            'payment_method' => 'fake',
        ]);

        $response->assertRedirect(route('member.cart.index'));
    }

    public function test_zero_price_checkout_works_directly(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['price' => 0, 'is_active' => true]);

        $cart = app(CartService::class);
        $cart->addItem($package);

        $response = $this->actingAs($user)->post(route('checkout.initiate'), [
            'payment_method' => 'fake',
        ]);

        $response->assertStatus(302);
    }
}
