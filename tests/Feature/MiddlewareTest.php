<?php

namespace Tests\Feature;

use App\Models\ManualAccessGrant;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        return $user;
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        return $user;
    }

    // ─── AdminMiddleware Tests ───────────────────────────────────

    public function test_unauthenticated_user_redirected_to_login_from_admin(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_member_redirected_to_member_dashboard_from_admin(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('admin.dashboard'));
        $response->assertRedirect(route('member.dashboard'));
    }

    public function test_admin_can_access_admin_route(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();
    }

    public function test_super_admin_can_access_admin_route(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');
        $response = $this->actingAs($superAdmin)->get(route('admin.dashboard'));
        $response->assertOk();
    }

    // ─── EnsureAccountActive Tests ───────────────────────────────

    public function test_inactive_member_is_blocked_from_member_area(): void
    {
        $user = User::factory()->create(['status' => 'blocked']);
        $user->assignRole('member');

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_active_member_can_access_member_area(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('member');

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertOk();
    }

    public function test_blocked_user_cannot_complete_normal_login(): void
    {
        $user = $this->createMember();
        $user->update(['status' => 'blocked']);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'حساب کاربری شما معلق شده است.',
        ]);
        $this->assertGuest();
        $this->assertEquals('blocked', $user->fresh()->status);
    }

    public function test_reactivated_user_can_login_and_use_member_area(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $member->update(['status' => 'blocked', 'blocked_at' => now(), 'blocked_reason' => 'x']);

        $this->actingAs($admin)->post(route('admin.users.reactivate', $member));

        $this->post(route('login'), [
            'email' => $member->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticated();
        $this->get(route('member.dashboard'))->assertOk();
    }

    public function test_suspension_preserves_subscriptions_grants_and_financial_history(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        $subscription = Subscription::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'source' => 'payment',
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
        ]);

        $grant = ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $order = Order::factory()->create([
            'user_id' => $member->id,
            'status' => 'paid',
            'final_total' => 500000,
        ]);
        $payment = Payment::factory()->create([
            'user_id' => $member->id,
            'order_id' => $order->id,
            'amount' => 500000,
            'status' => 'paid',
        ]);

        $this->actingAs($admin)->post(route('admin.users.suspend', $member), ['reason' => 'rule break']);

        $this->assertEquals('blocked', $member->fresh()->status);
        $this->assertDatabaseHas('subscriptions', ['id' => $subscription->id, 'status' => 'active']);
        $this->assertDatabaseHas('manual_access_grants', ['id' => $grant->id, 'is_active' => true]);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'paid']);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
        $this->assertEquals('500000.00', $payment->fresh()->amount);
    }

    // ─── Authentication Guard Tests ──────────────────────────────

    public function test_guest_cannot_access_protected_api_routes(): void
    {
        $response = $this->getJson('/api/v1/auth/me');
        $response->assertUnauthorized();
    }

    public function test_member_cannot_access_admin_api_routes(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/users');
        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_api_routes(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/admin/users');
        $response->assertOk();
    }

    // ─── Rate Limiting Tests ─────────────────────────────────────

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post(route('login'), ['email' => 'nonexistent@test.com', 'password' => 'wrong']);
        }

        $response = $this->post(route('login'), ['email' => 'nonexistent@test.com', 'password' => 'wrong']);
        $response->assertStatus(429);
    }

    // ─── API Route Tests ─────────────────────────────────────────

    public function test_api_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertOk();
    }

    public function test_api_register_requires_valid_data(): void
    {
        $response = $this->postJson('/api/v1/auth/register', []);
        $response->assertUnprocessable();
    }

    public function test_api_login_requires_valid_data(): void
    {
        $response = $this->postJson('/api/v1/auth/login', []);
        $response->assertUnprocessable();
    }

    // ─── Method Override Tests ───────────────────────────────────

    public function test_member_can_update_profile_via_put(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->put(route('member.profile.update'), [
            'name' => 'Updated',
            'email' => $user->email,
            'lastname' => 'User',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated']);
    }

    public function test_guest_cannot_update_profile(): void
    {
        $response = $this->put(route('member.profile.update'), [
            'name' => 'Hacker',
        ]);
        $response->assertRedirect();
    }
}
