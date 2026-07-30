<?php

namespace Tests\Unit\Models;

use App\Models\Package;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_is_auto_generated_from_name_on_create(): void
    {
        $category = VideoCategory::create(['name' => 'Strength Training']);

        $this->assertNotNull($category->slug);
        $this->assertEquals('strength-training', $category->slug);
    }

    public function test_slug_is_not_regenerated_when_name_changes(): void
    {
        $category = VideoCategory::create(['name' => 'Original']);
        $originalSlug = $category->slug;
        $category->update(['name' => 'Updated Name']);

        $this->assertEquals($originalSlug, $category->fresh()->slug);
    }

    public function test_can_query_active_categories(): void
    {
        VideoCategory::create(['name' => 'Active', 'is_active' => true]);
        VideoCategory::create(['name' => 'Inactive', 'is_active' => false]);

        $active = VideoCategory::where('is_active', true)->get();

        $this->assertCount(1, $active);
        $this->assertEquals('Active', $active->first()->name);
    }

    public function test_can_query_ordered_categories(): void
    {
        VideoCategory::create(['name' => 'B', 'sort_order' => 2]);
        VideoCategory::create(['name' => 'A', 'sort_order' => 1]);

        $ordered = VideoCategory::orderBy('sort_order')->get();

        $this->assertEquals('A', $ordered[0]->name);
        $this->assertEquals('B', $ordered[1]->name);
    }

    public function test_can_attach_packages(): void
    {
        $category = VideoCategory::create(['name' => 'Test']);
        $package = Package::factory()->create();

        $category->packages()->attach($package);

        $this->assertCount(1, $category->fresh()->packages);
        $this->assertTrue($category->fresh()->packages->contains($package));
    }

    public function test_can_sync_packages(): void
    {
        $category = VideoCategory::create(['name' => 'Test']);
        $package1 = Package::factory()->create();
        $package2 = Package::factory()->create();

        $category->packages()->sync([$package1->id, $package2->id]);

        $this->assertCount(2, $category->fresh()->packages);
    }

    public function test_can_detach_packages(): void
    {
        $category = VideoCategory::create(['name' => 'Test']);
        $package = Package::factory()->create();

        $category->packages()->attach($package);
        $category->packages()->detach($package);

        $this->assertCount(0, $category->fresh()->packages);
    }

    public function test_category_package_pivot_table_exists(): void
    {
        $category = VideoCategory::create(['name' => 'Test']);
        $package = Package::factory()->create();

        $category->packages()->attach($package);

        $this->assertDatabaseHas('category_package', [
            'category_id' => $category->id,
            'package_id' => $package->id,
        ]);
    }
}
