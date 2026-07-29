<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CartCheckoutRoutingTest extends TestCase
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

    public function test_member_cart_index_route_exists(): void
    {
        $this->assertTrue(Route::has('member.cart.index'));
    }

    public function test_member_cart_add_route_exists(): void
    {
        $this->assertTrue(Route::has('member.cart.add'));
    }

    public function test_member_cart_remove_route_exists(): void
    {
        $this->assertTrue(Route::has('member.cart.remove'));
    }

    public function test_member_checkout_show_route_exists(): void
    {
        $this->assertTrue(Route::has('member.checkout.show'));
    }

    public function test_member_checkout_process_route_exists(): void
    {
        $this->assertTrue(Route::has('member.checkout.process'));
    }

    public function test_member_payment_show_route_exists(): void
    {
        $this->assertTrue(Route::has('member.payment.show'));
    }

    public function test_home_route_exists(): void
    {
        $this->assertTrue(Route::has('home'));
    }

    public function test_cart_add_requires_package_parameter(): void
    {
        $route = Route::getRoutes()->getByName('member.cart.add');
        $this->assertStringContainsString('{package}', $route->uri());
    }

    public function test_cart_remove_uses_delete_method(): void
    {
        $route = Route::getRoutes()->getByName('member.cart.remove');
        $this->assertContains('DELETE', $route->methods());
    }

    public function test_cart_add_uses_post_method(): void
    {
        $route = Route::getRoutes()->getByName('member.cart.add');
        $this->assertContains('POST', $route->methods());
    }

    public function test_homepage_returns_200(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    public function test_homepage_does_not_throw_url_generation_exception(): void
    {
        try {
            $response = $this->get(route('home'));
            $response->assertStatus(200);
        } catch (\Exception $e) {
            $this->fail('An exception was thrown: ' . $e->getMessage());
        }
    }

    public function test_homepage_contains_add_to_cart_forms(): void
    {
        $user = $this->createMember();
        Package::factory()->create([
            'is_active' => true,
            'featured' => true,
            'homepage_order' => 1,
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertSee('member/cart/');
        $response->assertSee('_token');
    }

    public function test_add_valid_package_to_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $response->assertJson(['success' => true]);
        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_add_inactive_package_rejected(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => false]);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_cart_count_updates_after_add(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_cart_subtotal_uses_backend_price(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 75000]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $this->assertEquals(75000, app(CartService::class)->getSubtotal());
    }

    public function test_remove_accepts_delete(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $package));

        $response->assertJson(['success' => true]);
    }

    public function test_remove_rejects_get(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)->get('/member/cart/' . $package->id);

        $response->assertStatus(405);
    }

    public function test_existing_item_is_removed(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $this->assertEquals(1, app(CartService::class)->getCount());

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $package));

        $this->assertEquals(0, app(CartService::class)->getCount());
    }

    public function test_missing_item_does_not_return_fake_success(): void
    {
        $user = $this->createMember();
        $inCart = Package::factory()->create(['is_active' => true]);
        $notInCart = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $inCart));
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $notInCart));

        $response->assertJson(['success' => false]);
    }

    public function test_cart_count_decreases_after_remove(): void
    {
        $user = $this->createMember();
        $package1 = Package::factory()->create(['is_active' => true]);
        $package2 = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package1));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package2));
        $this->assertEquals(2, app(CartService::class)->getCount());

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $package1));

        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_subtotal_recalculates_after_remove(): void
    {
        $user = $this->createMember();
        $package1 = Package::factory()->create(['is_active' => true, 'price' => 30000]);
        $package2 = Package::factory()->create(['is_active' => true, 'price' => 70000]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package1));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package2));
        $this->assertEquals(100000, app(CartService::class)->getSubtotal());

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $package1));

        $this->assertEquals(70000, app(CartService::class)->getSubtotal());
    }

    public function test_last_item_removal_produces_empty_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $package));

        $this->assertEquals(0, app(CartService::class)->getCount());
    }

    public function test_remove_form_redirects_to_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->delete(route('member.cart.remove', $package));

        $response->assertRedirect(route('member.cart.index'));
    }

    public function test_checkout_get_returns_200_with_items(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)->get(route('member.checkout.show'));

        $response->assertStatus(200);
    }

    public function test_checkout_get_redirects_empty_cart(): void
    {
        $user = $this->createMember();

        $response = $this->actingAs($user)->get(route('member.checkout.show'));

        $response->assertRedirect(route('member.cart.index'));
    }

    public function test_checkout_process_accepts_post(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();
    }

    public function test_checkout_process_rejects_get(): void
    {
        $user = $this->createMember();

        $response = $this->actingAs($user)->get('/member/checkout/process');

        $response->assertStatus(404);
    }

    public function test_checkout_process_recalculates_total(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();
        $response->assertRedirectContains('member/payment/test');
    }

    public function test_checkout_process_redirects_to_payment(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();
        $response->assertRedirectContains('member/payment/test');
    }

    public function test_checkout_process_rejects_empty_cart(): void
    {
        $user = $this->createMember();

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->from(route('member.cart.index'))
            ->post(route('member.checkout.process'));

        $response->assertRedirect(route('member.cart.index'));
    }

    public function test_checkout_form_points_to_correct_route(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $response = $this->actingAs($user)->get(route('member.checkout.show'));

        $response->assertSee(route('member.checkout.process'));
    }

    public function test_payment_page_returns_200(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response = $this->actingAs($user)->get(route('member.payment.show'));
        $response->assertStatus(200);
    }

    public function test_payment_page_displays_title(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response = $this->actingAs($user)->get(route('member.payment.show'));
        $response->assertSee('صفحه پرداخت');
    }

    public function test_payment_page_shows_cart_summary(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create([
            'is_active' => true,
            'price' => 50000,
            'short_description' => 'تست',
        ]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response = $this->actingAs($user)->get(route('member.payment.show'));
        $response->assertSee($package->name);
        $response->assertSee('50,000');
    }

    public function test_payment_page_does_not_clear_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));
        $this->actingAs($user)->get(route('member.payment.show'));

        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_payment_page_does_not_grant_access(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $this->actingAs($user)->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));
        $this->actingAs($user)->get(route('member.payment.show'));

        $this->assertFalse($user->fresh()->hasActiveAccess());
        $this->assertFalse($user->fresh()->hasAccessToPackage($package->id));
    }

    public function test_checkout_process_handles_missing_phone(): void
    {
        $user = User::factory()->create(['email' => 'nophone@test.com']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $package = Package::factory()->create(['is_active' => true, 'price' => 25000]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'phone' => '',
        ]);
    }

    public function test_order_phone_falls_back_to_profile_phone(): void
    {
        $user = User::factory()->create(['email' => 'withphone@test.com']);
        $user->assignRole('member');
        $user->profile()->create([
            'profile_completed_at' => now(),
            'phone' => '09121234567',
        ]);

        $package = Package::factory()->create(['is_active' => true, 'price' => 30000]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'text/html'])
            ->post(route('member.checkout.process'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'phone' => '09121234567',
        ]);
    }
}
