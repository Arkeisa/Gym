<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use App\Models\WatchHistory;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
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

        $response = $this->get(route('media.stream', $video));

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

        $response->assertOk();

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);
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

        $response = $this->actingAs($user)->get(route('media.stream', $video));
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

        $response = $this->get(route('media.stream', $video));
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
            'source_video_path' => 'videos/checkout-package.mp4',
        ]);

        $package = Package::create(['name' => 'Test Package', 'slug' => 'test-package', 'price' => 500000, 'duration_days' => 30]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->post(route('member.checkout.video.process', $video->slug));

        $response->assertRedirect();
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

        $response = $this->actingAs($user)->get(route('media.stream', $video));
        $response->assertStatus(403);
    }
}
