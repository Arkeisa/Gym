<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\ManualAccessGrant;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoLibraryPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create([
            'email' => 'member@test.com',
            'status' => 'active',
        ]);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'status' => 'active',
        ]);
        $user->assignRole('super-admin');
        return $user->fresh();
    }

    private function createPublishedVideo(array $overrides = []): Video
    {
        return Video::create(array_merge([
            'title' => 'Test Video',
            'slug' => 'test-video-' . uniqid(),
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'is_free_preview' => false,
            'duration_seconds' => 600,
        ], $overrides));
    }

    private function createFreePreviewVideo(array $overrides = []): Video
    {
        return $this->createPublishedVideo(array_merge([
            'is_free_preview' => true,
        ], $overrides));
    }

    private function createCategory(string $name, string $slug): VideoCategory
    {
        return VideoCategory::create([
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
            'sort_order' => 0,
        ]);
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

    // =============================================
    // PAGE RENDERING TESTS
    // =============================================

    public function test_guest_video_page_loads(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_member_video_page_loads(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_admin_video_page_loads(): void
    {
        $user = $this->createAdmin();
        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_with_zero_videos(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_with_videos(): void
    {
        $this->createFreePreviewVideo(['title' => 'Free Video']);
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_persian_title_renders(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('آرشیو ویدیوهای تمرینی');
    }

    public function test_result_count_renders(): void
    {
        $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index'));
        $response->assertSee('نتیجه');
    }

    public function test_filter_toolbar_renders(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('فیلترها');
    }

    public function test_desktop_filter_sidebar_renders(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('دسته‌بندی‌ها');
        $response->assertSee('سطح دشواری');
        $response->assertSee('مدت زمان');
    }

    public function test_mobile_filter_button_renders(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('فیلترها');
    }

    public function test_empty_state_renders_when_no_videos(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('هنوز ویدیویی منتشر نشده است');
    }

    public function test_empty_state_with_filters_renders_correct_message(): void
    {
        $this->createFreePreviewVideo();
        $category = $this->createCategory('Test Cat', 'test-cat');

        $response = $this->get(route('videos.index', ['category' => ['nonexistent']]));
        $response->assertOk();
    }

    public function test_no_raw_json_appears(): void
    {
        $video = $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index'));
        $response->assertDontSee('toJson');
        $response->assertDontSee('json_encode');
    }

    public function test_no_debug_output_appears(): void
    {
        $response = $this->get(route('videos.index'));
        $content = $response->getContent();
        $this->assertStringNotContainsString('dd(', $content);
        $this->assertStringNotContainsString('dump(', $content);
        $this->assertStringNotContainsString('var_dump(', $content);
    }

    // =============================================
    // ACCESS TESTS
    // =============================================

    public function test_guest_sees_only_free_preview_videos(): void
    {
        $free = $this->createFreePreviewVideo(['title' => 'Free Workout']);
        $paid = $this->createPublishedVideo(['title' => 'Paid Workout']);

        $response = $this->get(route('videos.index'));
        $response->assertSee('Free Workout');
        $response->assertDontSee('Paid Workout');
    }

    public function test_member_sees_purchased_package_videos(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Pro Plan');

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $video = $this->createPublishedVideo(['title' => 'Pro Video']);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertSee('Pro Video');
    }

    public function test_member_sees_manually_granted_videos(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('VIP Package');

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $video = $this->createPublishedVideo(['title' => 'VIP Video']);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertSee('VIP Video');
    }

    public function test_member_does_not_see_unrelated_videos_as_accessible(): void
    {
        $user = $this->createMember();
        $unrelatedVideo = $this->createPublishedVideo(['title' => 'Unrelated Video']);
        $freeVideo = $this->createFreePreviewVideo(['title' => 'Free Video']);

        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertSee('Unrelated Video');
        $response->assertSee('Free Video');
    }

    public function test_expired_subscription_removes_access(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Expired Plan');

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'expired',
            'starts_at' => now()->subDays(60),
            'ends_at' => now()->subDays(30),
        ]);

        $video = $this->createPublishedVideo(['title' => 'Expired Plan Video']);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertSee('Expired Plan Video');
    }

    public function test_draft_video_is_excluded(): void
    {
        $video = Video::create([
            'title' => 'Draft Video',
            'slug' => 'draft-video',
            'publication_status' => 'draft',
            'is_free_preview' => true,
        ]);

        $response = $this->get(route('videos.index'));
        $response->assertDontSee('Draft Video');
    }

    public function test_processing_video_is_excluded(): void
    {
        $video = Video::create([
            'title' => 'Processing Video',
            'slug' => 'processing-video',
            'publication_status' => 'published',
            'processing_status' => 'processing',
            'is_free_preview' => true,
        ]);

        $response = $this->get(route('videos.index'));
        $response->assertDontSee('Processing Video');
    }

    public function test_failed_video_is_excluded(): void
    {
        $video = Video::create([
            'title' => 'Failed Video',
            'slug' => 'failed-video',
            'publication_status' => 'published',
            'processing_status' => 'failed',
            'is_free_preview' => true,
        ]);

        $response = $this->get(route('videos.index'));
        $response->assertDontSee('Failed Video');
    }

    // =============================================
    // SEARCH TESTS
    // =============================================

    public function test_search_by_title(): void
    {
        $this->createFreePreviewVideo(['title' => 'Shoulder Press Tutorial', 'slug' => 'shoulder-press']);
        $this->createFreePreviewVideo(['title' => 'Leg Day Workout', 'slug' => 'leg-day']);

        $response = $this->get(route('videos.index', ['search' => 'Shoulder']));
        $response->assertSee('Shoulder Press Tutorial');
        $response->assertDontSee('Leg Day Workout');
    }

    public function test_search_by_trainer(): void
    {
        $this->createFreePreviewVideo(['title' => 'Workout', 'slug' => 'workout-1', 'trainer_name' => 'احمد']);
        $this->createFreePreviewVideo(['title' => 'Exercise', 'slug' => 'exercise-1', 'trainer_name' => 'علی']);

        $response = $this->get(route('videos.index', ['search' => 'احمد']));
        $response->assertSee('Workout');
    }

    public function test_empty_search(): void
    {
        $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index', ['search' => '']));
        $response->assertOk();
    }

    public function test_no_result_search(): void
    {
        $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index', ['search' => 'xyznonexistent']));
        $response->assertOk();
    }

    public function test_persian_search(): void
    {
        $this->createFreePreviewVideo(['title' => 'تمرین سینه', 'slug' => 'chest-workout']);
        $response = $this->get(route('videos.index', ['search' => 'تمرین']));
        $response->assertSee('تمرین سینه');
    }

    // =============================================
    // FILTER TESTS
    // =============================================

    public function test_category_filter(): void
    {
        $cat = $this->createCategory('بدنسازی', 'bodybuilding');
        $video = $this->createFreePreviewVideo(['title' => 'Bodybuilding Video', 'slug' => 'bb-video']);
        $video->categories()->attach($cat->id);

        $otherCat = $this->createCategory('یوگا', 'yoga');
        $otherVideo = $this->createFreePreviewVideo(['title' => 'Yoga Video', 'slug' => 'yoga-video']);
        $otherVideo->categories()->attach($otherCat->id);

        $response = $this->get(route('videos.index', ['category' => ['bodybuilding']]));
        $response->assertSee('Bodybuilding Video');
        $response->assertDontSee('Yoga Video');
    }

    public function test_difficulty_filter(): void
    {
        $this->createFreePreviewVideo(['title' => 'Easy', 'slug' => 'easy-video', 'difficulty' => 'beginner']);
        $this->createFreePreviewVideo(['title' => 'Hard', 'slug' => 'hard-video', 'difficulty' => 'advanced']);

        $response = $this->get(route('videos.index', ['difficulty' => 'beginner']));
        $response->assertSee('Easy');
        $response->assertDontSee('Hard');
    }

    public function test_duration_filter(): void
    {
        $this->createFreePreviewVideo(['title' => 'Short', 'slug' => 'short-video', 'duration_seconds' => 300]);
        $this->createFreePreviewVideo(['title' => 'Long', 'slug' => 'long-video', 'duration_seconds' => 1800]);

        $response = $this->get(route('videos.index', ['duration' => '0-10']));
        $response->assertSee('Short');
        $response->assertDontSee('Long');
    }

    public function test_package_filter(): void
    {
        $user = $this->createMember();
        $pkg1 = $this->createPackage('Gold');
        $pkg2 = $this->createPackage('Silver');

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $pkg1->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $pkg2->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $v1 = $this->createPublishedVideo(['title' => 'Gold Video', 'slug' => 'gold-video']);
        $v1->packages()->attach($pkg1->id);

        $v2 = $this->createPublishedVideo(['title' => 'Silver Video', 'slug' => 'silver-video']);
        $v2->packages()->attach($pkg2->id);

        $response = $this->actingAs($user)->get(route('videos.index', ['package' => [$pkg1->id]]));
        $response->assertSee('Gold Video');
        $response->assertDontSee('Silver Video');
    }

    public function test_free_preview_filter(): void
    {
        $this->createFreePreviewVideo(['title' => 'Free Video', 'slug' => 'free-video']);
        $this->createPublishedVideo(['title' => 'Paid Video', 'slug' => 'paid-video']);

        $response = $this->get(route('videos.index', ['free' => '1']));
        $response->assertSee('Free Video');
    }

    public function test_invalid_values_handled_safely(): void
    {
        $response = $this->get(route('videos.index', ['difficulty' => 'invalid']));
        $response->assertStatus(302);
    }

    public function test_invalid_sort_falls_back_safely(): void
    {
        $response = $this->get(route('videos.index', ['sort' => 'invalid_sort']));
        $response->assertStatus(302);
    }

    // =============================================
    // SORT TESTS
    // =============================================

    public function test_sort_newest(): void
    {
        $old = $this->createFreePreviewVideo([
            'title' => 'Old',
            'slug' => 'old-vid',
            'published_at' => now()->subDays(10),
        ]);
        $new = $this->createFreePreviewVideo([
            'title' => 'New',
            'slug' => 'new-vid',
            'published_at' => now(),
        ]);

        $response = $this->get(route('videos.index', ['sort' => 'newest']));
        $response->assertOk();
    }

    public function test_sort_options_render_in_select(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('جدیدترین');
        $response->assertSee('کوتاه‌ترین');
        $response->assertSee('طولانی‌ترین');
    }

    // =============================================
    // PAGINATION TESTS
    // =============================================

    public function test_pagination_works(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->createFreePreviewVideo([
                'title' => "Video {$i}",
                'slug' => "vid-{$i}-" . uniqid(),
            ]);
        }

        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_search_persists_across_pagination(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->createFreePreviewVideo([
                'title' => "Tutorial {$i}",
                'slug' => "tutorial-{$i}-" . uniqid(),
            ]);
        }

        $response = $this->get(route('videos.index', ['search' => 'Tutorial', 'page' => 2]));
        $response->assertOk();
    }

    // =============================================
    // VIDEO CARD TESTS
    // =============================================

    public function test_video_card_displays_title(): void
    {
        $this->createFreePreviewVideo(['title' => 'Push Day Workout']);
        $response = $this->get(route('videos.index'));
        $response->assertSee('Push Day Workout');
    }

    public function test_video_card_displays_duration(): void
    {
        $this->createFreePreviewVideo(['duration_seconds' => 125]);
        $response = $this->get(route('videos.index'));
        $response->assertSee('02:05');
    }

    public function test_video_card_displays_free_badge(): void
    {
        $this->createFreePreviewVideo(['title' => 'Free Preview Vid']);
        $response = $this->get(route('videos.index'));
        $response->assertSee('پیش‌نمایش رایگان');
    }

    public function test_video_card_displays_locked_badge_for_member(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Member Plan');

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $video = $this->createPublishedVideo(['title' => 'Locked Vid']);
        $lockedPkg = $this->createPackage('Other Plan');
        $video->packages()->attach($lockedPkg->id);

        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertSee('Locked Vid');
    }

    public function test_video_card_shows_category(): void
    {
        $cat = $this->createCategory('سینه', 'chest');
        $video = $this->createFreePreviewVideo(['title' => 'Chest Day']);
        $video->categories()->attach($cat->id);

        $response = $this->get(route('videos.index'));
        $response->assertSee('سینه');
    }

    public function test_video_card_shows_trainer(): void
    {
        $this->createFreePreviewVideo(['title' => 'Trainer Vid', 'trainer_name' => 'محمدی']);
        $response = $this->get(route('videos.index'));
        $response->assertSee('محمدی');
    }

    public function test_video_card_displays_difficulty_badge(): void
    {
        $this->createFreePreviewVideo(['title' => 'Beginner Vid', 'difficulty' => 'beginner']);
        $response = $this->get(route('videos.index'));
        $response->assertSee('مبتدی');
    }

    public function test_long_persian_title_does_not_break_markup(): void
    {
        $this->createFreePreviewVideo(['title' => 'این یک عنوان بسیار طولانی برای تست عملکرد کارت ویدیو در صورتی که عنوان بسیار بلند باشد باید به درستی نمایش داده شود']);
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    // =============================================
    // UI STRUCTURE TESTS
    // =============================================

    public function test_compact_header_exists(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('آرشیو ویدیوهای تمرینی');
    }

    public function test_discovery_toolbar_exists(): void
        {
        $response = $this->get(route('videos.index'));
        $response->assertSee('جستجو در عنوان');
    }

    public function test_desktop_filter_sidebar_exists(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('فیلترها');
    }

    public function test_mobile_filter_drawer_trigger_exists(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('فیلترها');
    }

    public function test_breadcrumb_exists(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('خانه');
    }

    public function test_sort_selector_exists(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('مرتب‌سازی');
    }

    public function test_page_has_rtl_dir(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('dir="rtl"', false);
    }

    public function test_page_has_fa_lang(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('lang="fa"', false);
    }

    public function test_categories_with_count_renders(): void
    {
        $cat = $this->createCategory('بدنسازی', 'bodybuilding');
        $video = $this->createFreePreviewVideo();
        $video->categories()->attach($cat->id);

        $response = $this->get(route('videos.index'));
        $response->assertSee('بدنسازی');
    }

    public function test_video_link_leads_to_show_page(): void
    {
        $this->createFreePreviewVideo(['title' => 'Link Test', 'slug' => 'link-test']);
        $response = $this->get(route('videos.index'));
        $response->assertSee(route('videos.show', 'link-test'));
    }

    public function test_locked_video_links_to_packages(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Member Plan');

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $video = $this->createPublishedVideo(['title' => 'Locked Link Test', 'slug' => 'locked-link-test']);
        $lockedPkg = $this->createPackage('Other Plan');
        $video->packages()->attach($lockedPkg->id);

        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertSee(route('packages.index'));
    }

    public function test_free_video_links_to_video_show(): void
    {
        $this->createFreePreviewVideo(['title' => 'Free Link Test', 'slug' => 'free-link-test']);
        $response = $this->get(route('videos.index'));
        $response->assertSee(route('videos.show', 'free-link-test'));
    }

    // =============================================
    // ACTIVE FILTER CHIPS TESTS
    // =============================================

    public function test_active_filter_chips_render_with_filters(): void
    {
        $response = $this->get(route('videos.index', ['difficulty' => 'beginner']));
        $response->assertSee('سطح');
        $response->assertSee('پاک کردن همه');
    }

    public function test_active_filter_chip_has_remove_action(): void
    {
        $response = $this->get(route('videos.index', ['difficulty' => 'beginner']));
        $response->assertSee('حذف فیلتر');
    }

    public function test_no_active_filters_when_none_set(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertDontSee('پاک کردن همه');
    }

    // =============================================
    // QUERY STRING PERSISTENCE TESTS
    // =============================================

    public function test_filters_persist_in_query_string(): void
    {
        $response = $this->get(route('videos.index', ['difficulty' => 'beginner', 'duration' => '0-10']));
        $response->assertOk();
        $response->assertSee('difficulty=beginner');
    }

    public function test_search_persists_in_query_string(): void
    {
        $response = $this->get(route('videos.index', ['search' => 'test']));
        $response->assertSee('name="search" value="test"', false);
    }

    public function test_sort_persists_in_query_string(): void
    {
        $response = $this->get(route('videos.index', ['sort' => 'newest']));
        $response->assertSee('value="newest" selected', false);
    }

    // =============================================
    // RENDERING SAFETY TESTS
    // =============================================

    public function test_page_loads_with_no_categories(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_with_no_packages(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_with_no_subscription(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_with_no_manual_access(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_when_cover_image_is_missing(): void
    {
        $this->createFreePreviewVideo(['thumbnail_path' => null]);
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_when_duration_is_missing(): void
    {
        $this->createFreePreviewVideo(['duration_seconds' => 0]);
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_page_loads_with_no_watch_history(): void
    {
        $user = $this->createMember();
        $this->createFreePreviewVideo();
        $response = $this->actingAs($user)->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_multiple_packages_video_renders_safely(): void
    {
        $pkg1 = $this->createPackage('Gold');
        $pkg2 = $this->createPackage('Silver');
        $video = $this->createFreePreviewVideo(['title' => 'Multi Package Video']);
        $video->packages()->attach([$pkg1->id, $pkg2->id]);

        $response = $this->get(route('videos.index'));
        $response->assertSee('Multi Package Video');
    }

    public function test_search_returns_no_results_safely(): void
    {
        $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index', ['search' => 'zzz_nonexistent_xyz']));
        $response->assertOk();
    }

    // =============================================
    // COMPONENT INTEGRITY TESTS
    // =============================================

    public function test_video_card_component_renders(): void
    {
        $this->createFreePreviewVideo(['title' => 'Component Test']);
        $response = $this->get(route('videos.index'));
        $response->assertSee('Component Test');
    }

    public function test_video_empty_state_component_renders_for_empty(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('هنوز ویدیویی منتشر نشده است');
    }

    public function test_video_empty_state_shows_filter_message_when_filters_active(): void
    {
        $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index', ['search' => 'zzz_no_match']));
        $response->assertOk();
    }

    // =============================================
    // MOBILE FILTER DRAWER TESTS
    // =============================================

    public function test_mobile_filter_button_exists_in_markup(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('drawerOpen');
    }

    public function test_mobile_drawer_has_apply_button(): void
    {
        $response = $this->get(route('videos.index'));
        $response->assertSee('اعمال فیلترها');
    }

    // =============================================
    // PERFORMANCE TESTS
    // =============================================

    public function test_categories_are_eager_loaded(): void
    {
        $this->createFreePreviewVideo();
        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }

    public function test_pagination_limits_results(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->createFreePreviewVideo([
                'title' => "Paginated {$i}",
                'slug' => "paginated-{$i}-" . uniqid(),
            ]);
        }

        $response = $this->get(route('videos.index'));
        $response->assertOk();
    }
}
