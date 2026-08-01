<?php

namespace Tests\Feature\Gym;

use App\Models\Discount;
use App\Models\DiscountUsage;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Services\DiscountLifecycleService;
use App\Services\PaymentCompletionService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DiscountLifecycleTest extends TestCase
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
        $user = User::factory()->create([
            'email' => 'lifecycle' . self::$memberCounter . '@test.com',
            'status' => 'active',
        ]);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now(), 'phone' => '09120000000']);
        return $user->fresh();
    }

    private function createDiscount(array $overrides = []): Discount
    {
        return Discount::create(array_merge([
            'code' => 'LIFE' . rand(1000, 9999),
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

    private function createOrder(User $user, Discount $discount, array $overrides = []): Order
    {
        $discountAmount = round((float) $overrides['subtotal'] * ($discount->percentage / 100), 2);
        $finalTotal = max(0, (float) $overrides['subtotal'] - $discountAmount);

        return Order::create(array_merge([
            'user_id' => $user->id,
            'name' => $user->name . ' ' . $user->lastname,
            'email' => $user->email,
            'phone' => '09120000000',
            'address' => 'تهران',
            'status' => 'pending',
            'subtotal' => $overrides['subtotal'],
            'discount_amount' => $discountAmount,
            'delivery_cost' => 0,
            'final_total' => $finalTotal,
            'discount_code' => $discount->code,
            'discount_code_id' => $discount->id,
            'discount_percentage' => $discount->percentage,
        ], $overrides));
    }

    // =========================================================================
    //  1. max_uses=1: first reserving wins and consumes once
    // =========================================================================
    public function test_first_reservation_wins_and_consumes_once(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1]);
        $user = $this->createMember();
        $order = $this->createOrder($user, $discount, ['subtotal' => 200000]);

        $service = app(DiscountLifecycleService::class);

        $reservation = $service->reserveForOrder($order);
        $this->assertNotNull($reservation);
        $this->assertSame('reserved', $reservation->status);
        $this->assertEquals(0, $discount->fresh()->used_count);

        $this->assertTrue($service->consume($order));
        $this->assertSame('consumed', $reservation->fresh()->status);
        $this->assertEquals(1, $discount->fresh()->used_count);
        $this->assertEquals(1, DiscountUsage::where('order_id', $order->id)->count());
    }

    // =========================================================================
    //  2. second order cannot pay discounted after capacity reserved
    // =========================================================================
    public function test_second_order_cannot_claim_discount_after_first_reservation(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1]);
        $userA = $this->createMember();
        $userB = $this->createMember();
        $orderA = $this->createOrder($userA, $discount, ['subtotal' => 200000]);
        $orderB = $this->createOrder($userB, $discount, ['subtotal' => 150000]);

        $service = app(DiscountLifecycleService::class);

        $this->assertNotNull($service->reserveForOrder($orderA));
        $this->assertNull($service->reserveForOrder($orderB), 'second order should not reserve when capacity held');
        $this->assertTrue($service->consume($orderA));
        $this->assertEquals(1, $discount->fresh()->used_count);
        $this->assertDatabaseMissing('discount_usages', ['order_id' => $orderB->id]);

        // consume on orderB should also fail (no capacity)
        $this->assertFalse($service->consume($orderB));
        $this->assertEquals(1, DiscountUsage::where('discount_id', $discount->id)->count());
    }

    // =========================================================================
    //  3. failed payment releases reservation and frees capacity
    // =========================================================================
    public function test_failed_payment_releases_reservation_and_frees_capacity(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1]);
        $userA = $this->createMember();
        $userB = $this->createMember();
        $orderA = $this->createOrder($userA, $discount, ['subtotal' => 200000]);
        $orderB = $this->createOrder($userB, $discount, ['subtotal' => 150000]);

        // create pending payment for orderA (simulates initiate flow)
        Payment::create([
            'order_id' => $orderA->id,
            'user_id' => $userA->id,
            'provider' => 'test',
            'amount' => $orderA->final_total,
            'currency' => 'IRR',
            'status' => 'pending',
        ]);

        $service = app(DiscountLifecycleService::class);
        $this->assertNotNull($service->reserveForOrder($orderA));
        $this->assertNull($service->reserveForOrder($orderB), 'blocked while A holds slot');

        // mark payment failed via completion service
        $completion = app(PaymentCompletionService::class);
        $completion->fail($orderA, $userA, 'پرداخت ناموفق بود.');

        // reservation released
        $this->assertSame('released', DiscountUsage::where('order_id', $orderA->id)->first()->status);
        $this->assertEquals('failed', $orderA->payments()->latest()->first()->status);

        // capacity freed -> B can now reserve
        $this->assertNotNull($service->reserveForOrder($orderB));
        $this->assertTrue($service->consume($orderB));
        $this->assertEquals(1, $discount->fresh()->used_count);
    }

    // =========================================================================
    //  4. cancelled payment releases reservation
    // =========================================================================
    public function test_cancelled_payment_releases_reservation(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1]);
        $user = $this->createMember();
        $order = $this->createOrder($user, $discount, ['subtotal' => 200000]);

        Payment::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'provider' => 'test',
            'amount' => $order->final_total,
            'currency' => 'IRR',
            'status' => 'pending',
        ]);

        $service = app(DiscountLifecycleService::class);
        $this->assertNotNull($service->reserveForOrder($order));

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.payment.test.cancel', ['order' => $order->id]));

        $response->assertRedirect(route('member.cart.index'));

        $this->assertSame('released', DiscountUsage::where('order_id', $order->id)->first()->status);
        $this->assertEquals('failed', $order->payments()->latest()->first()->status);
    }

    // =========================================================================
    //  5. expired reservation no longer blocks capacity
    // =========================================================================
    public function test_expired_reservation_no_longer_blocks_capacity(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1]);
        $userA = $this->createMember();
        $userB = $this->createMember();
        $orderA = $this->createOrder($userA, $discount, ['subtotal' => 200000]);
        $orderB = $this->createOrder($userB, $discount, ['subtotal' => 150000]);

        $service = app(DiscountLifecycleService::class);
        $this->assertNotNull($service->reserveForOrder($orderA));

        // expire A's reservation (older than TTL)
        DiscountUsage::where('order_id', $orderA->id)
            ->update(['expires_at' => now()->subMinute()]);

        // B can now reserve (releaseExpired runs inside reserveForOrder)
        $this->assertNotNull($service->reserveForOrder($orderB));

        // A's row released
        $this->assertSame('released', DiscountUsage::where('order_id', $orderA->id)->first()->status);
        $this->assertEquals(0, $discount->fresh()->used_count);
    }

    // =========================================================================
    //  6. successful callback consumes reservation once
    // =========================================================================
    public function test_successful_callback_consumes_reservation_once(): void
    {
        $discount = $this->createDiscount();
        $user = $this->createMember();
        $order = $this->createOrder($user, $discount, ['subtotal' => 200000]);

        $service = app(DiscountLifecycleService::class);
        $this->assertTrue($service->consume($order)); // reserve+consume in one shot

        $usage = DiscountUsage::where('order_id', $order->id)->first();
        $this->assertNotNull($usage);
        $this->assertSame('consumed', $usage->status);
        $this->assertEquals(1, $discount->fresh()->used_count);
        $this->assertEquals(1, DiscountUsage::where('discount_id', $discount->id)->count());
    }

    // =========================================================================
    //  7. repeated callback does not double-consume
    // =========================================================================
    public function test_repeated_callback_does_not_double_consume(): void
    {
        $discount = $this->createDiscount();
        $user = $this->createMember();
        $order = $this->createOrder($user, $discount, ['subtotal' => 200000]);

        $service = app(DiscountLifecycleService::class);
        $this->assertTrue($service->consume($order));
        $this->assertTrue($service->consume($order)); // idempotent

        $this->assertEquals(1, DiscountUsage::where('order_id', $order->id)->count());
        $this->assertEquals(1, $discount->fresh()->used_count);
    }

    // =========================================================================
    //  8. per-user limit counts consumed + active reservations
    // =========================================================================
    public function test_per_user_limit_counts_consumed_and_active_reservations(): void
    {
        $discount = $this->createDiscount(['per_user_limit' => 2, 'max_uses' => null]);
        $user = $this->createMember();
        $order1 = $this->createOrder($user, $discount, ['subtotal' => 200000]);
        $order2 = $this->createOrder($user, $discount, ['subtotal' => 150000]);
        $order3 = $this->createOrder($user, $discount, ['subtotal' => 100000]);

        $service = app(DiscountLifecycleService::class);

        // first order reserves -> counts as 1
        $this->assertNotNull($service->reserveForOrder($order1));
        $this->assertEquals(1, $discount->usageCountForUser($user->id));

        // second order consumes -> counts as 2
        $this->assertTrue($service->consume($order2));
        $this->assertEquals(2, $discount->usageCountForUser($user->id));

        // per-user limit exceeded
        $this->assertTrue($discount->fresh()->perUserLimitExceeded($user->id));

        // third order cannot reserve
        $this->assertNull($service->reserveForOrder($order3));
    }

    // =========================================================================
    //  9. zero-total order consumes exactly one slot
    // =========================================================================
    public function test_zero_total_order_consumes_exactly_one_slot(): void
    {
        $discount = $this->createDiscount(['max_uses' => 1, 'percentage' => 100]);
        $userA = $this->createMember();
        $userB = $this->createMember();

        // orderA: 100% discount -> final_total = 0
        $orderA = $this->createOrder($userA, $discount, ['subtotal' => 100000]);
        // orderB: regular order
        $orderB = $this->createOrder($userB, $discount, ['subtotal' => 100000]);

        $service = app(DiscountLifecycleService::class);

        $this->assertTrue($service->consume($orderA)); // zero-total consumes one slot
        $this->assertEquals(1, $discount->fresh()->used_count);

        // no capacity left for B
        $this->assertFalse($service->consume($orderB));
        $this->assertEquals(1, DiscountUsage::where('discount_id', $discount->id)->count());
    }

    // =========================================================================
    //  10. Food Order uses the same lifecycle (API /api/v1/orders)
    // =========================================================================
    public function test_food_order_consumes_discount_through_shared_lifecycle(): void
    {
        // drop_legacy_tables migration drops 'carts' and 'food' on all drivers; ensure they exist
        if (!Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('userid');
                $table->string('title');
                $table->text('details')->nullable();
                $table->string('price');
                $table->string('image');
                $table->integer('quantity')->default(1);
                $table->timestamps();
                $table->foreign('userid')->references('id')->on('users')->onDelete('cascade');
            });
        }
        if (!Schema::hasTable('food')) {
            Schema::create('food', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('details')->nullable();
                $table->decimal('price', 12, 2);
                $table->string('image')->nullable();
                $table->string('category')->nullable();
                $table->timestamps();
            });
        }
        $user = $this->createMember();
        $discount = $this->createDiscount(['percentage' => 10]);

        // create cart items for food (Cart model with userid)
        \App\Models\Cart::create([
            'userid' => $user->id,
            'title' => 'Pizza',
            'details' => '',
            'price' => 100000,
            'image' => '',
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/orders', [
                'address' => 'Tehran, Valiasr St, No 123',
                'discount_code' => $discount->code,
            ]);

        if ($response->status() !== 201) {
            dump($response->status(), $response->json());
        }

        $response->assertCreated()
            ->assertJsonPath('success', true);

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertSame($discount->id, $order->discount_code_id);
        $this->assertEquals(180000, (int) $order->final_total); // 200000 - 20000

        // reserved through lifecycle service (not yet consumed)
        $this->assertEquals(0, $discount->fresh()->used_count);

        $usage = DiscountUsage::where('order_id', $order->id)->first();
        $this->assertNotNull($usage);
        $this->assertSame('reserved', $usage->status);
    }

    // =========================================================================
    //  11. immutable subtotal snapshot survives discount edit/deletion
    // =========================================================================
    public function test_immutable_order_snapshot_survives_discount_edit(): void
    {
        $discount = $this->createDiscount(['percentage' => 20]);
        $user = $this->createMember();
        $order = $this->createOrder($user, $discount, ['subtotal' => 200000]);
        $originalCode = $order->discount_code;

        $discount->update(['percentage' => 50, 'code' => 'EDITED', 'max_uses' => 1]);
        $order->refresh();

        $this->assertSame($originalCode, $order->discount_code);
        $this->assertSame($discount->id, $order->discount_code_id);
        $this->assertEquals(20.0, (float) $order->discount_percentage);
        $this->assertEquals(40000, (int) $order->discount_amount);
        $this->assertEquals(160000, (int) $order->final_total);
        $this->assertEquals(200000, (int) $order->subtotal);
    }
}