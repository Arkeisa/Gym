<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoPageCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create(['email' => 'member-cache@test.com']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        return $user->fresh();
    }

    private function createPackage(): Package
    {
        return Package::create([
            'name' => 'Cache Test Package',
            'slug' => 'cache-test-package',
            'price' => 100000,
            'duration_days' => 30,
        ]);
    }

    /**
     * Member with an active subscription to a package that owns a published,
     * completed video whose source file exists -> playable page.
     */
    private function createPlayableScenario(): array
    {
        $user = $this->createMember();
        $package = $this->createPackage();

        Storage::disk('media')->put('videos/page-cache.mp4', str_repeat('A', 1000));

        $video = Video::create([
            'title' => 'Cache Protected Video',
            'slug' => 'cache-protected-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/page-cache.mp4',
        ]);
        $video->packages()->attach($package->id);

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        return [$user, $video];
    }

    private function createLockedScenario(): Video
    {
        $package = $this->createPackage();

        $video = Video::create([
            'title' => 'Cache Locked Video',
            'slug' => 'cache-locked-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);

        return $video;
    }

    public function test_playable_video_page_sends_no_store_headers(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $cacheControl = $response->headers->get('Cache-Control');
        $this->assertNotNull($cacheControl);
        foreach (['private', 'no-store', 'no-cache', 'must-revalidate', 'max-age=0'] as $directive) {
            $this->assertStringContainsString($directive, $cacheControl);
        }
        $response->assertHeader('Pragma', 'no-cache');
        $response->assertHeader('Expires', '0');

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }

    public function test_locked_page_does_not_receive_no_store_headers(): void
    {
        $video = $this->createLockedScenario();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee('data-main-video-player');
        $cacheControl = $response->headers->get('Cache-Control');
        $this->assertTrue(
            $cacheControl === null || !str_contains($cacheControl, 'no-store'),
            'Locked page must not be served with media no-store headers.'
        );
    }

    public function test_debug_panel_does_not_expose_signed_query(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug) . '?media_debug=1');

        $response->assertStatus(200);
        $html = $response->getContent();
        preg_match('/<div id="media-debug-panel".*?<!-- \/media-debug-panel -->/s', $html, $m);
        $this->assertNotEmpty($m, 'Debug panel must be rendered with ?media_debug=1.');
        $this->assertStringNotContainsString('signature=', $m[0], 'Debug panel must not expose the signed query.');
        $this->assertStringNotContainsString('expires=', $m[0], 'Debug panel must not expose the signed query.');
        $this->assertStringContainsString('کپی گزارش پخش', $m[0]);

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }

    public function test_normal_playable_page_has_no_debug_panel(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee('media-debug-panel');

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }

    public function test_playable_page_renders_exactly_one_main_player(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match_all('/<video\b(?=[^>]*data-main-video-player)[^>]*>/', $html, $m);
        $this->assertCount(1, $m[0], 'Exactly one main video player element must be rendered.');

        preg_match_all('/<video\b[^>]*>/', $html, $all);
        $this->assertCount(1, $all[0], 'Exactly one playable video element must be rendered.');

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }

    public function test_custom_controls_operate_on_the_main_player(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $html = $response->getContent();

        // The single <video> owns both the marker and the Alpine ref used by controls.
        $this->assertMatchesRegularExpression(
            '/<video\b(?=[^>]*data-main-video-player)(?=[^>]*x-ref="videoPlayer")[^>]*>/',
            $html
        );
        // Central and bottom play buttons both drive togglePlay on that ref.
        $this->assertStringContainsString('@click="togglePlay()"', $html);
        $this->assertStringContainsString('this.$refs.videoPlayer', $html);

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }

    public function test_playable_page_renders_failure_state_ui(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('بارگذاری ویدیو انجام نشد.');
        $response->assertSee('تلاش مجدد');
        $response->assertSee('لینک پخش نیاز به تازه‌سازی دارد.');

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }

    public function test_playable_page_source_remains_a_signed_stream_url(): void
    {
        [$user, $video] = $this->createPlayableScenario();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $html = $response->getContent();
        $this->assertMatchesRegularExpression(
            '/<source\s+src="[^"]*\/media\/video\/' . $video->id . '\/stream\?[^"]*signature=[^"]*"\s+type="video\/mp4">/',
            $html
        );

        Storage::disk('media')->delete('videos/page-cache.mp4');
    }
}
