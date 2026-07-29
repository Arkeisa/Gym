<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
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

    public function test_admin_unread_count_with_no_notifications(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/notifications/unread-count');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'count' => 0,
                ],
            ]);
    }

    public function test_non_admin_cannot_access_notification_routes(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/notifications/unread-count');

        $response->assertForbidden();
    }

    public function test_non_admin_cannot_mark_notification(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/admin/notifications/order/1/mark-reviewed');

        $response->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_access_notification_routes(): void
    {
        $response = $this->getJson('/api/v1/admin/notifications/unread-count');

        $response->assertUnauthorized();
    }

    public function test_mark_reviewed_for_nonexistent_order_returns_404(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/notifications/order/9999/mark-reviewed');

        $response->assertNotFound()
            ->assertJson([
                'success' => false,
                'message' => 'Order not found.',
            ]);
    }
}
