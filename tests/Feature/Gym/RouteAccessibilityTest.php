<?php

namespace Tests\Feature\Gym;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteAccessibilityTest extends TestCase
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

    private function createSuperAdmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('super-admin');
        return $user;
    }

    // ─── Public Route Tests ──────────────────────────────────────

    public function test_home_page_loads(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_about_page_loads(): void
    {
        $this->get(route('about'))->assertOk();
    }

    public function test_login_page_loads(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_register_page_loads(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_forgot_password_page_loads(): void
    {
        $this->get(route('password.request'))->assertOk();
    }

    // ─── Member Route Tests (unauthenticated) ────────────────────

    public function test_member_dashboard_requires_auth(): void
    {
        $this->get(route('member.dashboard'))->assertRedirect();
    }

    public function test_member_profile_requires_auth(): void
    {
        $this->get(route('member.profile.edit'))->assertRedirect();
    }

    public function test_member_orders_requires_auth(): void
    {
        $this->get(route('member.orders.index'))->assertRedirect();
    }

    public function test_member_photos_requires_auth(): void
    {
        $this->get(route('member.profile.photos'))->assertRedirect();
    }

    // ─── Member Route Tests (authenticated) ─────────────────────

    public function test_authenticated_member_can_access_dashboard(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('member.dashboard'))->assertOk();
    }

    public function test_authenticated_member_can_access_profile_edit(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('member.profile.edit'))->assertOk();
    }

    public function test_authenticated_member_can_access_orders(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('member.orders.index'))->assertOk();
    }

    public function test_authenticated_member_can_access_photos(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('member.profile.photos'))->assertOk();
    }

    // ─── Admin Route Tests (unauthenticated) ─────────────────────

    public function test_admin_dashboard_requires_auth(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect();
    }

    // ─── Admin Route Tests (member cannot access) ────────────────

    public function test_member_cannot_access_admin_dashboard(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertRedirect(route('member.dashboard'));
    }

    public function test_member_cannot_access_admin_packages(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('admin.packages.index'))->assertRedirect(route('member.dashboard'));
    }

    public function test_member_cannot_access_admin_videos(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get(route('admin.videos.index'))->assertRedirect(route('member.dashboard'));
    }

    // ─── Admin Route Tests (admin can access) ────────────────────

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_can_access_admin_packages(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->get(route('admin.packages.index'))->assertOk();
    }

    public function test_admin_can_access_admin_videos(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->get(route('admin.videos.index'))->assertOk();
    }

    public function test_admin_can_access_admin_subscriptions(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->get(route('admin.subscriptions.index'))->assertOk();
    }

    public function test_admin_can_access_admin_theme(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->get(route('admin.theme.show'))->assertOk();
    }

    public function test_admin_can_access_admin_notifications(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->get(route('admin.notifications.index'))->assertOk();
    }

    public function test_super_admin_can_access_admin_dashboard(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertOk();
    }

    // ─── Backward Compatibility Redirects ────────────────────────

    public function test_old_dashboard_redirects_to_member_dashboard(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('member.dashboard'));
    }

    public function test_old_profile_complete_redirects_to_profile_edit(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get('/member/profile/complete')->assertRedirect(route('member.profile.edit'));
    }
}
