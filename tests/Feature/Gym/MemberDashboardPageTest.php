<?php

namespace Tests\Feature\Gym;

use App\Models\ManualAccessGrant;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use App\Models\WatchHistory;
use App\Models\WeightEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberDashboardPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(array $overrides = []): User
    {
        $user = User::factory()->create(array_merge([
            'email' => 'member@test.com',
            'status' => 'active',
        ], $overrides));
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function createPackage(string $name): Package
    {
        return Package::create([
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)) . '-' . uniqid(),
            'price' => 99.99,
            'duration_days' => 30,
            'is_active' => true,
        ]);
    }

    private function createPublishedVideo(string $title, Package $package): Video
    {
        $video = Video::create([
            'title' => $title,
            'slug' => 'video-' . uniqid(),
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 600,
        ]);
        $video->packages()->attach($package->id, ['episode_number' => 1]);
        return $video;
    }

    // =============================================
    // ACCESS CONTROL
    // =============================================

    public function test_member_dashboard_loads(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertOk();
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get(route('member.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_has_member_dashboard_marker(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('data-member-dashboard');
        $response->assertSee('مرکز عملکرد ورزشکار');
    }

    // =============================================
    // HERO IDENTITY
    // =============================================

    public function test_hero_shows_full_name_with_alias(): void
    {
        $user = $this->createMember([
            'name' => 'علی',
            'lastname' => 'بابایی',
            'athlete_name' => 'iron-man',
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('علی بابایی', false);
        $response->assertSee('iron-man', false);
    }

    public function test_hero_shows_full_name_without_alias_when_equal(): void
    {
        $user = $this->createMember([
            'name' => 'علی',
            'lastname' => 'بابایی',
            'athlete_name' => 'علی بابایی',
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('علی بابایی', false);
    }

    public function test_hero_does_not_duplicate_alias_when_same_as_full_name(): void
    {
        $user = $this->createMember([
            'name' => 'علی',
            'lastname' => 'بابایی',
            'athlete_name' => 'علی بابایی',
        ]);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertLessThanOrEqual(1, substr_count($content, 'apcc-hero-alias'));
    }

    public function test_no_access_state_renders_discovery(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('بدون دسترسی فعال');
        $response->assertSee('سفر تمرینی خود را شروع کنید');
        $response->assertSee('کشف پکیج‌ها');
    }

    // =============================================
    // ACCESS STATES
    // =============================================

    public function test_manual_grant_state_renders_special_badge(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('VIP');
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
            'is_lifetime' => true,
        ]);
        $this->createPublishedVideo('VIP Video', $package);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('دسترسی ویژه فعال');
        $response->assertSee('VIP');
        $response->assertSee('ورود به برنامه');
    }

    public function test_active_subscription_state_renders(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Pro');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
        $this->createPublishedVideo('Pro Video', $package);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('عضویت فعال');
        $response->assertSee('Pro');
        $response->assertSee('ورود به برنامه');
    }

    public function test_package_grid_links_to_workspace_for_accessible_packages(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Grid Pkg');
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);
        $this->createPublishedVideo('Grid Video', $package);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('ورود به برنامه');
        $response->assertSee(route('member.packages.show', $package->slug));
    }

    public function test_inaccessible_packages_are_not_shown_in_programs(): void
    {
        $user = $this->createMember();
        $this->createPackage('Buy Me');

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('هنوز برنامه فعالی ندارید');
        $response->assertSee('مشاهده پکیج‌ها');
        $response->assertDontSee('Buy Me');
        $response->assertDontSee('خرید پکیج');
    }

    // =============================================
    // WEIGHT CHART + QUICK LOG
    // =============================================

    public function test_weight_chart_renders_with_entries(): void
    {
        $user = $this->createMember();
        WeightEntry::create(['user_id' => $user->id, 'weight_kg' => 80.5, 'recorded_at' => now()->subDays(2)]);
        WeightEntry::create(['user_id' => $user->id, 'weight_kg' => 79.2, 'recorded_at' => now()]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('روند وزن');
        $response->assertSee('وزن فعلی');
        $response->assertDontSee('هنوز داده‌ای ثبت نشده است');
    }

    public function test_weight_chart_empty_state_renders(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('هنوز داده‌ای ثبت نشده است');
    }

    public function test_quick_log_form_renders(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee(route('member.weight.store'));
        $response->assertSee('name="weight_kg"', false);
        $response->assertSee('ثبت وزن');
    }

    // =============================================
    // CONTENT & METRICS
    // =============================================

    public function test_continue_watching_renders_incomplete_video(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('CW');
        $video = $this->createPublishedVideo('Half Watched', $package);
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);
        WatchHistory::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'highest_watched_percentage' => 45,
            'last_watched_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('ادامه تماشا');
        $response->assertSee('Half Watched');
        $response->assertSee(route('videos.show', $video->slug));
    }

    public function test_quick_access_dock_renders_four_items(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('data-qa="programs"', false);
        $response->assertSee('data-qa="videos"', false);
        $response->assertSee('data-qa="packages"', false);
        $response->assertSee('data-qa="orders"', false);
        $response->assertSee('برنامه‌های من');
        $response->assertSee('ویدیوها');
        $response->assertSee('پکیج‌ها');
        $response->assertSee('سفارشات');
        $response->assertSee(route('member.orders.index'));
    }

    public function test_no_raw_json_or_debug_output(): void
    {
        $user = $this->createMember();
        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertStringNotContainsString('toJson', $content);
        $this->assertStringNotContainsString('dd(', $content);
        $this->assertStringNotContainsString('dump(', $content);
    }

    // =============================================
    // ACCESS FILTERING (excluded at the source)
    // =============================================

    public function test_expired_subscription_package_is_not_shown(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Expired');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now()->subDays(40),
            'ends_at' => now()->subDays(10),
        ]);
        $this->createPublishedVideo('Expired Vid', $package);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertDontSee('Expired');
        $response->assertDontSee('Expired Vid');
    }

    public function test_inactive_manual_grant_package_is_not_shown(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Revoked');
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => false,
            'starts_at' => now(),
        ]);
        $this->createPublishedVideo('Revoked Vid', $package);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertDontSee('Revoked');
        $response->assertDontSee('Revoked Vid');
    }

    public function test_duplicate_entitlements_render_single_card(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Dup');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);
        $this->createPublishedVideo('Dup Vid', $package);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertEquals(1, substr_count($content, 'data-pkg-id="' . $package->id . '"'));
        $this->assertEquals(1, substr_count($content, 'data-pkg-card '));
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('Dup');
    }

    // =============================================
    // STRUCTURE: Quick Access, removed sections
    // =============================================

    public function test_quick_access_appears_before_programs(): void
    {
        $user = $this->createMember();
        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertGreaterThan(
            strpos($content, 'data-quick-access'),
            strpos($content, 'id="programs"')
        );
    }

    public function test_training_path_section_is_removed(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertDontSee('مسیر تمرینی شما');
        $response->assertDontSee('Training Path');
    }

    public function test_redundant_stat_cards_are_removed(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Stats');
        $this->createPublishedVideo('S1', $package);
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertDontSee('ویدیو در دسترس');
        $response->assertDontSee('شروع شده');
        $response->assertDontSee('پروفایل 100');
    }

    // =============================================
    // PROFILE COMPLETION REMINDER
    // =============================================

    public function test_profile_reminder_shown_when_incomplete(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('پروفایل ورزشی خود را کامل کنید');
        $response->assertSee(route('member.profile.edit'));
    }

    public function test_profile_reminder_hidden_when_profile_complete(): void
    {
        $user = $this->createMember();
        $user->profile()->update([
            'phone' => '09120000000',
            'birth_date' => '1990-01-01',
            'gender' => 'male',
            'height' => 180,
            'current_weight' => 80,
            'starting_weight' => 85,
            'fitness_goal' => 'muscle',
            'experience_level' => 'beginner',
            'bio' => 'bio text',
            'profile_photo_path' => 'avatar.jpg',
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertSee('پروفایل کامل');
        $response->assertDontSee('پروفایل ورزشی خود را کامل کنید');
    }

    // =============================================
    // PACKAGE COMPLETION OVERLAY
    // =============================================

    public function test_completed_package_renders_completion_overlay(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Finished');
        $v1 = $this->createPublishedVideo('F1', $package);
        $v2 = $this->createPublishedVideo('F2', $package);
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);
        WatchHistory::create([
            'user_id' => $user->id, 'video_id' => $v1->id,
            'highest_watched_percentage' => 100, 'completed_at' => now(), 'last_watched_at' => now(),
        ]);
        WatchHistory::create([
            'user_id' => $user->id, 'video_id' => $v2->id,
            'highest_watched_percentage' => 100, 'completed_at' => now(), 'last_watched_at' => now(),
        ]);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertStringContainsString('data-pkg-completed', $content);
        $this->assertStringContainsString('<div class="apcc-pkg-complete" aria-hidden="true">', $content);
        $this->assertStringContainsString('تکمیل‌شده', $content);
    }

    public function test_partially_completed_package_has_no_completion_overlay(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Partial');
        $v1 = $this->createPublishedVideo('P1', $package);
        $v2 = $this->createPublishedVideo('P2', $package);
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);
        WatchHistory::create([
            'user_id' => $user->id, 'video_id' => $v1->id,
            'highest_watched_percentage' => 100, 'completed_at' => now(), 'last_watched_at' => now(),
        ]);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertStringNotContainsString('data-pkg-completed', $content);
        $this->assertStringNotContainsString('<div class="apcc-pkg-complete"', $content);
    }

    public function test_zero_video_package_is_never_completed(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('NoVideos');
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertStringContainsString('NoVideos', $content);
        $this->assertStringNotContainsString('data-pkg-completed', $content);
        $this->assertStringNotContainsString('<div class="apcc-pkg-complete"', $content);
    }

    public function test_completion_overlay_is_aria_hidden_for_screen_readers(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('A11y');
        $video = $this->createPublishedVideo('A1', $package);
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
        ]);
        WatchHistory::create([
            'user_id' => $user->id, 'video_id' => $video->id,
            'highest_watched_percentage' => 100, 'completed_at' => now(), 'last_watched_at' => now(),
        ]);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertStringContainsString('<div class="apcc-pkg-complete" aria-hidden="true">', $content);
    }

    // =============================================
    // CHART REGRESSION (no leftover framework bindings)
    // =============================================

    public function test_chart_has_no_leftover_vue_bindings(): void
    {
        $user = $this->createMember();
        WeightEntry::create(['user_id' => $user->id, 'weight_kg' => 80.5, 'recorded_at' => now()->subDays(2)]);
        WeightEntry::create(['user_id' => $user->id, 'weight_kg' => 79.2, 'recorded_at' => now()]);

        $content = $this->actingAs($user)->get(route('member.dashboard'))->getContent();
        $this->assertStringNotContainsString(':points="', $content);
    }
}
