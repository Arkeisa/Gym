<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use App\Services\PackageAccessService;
use App\Services\VideoPlaybackService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithMediaStreams;
use Tests\TestCase;

class PackageOnlyEntitlementTest extends TestCase
{
    use RefreshDatabase, InteractsWithMediaStreams;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    protected function tearDown(): void
    {
        unset($_SERVER['HTTP_RANGE']);
        parent::tearDown();
    }

    private function createActiveUser(): User
    {
        $user = User::factory()->create([
            'email' => 'member@test.com',
        ]);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        return $user->fresh();
    }

    private function createPackageOnlyVideo(string $file): array
    {
        $package = Package::create(['name' => 'Package A', 'slug' => 'package-a', 'price' => 500000, 'duration_days' => 30]);

        $fullPath = public_path('uploads/videos/' . $file);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, str_repeat('A', 1000));

        $video = Video::create([
            'title' => 'Package Only Video',
            'slug' => 'package-only-' . $file,
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/' . $file,
        ]);
        $video->packages()->attach($package->id);

        return [$package, $video];
    }

    private function subscribe(User $user, Package $package): void
    {
        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);
    }

    public function test_canonical_access_service_allows_entitled_user(): void
    {
        $user = $this->createActiveUser();
        [$package, $video] = $this->createPackageOnlyVideo('entitled-access.mp4');
        $this->subscribe($user, $package);

        $this->assertTrue(app(PackageAccessService::class)->canAccessVideo($user, $video));
        $this->assertEquals('accessible_paid', app(PackageAccessService::class)->getVideoAccessStatus($video, $user));

        $resolution = app(VideoPlaybackService::class)->resolve($video, $user);
        $this->assertEquals(VideoPlaybackService::MODE_FULL_PROGRESSIVE, $resolution['mode']);
    }

    public function test_show_page_renders_playable_for_entitled_user(): void
    {
        $user = $this->createActiveUser();
        [$package, $video] = $this->createPackageOnlyVideo('entitled-page.mp4');
        $this->subscribe($user, $package);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('<video x-ref="videoPlayer"', false);
        $response->assertDontSee('این ویدیو بخشی از یک پکیج می‌باشد');
    }

    public function test_canonical_access_service_returns_locked_without_access(): void
    {
        $user = $this->createActiveUser();
        [$package, $video] = $this->createPackageOnlyVideo('locked-access.mp4');

        $this->assertFalse(app(PackageAccessService::class)->canAccessVideo($user, $video));
        $this->assertEquals('locked', app(PackageAccessService::class)->getVideoAccessStatus($video, $user));

        $resolution = app(VideoPlaybackService::class)->resolve($video, $user);
        $this->assertEquals(VideoPlaybackService::MODE_LOCKED, $resolution['mode']);
    }

    public function test_show_page_renders_locked_without_access(): void
    {
        $user = $this->createActiveUser();
        [$package, $video] = $this->createPackageOnlyVideo('locked-page.mp4');

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('این ویدیو بخشی از یک پکیج می‌باشد');
        $response->assertDontSee('<video x-ref="videoPlayer"', false);
    }

    public function test_stream_authorized_with_correct_range_for_entitled_user(): void
    {
        $user = $this->createActiveUser();
        [$package, $video] = $this->createPackageOnlyVideo('entitled-range.mp4');
        $this->subscribe($user, $package);
        $_SERVER['HTTP_RANGE'] = 'bytes=200-599';

        $response = $this->actingAs($user)->get($this->streamUrl($video));

        $response->assertStatus(206);
        $response->assertHeader('Content-Range', 'bytes 200-599/1000');
        $response->assertHeader('Content-Length', '400');
    }

    public function test_unrelated_package_b_user_cannot_access_package_a_video(): void
    {
        $user = $this->createActiveUser();
        [$packageA, $video] = $this->createPackageOnlyVideo('unrelated-package.mp4');
        $packageB = Package::create(['name' => 'Package B', 'slug' => 'package-b', 'price' => 300000, 'duration_days' => 30]);
        $this->subscribe($user, $packageB);

        $this->assertFalse(app(PackageAccessService::class)->canAccessVideo($user, $video));

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(403);
    }

    public function test_stream_rejected_for_unrelated_package_b_guest(): void
    {
        $this->createActiveUser();
        [$packageA, $video] = $this->createPackageOnlyVideo('unrelated-guest.mp4');

        $response = $this->get($this->streamUrl($video));
        $response->assertStatus(403);
    }
}
