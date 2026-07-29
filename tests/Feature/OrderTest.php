<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createUser(): User
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
        ]);
        $user->assignRole('member');
        return $user;
    }

    public function test_cancel_nonexistent_order_returns_404(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/orders/9999/cancel');

        $response->assertNotFound()
            ->assertJson([
                'success' => false,
                'message' => 'Order not found.',
            ]);
    }

    public function test_unauthenticated_user_cannot_checkout(): void
    {
        $response = $this->postJson('/api/v1/orders', [
            'address' => 'Tehran, Valiasr St, No 123',
        ]);

        $response->assertUnauthorized();
    }
}
