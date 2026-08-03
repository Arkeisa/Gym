<?php

namespace Tests\Feature\Gym;

use App\Models\OwnerProfile;
use App\Models\PageContent;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InformationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_terms_page_renders_safe_empty_state_without_content(): void
    {
        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
        $response->assertDontSee('پذیرش قوانین');
        $response->assertDontSee('مالکیت معنوی');
    }

    public function test_privacy_page_renders_safe_empty_state_without_content(): void
    {
        $response = $this->get(route('privacy'));

        $response->assertOk();
        $response->assertSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
        $response->assertDontSee('کوکی‌ها');
    }

    public function test_laws_route_redirects_to_terms(): void
    {
        $response = $this->get(route('laws'));

        $response->assertStatus(301);
        $response->assertRedirect(route('terms'));
    }

    public function test_contact_page_shows_empty_state_without_contact_data(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('اطلاعات تماس هنوز از بخش مدیریت تنظیم نشده است.');
        $response->assertDontSee('۰۲۱-۱۲۳۴۵۶۷۸');
        $response->assertDontSee('info@powergym.ir');
        $response->assertDontSee('ولیعصر');
    }

    public function test_contact_page_renders_owner_profile_values_when_available(): void
    {
        $tenant = Tenant::create(['name' => 'Test Gym', 'slug' => 'test-gym']);
        OwnerProfile::create([
            'tenant_id' => $tenant->id,
            'name' => 'Owner',
            'contact_phone' => '021-55556666',
            'contact_email' => 'owner@example.com',
            'stats' => ['address' => 'خیابان آزمایش'],
        ]);

        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('021-55556666');
        $response->assertSee('owner@example.com');
        $response->assertSee('خیابان آزمایش');
    }

    public function test_footer_legal_links_point_to_real_routes_and_omit_placeholders(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('terms'));
        $response->assertSee(route('privacy'));
        $response->assertSee(route('contact'));
        $response->assertDontSee('#terms');
        $response->assertDontSee('#laws');
        $response->assertDontSee('#contact');
        $response->assertDontSee('۰۲۱-۱۲۳۴۵۶۷۸');
        $response->assertDontSee('info@powergym.ir');
    }

    public function test_admin_can_create_page_via_admin_store(): void
    {
        (new \Database\Seeders\RoleSeeder)->run();

        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $response = $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'صفحه تست',
                'slug' => 'test-page',
                'content' => 'محتوای تست',
                'is_published' => 1,
                'page_type' => 'page',
            ]);

        $response->assertRedirect(route('admin.pages.edit', PageContent::first()));
        $this->assertDatabaseHas('page_contents', [
            'slug' => 'test-page',
            'title' => 'صفحه تست',
            'page_type' => 'page',
            'is_published' => 1,
        ]);
    }

    public function test_admin_created_published_terms_content_appears_on_terms(): void
    {
        PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => "بند ۱: پذیرش قوانین\n\nکاربر با ورود به سامانه این قوانین را پذیرفته است.",
            'is_published' => true,
        ]);

        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertSee('بند ۱: پذیرش قوانین');
        $response->assertDontSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
    }

    public function test_terms_content_does_not_appear_on_privacy(): void
    {
        PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => 'UNIQUE_TERMS_MARKER_9834',
            'is_published' => true,
        ]);

        $response = $this->get(route('privacy'));

        $response->assertOk();
        $response->assertDontSee('UNIQUE_TERMS_MARKER_9834');
        $response->assertSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
    }

    public function test_unpublished_terms_content_is_hidden(): void
    {
        PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => 'UNIQUE_TERMS_DRAFT_MARKER',
            'is_published' => false,
        ]);

        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertDontSee('UNIQUE_TERMS_DRAFT_MARKER');
        $response->assertSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
    }

    public function test_edited_terms_content_updates_publicly(): void
    {
        $page = PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => 'OLD_TERMS_MARKER',
            'is_published' => true,
        ]);

        $page->update(['content' => 'NEW_TERMS_MARKER_88']);

        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertSee('NEW_TERMS_MARKER_88');
        $response->assertDontSee('OLD_TERMS_MARKER');
    }

    public function test_admin_created_published_privacy_content_appears_on_privacy(): void
    {
        PageContent::create([
            'slug' => 'privacy',
            'title' => 'حریم خصوصی',
            'page_type' => 'privacy',
            'content' => 'PRIVACY_MARKER_7451',
            'is_published' => true,
        ]);

        $response = $this->get(route('privacy'));

        $response->assertOk();
        $response->assertSee('PRIVACY_MARKER_7451');
        $response->assertDontSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
    }

    public function test_privacy_content_does_not_appear_on_terms(): void
    {
        PageContent::create([
            'slug' => 'privacy',
            'title' => 'حریم خصوصی',
            'page_type' => 'privacy',
            'content' => 'PRIVACY_MARKER_3109',
            'is_published' => true,
        ]);

        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertDontSee('PRIVACY_MARKER_3109');
    }

    public function test_unpublished_privacy_content_is_hidden(): void
    {
        PageContent::create([
            'slug' => 'privacy',
            'title' => 'حریم خصوصی',
            'page_type' => 'privacy',
            'content' => 'PRIVACY_DRAFT_MARKER',
            'is_published' => false,
        ]);

        $response = $this->get(route('privacy'));

        $response->assertOk();
        $response->assertDontSee('PRIVACY_DRAFT_MARKER');
        $response->assertSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
    }

    public function test_missing_terms_content_shows_safe_empty_state(): void
    {
        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertSee('محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.');
    }

    public function test_script_content_is_escaped_not_executed(): void
    {
        PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => '<script>alert("pwned")</script>متن امن',
            'is_published' => true,
        ]);

        $html = $this->get(route('terms'))->getContent();

        $this->assertStringNotContainsString('<script>alert', $html);
        $this->assertStringContainsString('&lt;script&gt;alert', $html);
        $this->assertStringContainsString('متن امن', $html);
    }

    public function test_multiline_content_preserves_paragraph_line_breaks(): void
    {
        PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => "بند ۱\n\nبند ۲\nبند ۳",
            'is_published' => true,
        ]);

        $html = $this->get(route('terms'))->getContent();

        $this->assertStringContainsString("بند ۱\n\nبند ۲", $html);
        $this->assertStringContainsString("بند ۲\nبند ۳", $html);
    }

    public function test_temporary_verification_records_are_cleaned(): void
    {
        $terms = PageContent::create([
            'slug' => 'terms',
            'title' => 'قوانین و مقررات',
            'page_type' => 'terms',
            'content' => 'TEMP_TERMS',
            'is_published' => true,
        ]);
        $privacy = PageContent::create([
            'slug' => 'privacy',
            'title' => 'حریم خصوصی',
            'page_type' => 'privacy',
            'content' => 'TEMP_PRIVACY',
            'is_published' => true,
        ]);

        $terms->delete();
        $privacy->delete();

        $this->assertDatabaseMissing('page_contents', ['page_type' => 'terms']);
        $this->assertDatabaseMissing('page_contents', ['page_type' => 'privacy']);

        $this->assertStringNotContainsString('TEMP_TERMS', $this->get(route('terms'))->getContent());
        $this->assertStringNotContainsString('TEMP_PRIVACY', $this->get(route('privacy'))->getContent());
    }

    private function footerHtml(string $html): string
    {
        if (! preg_match('/<footer\b[^>]*>(.*)<\/footer>/is', $html, $matches)) {
            return '';
        }

        return $matches[1];
    }

    private function visibleText(string $html): string
    {
        $text = preg_replace('/<[^>]+>/', ' ', $html);

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    private function assertMinimalFooter(string $pageHtml): void
    {
        $footer = $this->footerHtml($pageHtml);

        $this->assertSame(1, preg_match_all('/<footer\b/is', $pageHtml));
        $this->assertSame(1, substr_count($footer, 'Group 3.svg'));
        $this->assertStringNotContainsString('brand-wordmark', $footer);
        $this->assertSame(1, substr_count($footer, '<a '));
        $this->assertSame('', $this->visibleText($footer));
        $this->assertStringNotContainsString('دسترسی سریع', $footer);
        $this->assertStringNotContainsString('قانونی', $footer);
        $this->assertStringNotContainsString('تماس با ما', $footer);
        $this->assertStringNotContainsString('© '.date('Y'), $footer);
        $this->assertStringNotContainsString('ثبت‌نام', $footer);
        $this->assertStringNotContainsString('ورود', $footer);
    }

    public function test_terms_page_renders_exactly_one_footer(): void
    {
        $this->assertSame(1, preg_match_all('/<footer\b/is', $this->get(route('terms'))->getContent()));
    }

    public function test_terms_page_minimal_footer_has_single_centered_logo_without_text(): void
    {
        $this->assertMinimalFooter($this->get(route('terms'))->getContent());
    }

    public function test_terms_page_minimal_footer_omits_nav_contact_social_copyright_and_cta(): void
    {
        $footer = $this->footerHtml($this->get(route('terms'))->getContent());

        $this->assertStringNotContainsString('خانه', $footer);
        $this->assertStringNotContainsString('پکیج‌ها', $footer);
        $this->assertStringNotContainsString('ویدیوها', $footer);
        $this->assertStringNotContainsString('درباره ما', $footer);
        $this->assertStringNotContainsString('شروع', $footer);
    }

    public function test_privacy_page_renders_exactly_one_footer(): void
    {
        $this->assertSame(1, preg_match_all('/<footer\b/is', $this->get(route('privacy'))->getContent()));
    }

    public function test_privacy_page_minimal_footer_has_single_centered_logo_without_text(): void
    {
        $this->assertMinimalFooter($this->get(route('privacy'))->getContent());
    }

    public function test_privacy_page_minimal_footer_omits_nav_contact_social_copyright_and_cta(): void
    {
        $footer = $this->footerHtml($this->get(route('privacy'))->getContent());

        $this->assertStringNotContainsString('خانه', $footer);
        $this->assertStringNotContainsString('پکیج‌ها', $footer);
        $this->assertStringNotContainsString('ویدیوها', $footer);
        $this->assertStringNotContainsString('درباره ما', $footer);
        $this->assertStringNotContainsString('شروع', $footer);
    }

    public function test_contact_page_renders_exactly_one_footer(): void
    {
        $this->assertSame(1, preg_match_all('/<footer\b/is', $this->get(route('contact'))->getContent()));
    }

    public function test_contact_page_minimal_footer_has_single_centered_logo_without_text(): void
    {
        $this->assertMinimalFooter($this->get(route('contact'))->getContent());
    }

    public function test_contact_page_minimal_footer_omits_nav_contact_social_copyright_and_cta(): void
    {
        $footer = $this->footerHtml($this->get(route('contact'))->getContent());

        $this->assertStringNotContainsString('خانه', $footer);
        $this->assertStringNotContainsString('پکیج‌ها', $footer);
        $this->assertStringNotContainsString('ویدیوها', $footer);
        $this->assertStringNotContainsString('درباره ما', $footer);
        $this->assertStringNotContainsString('شروع', $footer);
    }

    public function test_minimal_footer_logo_links_to_homepage_with_accessible_name(): void
    {
        $footer = $this->footerHtml($this->get(route('terms'))->getContent());

        $this->assertStringContainsString('href="'.route('home').'"', $footer);
        $this->assertStringContainsString('aria-label="صفحه اصلی باشگاه قدرت"', $footer);
    }

    public function test_guest_and_member_see_identical_minimal_footer(): void
    {
        $guestFooter = $this->footerHtml($this->get(route('terms'))->getContent());

        $member = User::factory()->create();
        $memberFooter = $this->footerHtml($this->actingAs($member)->get(route('terms'))->getContent());

        $this->assertSame($guestFooter, $memberFooter);
    }

    private function assertFullFooter(string $pageHtml): void
    {
        $footer = $this->footerHtml($pageHtml);

        $this->assertSame(1, preg_match_all('/<footer\b/is', $pageHtml));
        $this->assertStringContainsString('brand-wordmark', $footer);
        $this->assertStringContainsString('دسترسی سریع', $footer);
        $this->assertStringContainsString('قانونی', $footer);
        $this->assertStringContainsString('تماس با ما', $footer);
        $this->assertStringContainsString('© '.date('Y').' باشگاه قدرت', $footer);
        $this->assertStringContainsString(route('terms'), $footer);
        $this->assertStringContainsString(route('privacy'), $footer);
        $this->assertStringContainsString(route('contact'), $footer);
    }

    private function assertMemberLayoutFooter(string $pageHtml): void
    {
        $footer = $this->footerHtml($pageHtml);

        $this->assertSame(1, preg_match_all('/<footer\b/is', $pageHtml));
        $this->assertStringContainsString('brand-wordmark', $footer);
        $this->assertStringContainsString('© '.date('Y').' باشگاه قدرت', $footer);
    }

    public function test_homepage_keeps_full_footer(): void
    {
        $this->assertFullFooter($this->get(route('home'))->getContent());
    }

    public function test_about_page_keeps_full_footer(): void
    {
        $this->assertFullFooter($this->get(route('about'))->getContent());
    }

    public function test_packages_page_keeps_full_footer(): void
    {
        $this->assertMemberLayoutFooter($this->get(route('packages.index'))->getContent());
    }

    public function test_videos_page_keeps_full_footer(): void
    {
        $this->assertMemberLayoutFooter($this->get(route('videos.index'))->getContent());
    }
}
