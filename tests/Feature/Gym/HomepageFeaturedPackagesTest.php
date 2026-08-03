<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageFeaturedPackagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createFeaturedPackage(): Package
    {
        return Package::factory()->create([
            'is_active' => true,
            'featured' => true,
            'homepage_order' => 1,
            'name' => 'پکیج ویژه تست',
        ]);
    }

    private function featuredSectionHtml(string $html): string
    {
        $headingPos = strpos($html, "پکیج\u{200C}های");
        $this->assertNotFalse($headingPos, 'featured heading was not found');
        $sectionStart = strrpos(substr($html, 0, $headingPos), '<section');
        $sectionEnd = strpos($html, '</section>', $headingPos);
        $this->assertNotFalse($sectionStart, 'featured section start was not found');
        $this->assertNotFalse($sectionEnd, 'featured section end was not found');

        return substr($html, $sectionStart, $sectionEnd - $sectionStart);
    }

    public function test_featured_section_renders_with_heading_and_cards(): void
    {
        $package = $this->createFeaturedPackage();

        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $featured = $this->featuredSectionHtml($response->getContent());

        $this->assertStringContainsString("پکیج\u{200C}های", $featured);
        $this->assertStringContainsString($package->name, $featured);
    }

    public function test_featured_badge_label_is_removed_from_markup(): void
    {
        $this->createFeaturedPackage();

        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $featured = $this->featuredSectionHtml($response->getContent());

        $this->assertStringNotContainsString("برنامه\u{200C}های منتخب", $featured);
        $this->assertStringNotContainsString('منتخب', $featured);
        $this->assertStringNotContainsString('data-scroll-reveal="badge"', $featured);
        $this->assertStringNotContainsString('gym-eyebrow', $featured);
    }

    public function test_featured_heading_animation_hook_remains(): void
    {
        $this->createFeaturedPackage();

        $response = $this->get(route('home'));
        $featured = $this->featuredSectionHtml($response->getContent());

        $this->assertStringContainsString('data-scroll-reveal="heading"', $featured);
        $this->assertStringNotContainsString('data-scroll-reveal="badge"', $featured);
    }

    public function test_view_all_packages_action_remains(): void
    {
        $this->createFeaturedPackage();

        $response = $this->get(route('home'));
        $featured = $this->featuredSectionHtml($response->getContent());

        $this->assertStringContainsString("مشاهده همه پکیج\u{200C}ها", $featured);
        $this->assertStringContainsString(route('packages.index'), $featured);
    }

    public function test_featured_section_keeps_single_accessible_heading(): void
    {
        $this->createFeaturedPackage();

        $response = $this->get(route('home'));
        $featured = $this->featuredSectionHtml($response->getContent());

        $this->assertSame(1, substr_count($featured, '<h2'));
        $this->assertStringNotContainsString('aria-labelledby=""', $featured);
    }

    public function test_other_sections_keep_their_badges(): void
    {
        $this->createFeaturedPackage();

        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertStringContainsString('data-scroll-reveal="badge"', $html);
        $this->assertStringContainsString('gym-eyebrow', $html);
    }
}
