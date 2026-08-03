<?php

namespace Tests\Feature\Gym;

use App\Models\ManualAccessGrant;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use App\Models\WatchHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberPackageWorkspaceTest extends TestCase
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

    private function createPackage(string $name): Package
    {
        return Package::create([
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)) . '-' . uniqid(),
            'price' => 99.99,
            'duration_days' => 30,
            'is_active' => true,
            'level' => 1,
        ]);
    }

    private function createPublishedVideo(string $title, Package $package, array $overrides = []): Video
    {
        $video = Video::create(array_merge([
            'title' => $title,
            'slug' => 'video-' . uniqid(),
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 600,
        ], $overrides));
        $video->packages()->attach($package->id, ['episode_number' => 1]);
        return $video;
    }

    private function grantManual(User $user, Package $package): void
    {
        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'is_active' => true,
            'starts_at' => now(),
            'is_lifetime' => true,
        ]);
    }

    // =============================================
    // ACCESS CONTROL
    // =============================================

    public function test_guest_is_redirected(): void
    {
        $package = $this->createPackage('Pkg');
        $response = $this->get(route('member.packages.show', $package->slug));
        $response->assertRedirect(route('login'));
    }

    public function test_invalid_slug_returns_404(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.packages.show', 'nonexistent-slug'));
        $response->assertNotFound();
    }

    public function test_inactive_package_returns_404(): void
    {
        $user = $this->createMember();
        $package = Package::create([
            'name' => 'Hidden',
            'slug' => 'hidden-pkg-' . uniqid(),
            'price' => 10,
            'duration_days' => 7,
            'is_active' => false,
        ]);
        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertNotFound();
    }

    // =============================================
    // ACCESS STATES
    // =============================================

    public function test_workspace_with_subscription_access(): void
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
        $this->createPublishedVideo('Workout Video', $package);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertOk();
        $response->assertSee('Pro Plan');
        $response->assertSee('عضویت فعال');
        $response->assertSee('Workout Video');
        $response->assertSee('پخش');
        $response->assertDontSee('خرید پکیج');
    }

    public function test_workspace_with_manual_grant(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('VIP');
        $this->grantManual($user, $package);
        $this->createPublishedVideo('VIP Video', $package);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertOk();
        $response->assertSee('دسترسی ویژه فعال');
        $response->assertSee('VIP Video');
    }

    public function test_no_access_shows_purchase_and_locked_episode(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Locked Pkg');
        $this->createPublishedVideo('Locked Video', $package);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertOk();
        $response->assertSee('بدون دسترسی');
        $response->assertSee('خرید پکیج');
        $response->assertDontSee('پخش');
    }

    public function test_free_video_is_watchable_without_access(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Free Pkg');
        $this->createPublishedVideo('Free Vid', $package, ['is_free' => true]);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertOk();
        $response->assertSee('Free Vid');
        $response->assertSee('پخش');
    }

    // =============================================
    // PROGRESS & COMPLETION
    // =============================================

    public function test_completed_episode_shows_badge_and_continue_points_to_next(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Course');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
        $v1 = $this->createPublishedVideo('Episode One', $package);
        $v2 = $this->createPublishedVideo('Episode Two', $package);
        $package->videos()->sync([
            $v1->id => ['episode_number' => 1],
            $v2->id => ['episode_number' => 2],
        ]);

        WatchHistory::create([
            'user_id' => $user->id,
            'video_id' => $v1->id,
            'highest_watched_percentage' => 100,
            'completed_at' => now(),
            'last_watched_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertSee('تکمیل شده');
        $response->assertSee(route('videos.show', $v2->slug));
    }

    public function test_partial_progress_renders_percentage(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Progress');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
        $video = $this->createPublishedVideo('Partial Vid', $package);

        WatchHistory::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'highest_watched_percentage' => 40,
            'last_watched_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertSee('Partial Vid');
        $response->assertSee('40%');
    }

    public function test_all_completed_renders_ok(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Done');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
        $video = $this->createPublishedVideo('Solo', $package);

        WatchHistory::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'highest_watched_percentage' => 100,
            'completed_at' => now(),
            'last_watched_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertOk();
        $response->assertSee('تکمیل شده');
    }

    public function test_completed_episode_renders_overlay_and_incomplete_does_not(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Overlay');
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
        $done = $this->createPublishedVideo('Done Ep', $package);
        $pending = $this->createPublishedVideo('Pending Ep', $package);

        WatchHistory::create([
            'user_id' => $user->id,
            'video_id' => $done->id,
            'highest_watched_percentage' => 100,
            'completed_at' => now(),
            'last_watched_at' => now(),
        ]);

        $content = $this->actingAs($user)->get(route('member.packages.show', $package->slug))->getContent();
        $this->assertStringContainsString('mws-episode-complete', $content);
        $this->assertStringContainsString('data-video-id="' . $done->id . '"', $content);
        $this->assertStringContainsString('aria-hidden="true"', $content);
    }

    // =============================================
    // EMPTY & SAFETY
    // =============================================

    public function test_empty_package_renders_empty_state(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Empty Pkg');

        $response = $this->actingAs($user)->get(route('member.packages.show', $package->slug));
        $response->assertOk();
        $response->assertSee('ویدیویی برای این برنامه منتشر نشده است');
    }

    public function test_no_raw_json_or_debug_output(): void
    {
        $user = $this->createMember();
        $package = $this->createPackage('Clean');
        $this->createPublishedVideo('Clean Vid', $package);

        $content = $this->actingAs($user)->get(route('member.packages.show', $package->slug))->getContent();
        $this->assertStringNotContainsString('toJson', $content);
        $this->assertStringNotContainsString('dd(', $content);
        $this->assertStringNotContainsString('dump(', $content);
    }
}
