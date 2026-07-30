<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageCategoryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_packages_page_shows_category_filter_tabs(): void
    {
        $cat = VideoCategory::create(['name' => 'Strength']);

        $response = $this->get(route('packages.index'));

        $response->assertStatus(200);
        $response->assertSee($cat->name);
        $response->assertSee(route('packages.index', ['category' => $cat->slug]));
    }

    public function test_packages_page_filters_by_category(): void
    {
        $cat1 = VideoCategory::create(['name' => 'Strength', 'is_active' => true]);
        $cat2 = VideoCategory::create(['name' => 'Cardio', 'is_active' => true]);

        $package1 = Package::factory()->create(['is_active' => true, 'name' => 'Strength Pack']);
        $package1->categories()->attach($cat1);

        $package2 = Package::factory()->create(['is_active' => true, 'name' => 'Cardio Pack']);
        $package2->categories()->attach($cat2);

        $response = $this->get(route('packages.index', ['category' => $cat1->slug]));

        $response->assertStatus(200);
        $response->assertSee('Strength Pack');
        $response->assertDontSee('Cardio Pack');
    }

    public function test_packages_page_shows_all_when_no_filter(): void
    {
        $cat1 = VideoCategory::create(['name' => 'Strength', 'is_active' => true]);
        $cat2 = VideoCategory::create(['name' => 'Cardio', 'is_active' => true]);

        $package1 = Package::factory()->create(['is_active' => true, 'name' => 'Strength Pack']);
        $package1->categories()->attach($cat1);

        $package2 = Package::factory()->create(['is_active' => true, 'name' => 'Cardio Pack']);
        $package2->categories()->attach($cat2);

        $response = $this->get(route('packages.index'));

        $response->assertStatus(200);
        $response->assertSee('Strength Pack');
        $response->assertSee('Cardio Pack');
    }

    public function test_category_description_shows_when_filtering(): void
    {
        $cat = VideoCategory::create([
            'name' => 'Strength',
            'description' => 'Strength training for muscle growth',
            'is_active' => true,
        ]);
        $package = Package::factory()->create(['is_active' => true]);
        $package->categories()->attach($cat);

        $response = $this->get(route('packages.index', ['category' => $cat->slug]));

        $response->assertStatus(200);
        $response->assertSee('Strength training for muscle growth');
    }

    public function test_category_description_hidden_when_no_filter(): void
    {
        VideoCategory::create([
            'name' => 'Strength',
            'description' => 'Strength training for muscle growth',
            'is_active' => true,
        ]);

        $response = $this->get(route('packages.index'));

        $response->assertStatus(200);
        $response->assertDontSee('Strength training for muscle growth');
    }

    public function test_inactive_categories_do_not_show_in_filter(): void
    {
        VideoCategory::create(['name' => 'HiddenCat', 'is_active' => false]);

        $response = $this->get(route('packages.index'));

        $response->assertStatus(200);
        $response->assertDontSee('HiddenCat');
    }

    public function test_package_in_multiple_categories_shows_in_each_filter(): void
    {
        $cat1 = VideoCategory::create(['name' => 'Strength', 'is_active' => true]);
        $cat2 = VideoCategory::create(['name' => 'Cardio', 'is_active' => true]);

        $package = Package::factory()->create(['is_active' => true, 'name' => 'Combo Pack']);
        $package->categories()->attach([$cat1->id, $cat2->id]);

        $response1 = $this->get(route('packages.index', ['category' => $cat1->slug]));
        $response1->assertSee('Combo Pack');

        $response2 = $this->get(route('packages.index', ['category' => $cat2->slug]));
        $response2->assertSee('Combo Pack');
    }
}
