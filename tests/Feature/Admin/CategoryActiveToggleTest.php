<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryActiveToggleTest extends TestCase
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

    public function test_admin_can_deactivate_category(): void
    {
        $admin = $this->createAdmin();
        $category = VideoCategory::create(['name' => 'قدرتی', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.categories.toggleActive', $category));

        $response->assertRedirect();
        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_admin_can_reactivate_category(): void
    {
        $admin = $this->createAdmin();
        $category = VideoCategory::create(['name' => 'قدرتی', 'is_active' => false]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.categories.toggleActive', $category));

        $response->assertRedirect();
        $this->assertTrue($category->fresh()->is_active);
    }

    public function test_category_edit_persists_inactive_state(): void
    {
        $admin = $this->createAdmin();
        $category = VideoCategory::create(['name' => 'قدرتی', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'قدرتی',
                'is_active' => false,
            ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_category_edit_persists_active_state(): void
    {
        $admin = $this->createAdmin();
        $category = VideoCategory::create(['name' => 'قدرتی', 'is_active' => false]);

        $response = $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'قدرتی',
                'is_active' => true,
            ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertTrue($category->fresh()->is_active);
    }

    public function test_guest_cannot_toggle_category(): void
    {
        $category = VideoCategory::create(['name' => 'قدرتی', 'is_active' => true]);

        $response = $this->patch(route('admin.categories.toggleActive', $category));

        $response->assertRedirect(route('login'));
        $this->assertTrue($category->fresh()->is_active);
    }

    public function test_non_admin_user_cannot_toggle_category(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $category = VideoCategory::create(['name' => 'قدرتی', 'is_active' => true]);

        $response = $this->actingAs($user)
            ->patchJson(route('admin.categories.toggleActive', $category));

        $response->assertForbidden();
        $this->assertTrue($category->fresh()->is_active);
    }
}
