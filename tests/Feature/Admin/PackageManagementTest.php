<?php

namespace Tests\Feature\Admin;

use App\Models\Package;
use App\Models\User;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageManagementTest extends TestCase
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
        $user->assignRole('super-admin');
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

    public function test_admin_can_create_package(): void
    {
        $admin = $this->createAdmin();
        $cat = VideoCategory::create(['name' => 'Test Category']);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.packages.store'), [
                'name' => 'Pro Plan',
                'slug' => 'pro-plan',
                'price' => 99.99,
                'duration_days' => 30,
                'is_active' => true,
                'category_ids' => [$cat->id],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('packages', [
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price' => 99.99,
        ]);
    }

    public function test_admin_can_update_package(): void
    {
        $admin = $this->createAdmin();

        $package = Package::create([
            'name' => 'Old Name',
            'slug' => 'old-name',
            'price' => 29.99,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.packages.update', $package), [
                'name' => 'New Name',
                'slug' => 'old-name',
                'price' => 39.99,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('packages', [
            'id' => $package->id,
            'name' => 'New Name',
            'price' => 39.99,
        ]);
    }

    public function test_admin_can_delete_package(): void
    {
        $admin = $this->createAdmin();

        $package = Package::create([
            'name' => 'Delete Me',
            'slug' => 'delete-me',
            'price' => 10.00,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->deleteJson(route('admin.packages.destroy', $package));

        $response->assertRedirect();

        $this->assertSoftDeleted('packages', ['id' => $package->id]);
    }

    public function test_admin_can_toggle_featured(): void
    {
        $admin = $this->createAdmin();

        $package = Package::create([
            'name' => 'Featured Package',
            'slug' => 'featured-package',
            'price' => 49.99,
            'featured' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->patchJson(route('admin.packages.toggleFeatured', $package));

        $response->assertRedirect();

        $package->refresh();
        $this->assertTrue($package->featured);
    }

    public function test_admin_can_persist_large_integer_price(): void
    {
        $admin = $this->createAdmin();

        $package = Package::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price' => 500000,
            'duration_days' => 30,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.packages.update', $package), [
                'name' => 'Pro Plan',
                'slug' => 'pro-plan',
                'price' => 7500000,
            ]);

        $response->assertRedirect();
        $this->assertSame(7500000.0, (float) $package->fresh()->price);
    }

    public function test_package_edit_page_prefills_formatted_price(): void
    {
        $admin = $this->createAdmin();

        $package = Package::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price' => 7500000,
            'duration_days' => 30,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.packages.edit', $package));

        $response->assertStatus(200);
        $response->assertSee('۷٬۵۰۰٬۰۰۰');
    }

    public function test_non_admin_cannot_manage_packages(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->getJson(route('admin.packages.index'));

        $response->assertForbidden();
    }
}
