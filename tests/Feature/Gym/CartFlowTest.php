<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartFlowTest extends TestCase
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

    public function test_cart_is_empty_by_default(): void
    {
        $cart = app(CartService::class);
        $this->assertEquals(0, $cart->getCount());
        $this->assertEquals([], $cart->getItems());
    }

    public function test_can_add_package_to_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 50000]);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $response->assertJson(['success' => true]);
        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_cart_prevents_duplicate_packages(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $this->assertEquals(1, app(CartService::class)->getCount());
    }

    public function test_can_remove_package_from_cart(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));
        $this->assertEquals(1, app(CartService::class)->getCount());

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('member.cart.remove', $package));

        $response->assertJson(['success' => true]);
        $this->assertEquals(0, app(CartService::class)->getCount());
    }

    public function test_cart_count_api(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->get(route('cart.count'));
        $response->assertJson(['count' => 0]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('member.cart.add', $package));

        $response = $this->actingAs($user)->get(route('cart.count'));
        $response->assertJson(['count' => 1]);
    }

    public function test_cart_clear_removes_all(): void
    {
        $user = $this->createMember();
        $package1 = Package::factory()->create(['is_active' => true]);
        $package2 = Package::factory()->create(['is_active' => true]);

        $cart = app(CartService::class);
        $cart->addItem($package1);
        $cart->addItem($package2);
        $this->assertEquals(2, $cart->getCount());

        $cart->clear();
        $this->assertEquals(0, $cart->getCount());
    }

    public function test_cart_index_page_shows_items(): void
    {
        $user = $this->createMember();
        $package = Package::factory()->create(['is_active' => true, 'price' => 75000]);

        $cart = app(CartService::class);
        $cart->addItem($package);

        $response = $this->actingAs($user)->get(route('member.cart.index'));

        $response->assertStatus(200);
        $response->assertSee($package->name);
    }

    public function test_cart_index_shows_empty_state(): void
    {
        $user = $this->createMember();

        $response = $this->actingAs($user)->get(route('member.cart.index'));

        $response->assertStatus(200);
        $response->assertSee('سبد خرید شما خالی است');
    }

    public function test_cart_subtotal_calculated_correctly(): void
    {
        $cart = app(CartService::class);
        $package1 = Package::factory()->create(['price' => 10000]);
        $package2 = Package::factory()->create(['price' => 20000]);

        $cart->addItem($package1);
        $cart->addItem($package2);

        $this->assertEquals(30000, $cart->getSubtotal());
    }
}
