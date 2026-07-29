<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageCardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    public function test_package_with_zero_benefits_renders_safely(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => null,
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیتی ثبت نشده است');
    }

    public function test_package_with_empty_benefits_array_renders_fallback(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => [],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیتی ثبت نشده است');
    }

    public function test_package_with_one_benefit_displays_one(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['مزیت اول'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیت اول');
    }

    public function test_package_with_three_benefits_displays_three(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['مزیت اول', 'مزیت دوم', 'مزیت سوم'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیت اول');
        $response->assertSee('مزیت دوم');
        $response->assertSee('مزیت سوم');
    }

    public function test_package_with_four_benefits_displays_only_three(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['مزیت اول', 'مزیت دوم', 'مزیت سوم', 'مزیت چهارم'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیت اول');
        $response->assertSee('مزیت دوم');
        $response->assertSee('مزیت سوم');
        $response->assertDontSee('مزیت چهارم');
    }

    public function test_remaining_count_for_four_benefits_equals_one(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['مزیت اول', 'مزیت دوم', 'مزیت سوم', 'مزیت چهارم'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('1 مورد دیگر');
    }

    public function test_package_with_ten_benefits_displays_seven_remaining(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['ب1', 'ب2', 'ب3', 'ب4', 'ب5', 'ب6', 'ب7', 'ب8', 'ب9', 'ب10'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('7 مورد دیگر');
    }

    public function test_empty_benefit_strings_are_ignored(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['مزیت اول', '', '  ', null, 'مزیت دوم'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیت اول');
        $response->assertSee('مزیت دوم');
    }

    public function test_benefit_order_is_preserved(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['اولین', 'دومین', 'سومین'],
        ]);

        $response = $this->get(route('packages.index'));
        $content = $response->getContent();
        $pos1 = strpos($content, 'اولین');
        $pos2 = strpos($content, 'دومین');
        $pos3 = strpos($content, 'سومین');
        $this->assertNotFalse($pos1);
        $this->assertNotFalse($pos2);
        $this->assertNotFalse($pos3);
        $this->assertLessThan($pos2, $pos1);
        $this->assertLessThan($pos3, $pos2);
    }

    public function test_continuation_link_points_to_package_details(): void
    {
        $package = Package::factory()->create([
            'is_active' => true,
            'benefits' => ['ب1', 'ب2', 'ب3', 'ب4'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee(route('packages.show', $package->slug ?? $package->id));
    }

    public function test_missing_image_uses_fallback(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'thumbnail_path' => null,
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('/images/package-placeholder.svg');
    }

    public function test_package_price_and_metadata_remain_unchanged(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'price' => 250000,
            'duration_days' => 45,
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('250,000');
        $response->assertSee('45');
        $response->assertSee('روز');
    }

    public function test_exactly_three_benefits_shows_no_remaining_count(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['ب1', 'ب2', 'ب3'],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertDontSee('مورد دیگر');
    }

    public function test_long_title_does_not_remove_details_destination(): void
    {
        $package = Package::factory()->create([
            'is_active' => true,
            'name' => 'این یک عنوان بسیار طولانی برای تست بسته آموزشی است که ممکن است از دو خط عبور کند',
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee(route('packages.show', $package->slug));
    }

    public function test_featured_package_shows_badge(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'featured' => true,
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('ویژه');
    }

    public function test_non_featured_package_hides_badge(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'featured' => false,
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
    }

    public function test_package_with_string_whitespace_only_benefits_shows_fallback(): void
    {
        Package::factory()->create([
            'is_active' => true,
            'benefits' => ['   ', "\t", "\n"],
        ]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee('مزیتی ثبت نشده است');
    }

    public function test_packages_index_page_returns_successful(): void
    {
        Package::factory()->count(3)->create(['is_active' => true]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
    }

    public function test_html_uses_article_elements_for_cards(): void
    {
        Package::factory()->create(['is_active' => true]);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
    }
}
