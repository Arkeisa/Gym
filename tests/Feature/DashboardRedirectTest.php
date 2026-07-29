<?php
namespace Tests\Feature;

use App\Models\User;
use App\Services\DashboardRedirectService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected DashboardRedirectService $service;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
        $this->service = app(DashboardRedirectService::class);
    }

    public function test_super_admin_redirects_to_admin_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('super-admin');
        $route = $this->service->getDashboardRoute($user);
        $this->assertEquals('admin.dashboard', $route);
    }

    public function test_admin_redirects_to_admin_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $route = $this->service->getDashboardRoute($user);
        $this->assertEquals('admin.dashboard', $route);
    }

    public function test_member_redirects_to_member_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $route = $this->service->getDashboardRoute($user);
        $this->assertEquals('member.dashboard', $route);
    }
}
