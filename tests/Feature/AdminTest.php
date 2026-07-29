<?php

namespace Tests\Feature;

use App\Models\Discount;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
        ]);
        $user->assignRole('admin');
        return $user;
    }

    private function createUser(): User
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
        ]);
        $user->assignRole('member');
        return $user;
    }

    public function test_admin_can_list_users(): void
    {
        $admin = $this->createAdmin();
        $this->createUser();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'data',
            ]);

        $this->assertGreaterThanOrEqual(2, count($response->json('data')));
    }

    public function test_admin_can_list_orders(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/orders');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);
    }

    public function test_admin_can_manage_discounts(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/discounts', [
                'code' => 'SAVE20',
                'description' => '20% off',
                'percentage' => 20,
                'start_date' => Carbon::now()->subDay()->toDateString(),
                'end_date' => Carbon::now()->addDays(30)->toDateString(),
                'is_active' => true,
            ]);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'data' => [
                    'code' => 'SAVE20',
                    'percentage' => 20.0,
                ],
            ]);

        $this->assertDatabaseHas('discounts', ['code' => 'SAVE20']);
    }

    public function test_admin_can_toggle_discount(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create([
            'code' => 'TOGGLE10',
            'description' => 'Toggle',
            'percentage' => 10.00,
            'start_date' => Carbon::now()->subDay(),
            'end_date' => Carbon::now()->addDays(30),
            'is_active' => true,
            'min_order_amount' => 0,
            'max_uses' => 100,
            'used_count' => 0,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/discounts/{$discount->id}/toggle");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'is_active' => false,
                ],
            ]);

        $discount->refresh();
        $this->assertFalse($discount->is_active);
    }

    public function test_admin_can_delete_discount(): void
    {
        $admin = $this->createAdmin();
        $discount = Discount::create([
            'code' => 'DELETE10',
            'description' => 'Delete me',
            'percentage' => 10.00,
            'start_date' => Carbon::now()->subDay(),
            'end_date' => Carbon::now()->addDays(30),
            'is_active' => true,
            'min_order_amount' => 0,
            'max_uses' => 100,
            'used_count' => 0,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/discounts/{$discount->id}");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Discount deleted successfully.',
            ]);

        $this->assertDatabaseMissing('discounts', ['id' => $discount->id]);
    }

    public function test_non_admin_gets_403_on_admin_routes(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response->assertForbidden();
    }

    public function test_last_admin_cannot_be_demoted(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$admin->id}", [
                'role' => 'member',
            ]);

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Cannot demote the last admin.',
            ]);

        $this->assertTrue($admin->fresh()->hasRole('admin'));
    }

    public function test_last_admin_cannot_be_deleted(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$admin->id}");

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Cannot delete the last admin.',
            ]);

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_non_admin_user(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$user->id}");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'User deleted successfully.',
            ]);

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_admin_can_delete_extra_admin(): void
    {
        $admin1 = $this->createAdmin();
        $admin2 = User::factory()->create([
            'email' => 'admin2@test.com',
        ]);
        $admin2->assignRole('admin');

        $response = $this->actingAs($admin1, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$admin2->id}");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'User deleted successfully.',
            ]);

        $this->assertSoftDeleted('users', ['id' => $admin2->id]);
    }

    public function test_unauthenticated_user_cannot_access_admin_routes(): void
    {
        $response = $this->getJson('/api/v1/admin/users');

        $response->assertUnauthorized();
    }
}
