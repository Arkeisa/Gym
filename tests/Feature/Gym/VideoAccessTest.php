<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use App\Models\WatchHistory;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\InteractsWithMediaStreams;
use Tests\TestCase;

class VideoAccessTest extends TestCase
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

    public function test_free_video_progress_requires_auth(): void
    {
        $video = Video::create([
            'title' => 'Free Progress Test',
            'slug' => 'free-progress-test',
            'publication_status' => 'published',
            'duration_seconds' => 300,
            'is_free' => true,
        ]);

        $response = $this->postJson(route('member.videos.progress', $video->id), [
            'position' => 30,
            'total_watched' => 30,
        ]);

        $response->assertUnauthorized();
    }

    public function test_free_video_complete_requires_auth(): void
    {
        $video = Video::create([
            'title' => 'Free Complete Test',
            'slug' => 'free-complete-test',
            'publication_status' => 'published',
            'duration_seconds' => 300,
            'is_free' => true,
        ]);

        $response = $this->postJson(route('member.videos.complete', $video->id));

        $response->assertUnauthorized();
    }

    public function test_free_video_stream_allows_guest(): void
    {
        $video = Video::create([
            'title' => 'Free Stream Test',
            'slug' => 'free-stream-test',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/free_stream.mp4',
        ]);

        $fullPath = public_path('uploads/videos/free_stream.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $response = $this->get($this->streamUrl($video));

        $response->assertStatus(200);
    }

    public function test_member_video_requires_auth(): void
    {
        $package = Package::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price' => 49.99,
            'duration_days' => 30,
        ]);

        $video = Video::create([
            'title' => 'Premium Workout',
            'slug' => 'premium-workout',
            'publication_status' => 'published',
            'duration_seconds' => 600,
        ]);

        $video->packages()->attach($package->id);

        $response = $this->get(route('member.videos.play', $video->slug));

        $response->assertRedirect();
    }

    public function test_video_progress_can_be_updated(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Progress Video',
            'slug' => 'progress-video',
            'publication_status' => 'published',
            'duration_seconds' => 300,
        ]);

        $response = $this->actingAs($user)->postJson(route('member.videos.progress', $video->id), [
            'position' => 60,
            'total_watched' => 60,
        ]);

        $response->assertNoContent(204);

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
            'last_position_seconds' => 60,
        ]);
    }

    public function test_progress_repeated_saves_keep_single_history_row(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Dedup Video',
            'slug' => 'dedup-video',
            'publication_status' => 'published',
            'duration_seconds' => 300,
        ]);

        foreach ([30, 90, 150] as $position) {
            $this->actingAs($user)->postJson(route('member.videos.progress', $video->id), [
                'position' => $position,
                'total_watched' => $position,
            ])->assertNoContent(204);
        }

        $this->assertDatabaseCount('watch_histories', 1);
        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
            'last_position_seconds' => 150,
        ]);
    }

    public function test_progress_never_regresses_and_keeps_first_watch_metadata(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Stale Guard Video',
            'slug' => 'stale-guard-video',
            'publication_status' => 'published',
            'duration_seconds' => 300,
        ]);

        $this->actingAs($user)->postJson(route('member.videos.progress', $video->id), [
            'position' => 200,
            'total_watched' => 200,
        ])->assertNoContent(204);

        $history = WatchHistory::where('user_id', $user->id)->where('video_id', $video->id)->first();
        $firstWatchedAt = $history->first_watched_at;

        $this->actingAs($user)->postJson(route('member.videos.progress', $video->id), [
            'position' => 50,
            'total_watched' => 50,
        ])->assertNoContent(204);

        $history = WatchHistory::where('user_id', $user->id)->where('video_id', $video->id)->first();
        $this->assertEquals(200, (float) $history->last_position_seconds);
        $this->assertEquals(1, $history->playback_count);
        $this->assertEquals($firstWatchedAt->format('Y-m-d H:i:s'), $history->first_watched_at->format('Y-m-d H:i:s'));
    }

    public function test_progress_marks_completed_when_threshold_reached(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Auto Complete Video',
            'slug' => 'auto-complete-video',
            'publication_status' => 'published',
            'duration_seconds' => 300,
            'minimum_completion_percentage' => 80,
        ]);

        $this->actingAs($user)->postJson(route('member.videos.progress', $video->id), [
            'position' => 240,
            'total_watched' => 240,
        ])->assertNoContent(204);

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);

        $history = WatchHistory::where('user_id', $user->id)->where('video_id', $video->id)->first();
        $this->assertNotNull($history->completed_at);
    }

    public function test_video_can_be_completed(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Completable Video',
            'slug' => 'completable-video',
            'publication_status' => 'published',
            'duration_seconds' => 300,
        ]);

        $response = $this->actingAs($user)->postJson(route('member.videos.complete', $video->id));

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);

        $history = WatchHistory::where('user_id', $user->id)->where('video_id', $video->id)->first();
        $this->assertNotNull($history->completed_at);
    }

    public function test_standalone_paid_video_stream_rejected_for_non_entitled_member(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Standalone Paid Stream',
            'slug' => 'standalone-paid-stream',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 500000,
            'is_free' => false,
        ]);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(403);
    }

    public function test_standalone_paid_video_stream_rejected_for_guest(): void
    {
        $video = Video::create([
            'title' => 'Standalone Paid Guest Stream',
            'slug' => 'standalone-paid-guest-stream',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 500000,
            'is_free' => false,
        ]);

        $response = $this->get($this->streamUrl($video));
        $response->assertStatus(403);
    }

    public function test_video_checkout_page_accessible_for_standalone_paid_video(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/checkout-test.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Checkout Test Video',
            'slug' => 'checkout-test-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/checkout-test.mp4',
        ]);

        $response = $this->actingAs($user)->get(route('member.checkout.video.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
    }

    public function test_video_checkout_page_redirects_if_already_owned(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/checkout-owned.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Owned Video',
            'slug' => 'owned-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/checkout-owned.mp4',
        ]);

        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => 'paid',
            'subtotal' => 100000,
            'phone' => '',
            'address' => '',
            'final_total' => 100000,
        ]);
        $order->items()->create([
            'video_id' => $video->id,
            'title' => $video->title,
            'quantity' => 1,
            'price' => 100000,
            'original_price' => 100000,
            'image' => '',
        ]);
        \App\Models\Payment::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'provider' => 'test',
            'amount' => 100000,
            'currency' => 'IRR',
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get(route('member.checkout.video.show', $video->slug));

        $response->assertRedirect();
    }

    public function test_video_checkout_page_redirects_if_video_is_free(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/checkout-free.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Free Checkout Video',
            'slug' => 'free-checkout-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => true,
            'source_video_path' => 'videos/checkout-free.mp4',
        ]);

        $response = $this->actingAs($user)->get(route('member.checkout.video.show', $video->slug));

        $response->assertRedirect();
    }

    public function test_video_checkout_process_creates_order_and_payment(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/checkout-process.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Process Video',
            'slug' => 'process-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/checkout-process.mp4',
        ]);

        $response = $this->actingAs($user)->post(route('member.checkout.video.process', $video->slug));

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('order_items', [
            'video_id' => $video->id,
        ]);
    }

    public function test_video_checkout_process_redirects_if_already_purchased(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/checkout-already-purchased.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Already Purchased',
            'slug' => 'already-purchased',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/checkout-already-purchased.mp4',
        ]);

        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => 'paid',
            'subtotal' => 100000,
            'phone' => '',
            'address' => '',
            'final_total' => 100000,
        ]);
        $order->items()->create([
            'video_id' => $video->id,
            'title' => $video->title,
            'quantity' => 1,
            'price' => 100000,
            'original_price' => 100000,
            'image' => '',
        ]);
        \App\Models\Payment::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'provider' => 'test',
            'amount' => 100000,
            'currency' => 'IRR',
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->post(route('member.checkout.video.process', $video->slug));

        $response->assertRedirect();
    }

    public function test_video_checkout_process_rejects_package_video(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/checkout-package.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Package Video',
            'slug' => 'package-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'is_package_only' => true,
            'source_video_path' => 'videos/checkout-package.mp4',
        ]);

        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->post(route('member.checkout.video.process', $video->slug));

        $response->assertRedirect(route('packages.show', $package->slug));
    }

    public function test_stream_rejects_standalone_unpurchased_video(): void
    {
        $user = $this->createActiveUser();

        $fullPath = public_path('uploads/videos/stream-reject.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Stream Reject',
            'slug' => 'stream-reject',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/stream-reject.mp4',
        ]);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(403);
    }

    public function test_package_only_video_checkout_page_redirects_to_package(): void
    {
        $user = $this->createActiveUser();
        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Package Only Checkout',
            'slug' => 'package-only-checkout',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/package-only-checkout.mp4',
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('member.checkout.video.show', $video->slug));

        $response->assertRedirect(route('packages.show', $package->slug));
    }

    public function test_package_only_video_checkout_process_redirects_to_package(): void
    {
        $user = $this->createActiveUser();
        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Package Only Process',
            'slug' => 'package-only-process',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/package-only-process.mp4',
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->post(route('member.checkout.video.process', $video->slug));

        $response->assertRedirect(route('packages.show', $package->slug));
    }

    public function test_package_only_video_stream_rejected_without_access(): void
    {
        $user = $this->createActiveUser();
        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);

        $fullPath = public_path('uploads/videos/package-only-stream.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Package Only Stream',
            'slug' => 'package-only-stream',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/package-only-stream.mp4',
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(403);
    }

    public function test_package_only_video_stream_allowed_with_active_subscription(): void
    {
        $user = $this->createActiveUser();
        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);

        $fullPath = public_path('uploads/videos/package-only-subscribed.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Package Only Subscribed',
            'slug' => 'package-only-subscribed',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/package-only-subscribed.mp4',
        ]);
        $video->packages()->attach($package->id);

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(200);
    }

    public function test_package_only_video_shows_package_only_badge(): void
    {
        $user = $this->createActiveUser();
        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::factory()->create([
            'title' => 'Badge Video',
            'publication_status' => 'published',
            'is_free' => false,
            'is_package_only' => true,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('فقط پکیج');
    }

    private function createStreamTestFile(string $file): string
    {
        $fullPath = public_path('uploads/videos/' . $file);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, str_repeat('A', 1000));
        return 'videos/' . $file;
    }

    private function createPackageOnlyVideoWithAccess(string $file): array
    {
        $user = $this->createActiveUser();
        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Range Video ' . $file,
            'slug' => 'range-' . $file,
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => $this->createStreamTestFile($file),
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

    public function test_stream_from_start_range_returns_206_for_entitled_user(): void
    {
        [$user, $video] = $this->createPackageOnlyVideoWithAccess('range-start.mp4');
        $_SERVER['HTTP_RANGE'] = 'bytes=0-';

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(206);
        $response->assertHeader('Content-Range', 'bytes 0-999/1000');
        $response->assertHeader('Accept-Ranges', 'bytes');
    }

    public function test_stream_suffix_range_returns_last_bytes_for_entitled_user(): void
    {
        [$user, $video] = $this->createPackageOnlyVideoWithAccess('range-suffix.mp4');
        $_SERVER['HTTP_RANGE'] = 'bytes=-400';

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(206);
        $response->assertHeader('Content-Range', 'bytes 600-999/1000');
        $response->assertHeader('Content-Length', '400');
    }

    public function test_stream_mid_range_returns_206_for_entitled_user(): void
    {
        [$user, $video] = $this->createPackageOnlyVideoWithAccess('range-mid.mp4');
        $_SERVER['HTTP_RANGE'] = 'bytes=200-399';

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(206);
        $response->assertHeader('Content-Range', 'bytes 200-399/1000');
        $response->assertHeader('Content-Length', '200');
    }

    public function test_stream_multiple_ranges_falls_back_to_full_200(): void
    {
        [$user, $video] = $this->createPackageOnlyVideoWithAccess('range-multi.mp4');
        $_SERVER['HTTP_RANGE'] = 'bytes=0-100,1000-2000';

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(200);
        $response->assertHeader('Content-Length', '1000');
    }

    public function test_stream_out_of_bounds_range_returns_416(): void
    {
        [$user, $video] = $this->createPackageOnlyVideoWithAccess('range-oob.mp4');
        $_SERVER['HTTP_RANGE'] = 'bytes=5000-6000';

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(416);
        $response->assertHeader('Content-Range', 'bytes */1000');
    }

    public function test_media_stream_rejects_unsigned_url(): void
    {
        $fullPath = public_path('uploads/videos/unsigned.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, str_repeat('A', 1000));

        $video = Video::create([
            'title' => 'Unsigned URL',
            'slug' => 'unsigned-url',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/unsigned.mp4',
        ]);

        $response = $this->get(route('media.stream', $video));

        $response->assertStatus(403);
    }

    public function test_media_stream_rejects_expired_signature(): void
    {
        $fullPath = public_path('uploads/videos/expired-sig.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, str_repeat('A', 1000));

        $video = Video::create([
            'title' => 'Expired Signature',
            'slug' => 'expired-signature',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/expired-sig.mp4',
        ]);

        $response = $this->get($this->expiredStreamUrl($video));

        $response->assertStatus(403);
    }

    public function test_blocked_user_with_active_subscription_cannot_stream_paid_video(): void
    {
        [$user, $video] = $this->createPackageOnlyVideoWithAccess('blocked-user.mp4');
        $user->update(['status' => 'blocked']);

        $response = $this->actingAs($user->fresh())->get($this->streamUrl($video));

        $response->assertStatus(403);
    }

    public function test_stream_serves_video_stored_on_private_media_disk(): void
    {
        Storage::disk('media')->put('videos/private-media.mp4', str_repeat('B', 1000));

        $video = Video::create([
            'title' => 'Private Media Disk',
            'slug' => 'private-media-disk',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/private-media.mp4',
        ]);

        $response = $this->get($this->streamUrl($video));

        $response->assertStatus(200);
        $this->assertFileDoesNotExist(public_path('uploads/videos/private-media.mp4'));

        Storage::disk('media')->delete('videos/private-media.mp4');
    }
}
