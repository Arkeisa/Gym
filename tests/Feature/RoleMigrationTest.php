<?php
namespace Tests\Feature;

use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    public function test_only_three_roles_exist(): void
    {
        $roles = Role::pluck('slug')->toArray();
        $this->assertCount(3, $roles);
        $this->assertContains('super-admin', $roles);
        $this->assertContains('admin', $roles);
        $this->assertContains('member', $roles);
    }

    public function test_removed_roles_do_not_exist(): void
    {
        $this->assertDatabaseMissing('roles', ['slug' => 'tenant-owner']);
        $this->assertDatabaseMissing('roles', ['slug' => 'coach']);
        $this->assertDatabaseMissing('roles', ['slug' => 'content-manager']);
        $this->assertDatabaseMissing('roles', ['slug' => 'support']);
    }
}
