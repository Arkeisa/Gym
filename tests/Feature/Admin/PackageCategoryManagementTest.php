<?php

namespace Tests\Feature\Admin;

use App\Models\Package;
use App\Models\User;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['email' => 'admin@test.com']);
        $user->assignRole('super-admin');
        return $user;
    }

    public function test_admin_can_create_package_with_categories(): void
    {
        $admin = $this->createAdmin();
        $cat1 = VideoCategory::create(['name' => 'قدرتی']);
        $cat2 = VideoCategory::create(['name' => 'هوازی']);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.packages.store'), [
                'name' => 'Pro Plan',
                'slug' => 'pro-plan',
                'price' => 99.99,
                'duration_days' => 30,
                'is_active' => true,
                'category_ids' => [$cat1->id, $cat2->id],
            ]);

        $response->assertRedirect();

        $package = Package::where('slug', 'pro-plan')->first();
        $this->assertNotNull($package);
        $this->assertCount(2, $package->categories);
        $this->assertTrue($package->categories->contains($cat1));
        $this->assertTrue($package->categories->contains($cat2));
    }

    public function test_admin_can_update_package_categories(): void
    {
        $admin = $this->createAdmin();
        $cat1 = VideoCategory::create(['name' => 'قدرتی']);
        $cat2 = VideoCategory::create(['name' => 'هوازی']);
        $cat3 = VideoCategory::create(['name' => 'کششی']);

        $package = Package::factory()->create();
        $package->categories()->attach([$cat1->id, $cat2->id]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.packages.update', $package), [
                'name' => 'Updated Plan',
                'slug' => $package->slug,
                'price' => 49.99,
                'category_ids' => [$cat2->id, $cat3->id],
            ]);

        $response->assertRedirect();

        $package->refresh();
        $this->assertCount(2, $package->categories);
        $this->assertFalse($package->categories->contains($cat1));
        $this->assertTrue($package->categories->contains($cat2));
        $this->assertTrue($package->categories->contains($cat3));
    }

    public function test_admin_can_remove_all_categories_from_package(): void
    {
        $admin = $this->createAdmin();
        $cat1 = VideoCategory::create(['name' => 'قدرتی']);

        $package = Package::factory()->create();
        $package->categories()->attach($cat1);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.packages.update', $package), [
                'name' => $package->name,
                'slug' => $package->slug,
                'price' => $package->price,
                'category_ids' => [],
            ]);

        $response->assertRedirect();

        $package->refresh();
        $this->assertCount(0, $package->categories);
    }

    public function test_admin_create_package_requires_at_least_one_category(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.packages.store'), [
                'name' => 'No Cat Plan',
                'slug' => 'no-cat-plan',
                'price' => 99.99,
                'duration_days' => 30,
                'is_active' => true,
                'category_ids' => [],
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['category_ids']);
    }

    public function test_admin_edit_page_shows_categories(): void
    {
        $admin = $this->createAdmin();
        $cat = VideoCategory::create(['name' => 'قدرتی']);
        $package = Package::factory()->create();
        $package->categories()->attach($cat);

        $response = $this->actingAs($admin)
            ->get(route('admin.packages.edit', $package));

        $response->assertStatus(200);
        $response->assertSee($cat->name);
    }
}
