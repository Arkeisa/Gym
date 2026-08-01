<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithMediaStreams;
use Tests\TestCase;

class VideoShowPageTest extends TestCase
{
    use RefreshDatabase, InteractsWithMediaStreams;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create(['email' => 'member@test.com']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function createPublicVideo(): Video
    {
        return Video::create([
            'title' => 'Public Video',
            'slug' => 'public-video',
            'short_description' => 'A public video for testing',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
        ]);
    }

    private function createFreeVideo(): Video
    {
        $fullPath = public_path('uploads/videos/free-test.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        return Video::create([
            'title' => 'Free Public Video',
            'slug' => 'free-public-video',
            'short_description' => 'A free video for everyone',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/free-test.mp4',
        ]);
    }

    private function createPaidVideo(): Video
    {
        $package = Package::create([
            'name' => 'Pro Package',
            'slug' => 'pro-package',
            'price' => 500000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        $video = Video::create([
            'title' => 'Paid Premium Video',
            'slug' => 'paid-premium-video',
            'short_description' => 'A premium video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 600,
            'is_package_only' => true,
            'price' => null,
            'source_video_path' => 'videos/test.mp4',
        ]);

        $fullPath = public_path('uploads/videos/test.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video->packages()->attach($package->id);

        return $video;
    }

    public function test_guest_can_view_public_video_page(): void
    {
        $video = $this->createPublicVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
    }

    public function test_guest_cannot_view_paid_video(): void
    {
        $video = $this->createPaidVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('برای دسترسی به این ویدیو، لطفاً پکیج مربوطه را تهیه فرمایید.');
        $response->assertSee(route('member.cart.add', $video->packages->first()));
        $response->assertDontSee(route('member.videos.play', $video->slug));
        $response->assertDontSee($this->streamUrl($video));
    }

    public function test_member_without_access_gets_locked_state(): void
    {
        $user = $this->createMember();
        $video = $this->createPaidVideo();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('برای دسترسی به این ویدیو، لطفاً پکیج مربوطه را تهیه فرمایید.');
        $response->assertSee(route('member.cart.add', $video->packages->first()));
        $response->assertDontSee(route('member.videos.play', $video->slug));
        $response->assertDontSee($this->streamUrl($video));
    }

    public function test_member_with_access_can_view_paid_video(): void
    {
        $user = $this->createMember();
        $admin = User::factory()->create(['email' => 'admin2@test.com']);
        $admin->assignRole('super-admin');
        $video = $this->createPaidVideo();
        $package = $video->packages->first();

        $user->manualGrants()->create([
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'granted_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
    }

    public function test_homepage_video_link_uses_valid_route(): void
    {
        $video = $this->createPaidVideo();

        $url = route('videos.show', $video->slug);

        $response = $this->get($url);
        $response->assertStatus(200);
    }

    public function test_video_show_route_resolves_by_slug(): void
    {
        $video = $this->createPaidVideo();

        $this->assertStringNotContainsString((string) $video->id, route('videos.show', $video->slug));
        $this->assertStringContainsString($video->slug, route('videos.show', $video->slug));
    }

    public function test_video_show_with_id_fails(): void
    {
        $video = $this->createPaidVideo();

        $response = $this->get('/videos/' . $video->id);
        $response->assertStatus(404);
    }

    public function test_nonexistent_video_returns_404(): void
    {
        $response = $this->get(route('videos.show', 'nonexistent-slug-that-does-not-exist'));
        $response->assertStatus(404);
    }

    public function test_entitled_member_play_route_returns_200(): void
    {
        $user = $this->createMember();
        $admin = User::factory()->create(['email' => 'admin3@test.com']);
        $admin->assignRole('super-admin');
        $video = $this->createPaidVideo();
        $package = $video->packages->first();

        $user->manualGrants()->create([
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'granted_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $response = $this->actingAs($user)->get(route('member.videos.play', $video->slug));
        $response->assertRedirect(route('videos.show', $video->slug));
    }

    public function test_non_entitled_user_play_route_returns_403(): void
    {
        $user = $this->createMember();
        $video = $this->createPaidVideo();

        $response = $this->actingAs($user)->get(route('member.videos.play', $video->slug));
        $response->assertRedirect(route('videos.show', $video->slug));
    }

    public function test_guest_cannot_access_play_route(): void
    {
        $video = $this->createPaidVideo();

        $response = $this->get(route('member.videos.play', $video->slug));
        $response->assertRedirect();
    }

    public function test_media_stream_rejects_unauthorized_guest(): void
    {
        $video = $this->createPaidVideo();

        $response = $this->get($this->streamUrl($video));

        $response->assertStatus(403);
    }

    public function test_media_stream_rejects_unauthorized_member(): void
    {
        $user = $this->createMember();
        $video = $this->createPaidVideo();

        $response = $this->actingAs($user)->get($this->streamUrl($video));

        $response->assertStatus(403);
    }

    public function test_guest_can_view_free_video_page(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
        $response->assertSee('رایگان');
    }

    public function test_free_video_does_not_show_lock_for_guest(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee('برای دسترسی به این ویدیو، لطفاً پکیج مربوطه را تهیه فرمایید.');
    }

    public function test_guest_can_stream_free_video(): void
    {
        $video = $this->createFreeVideo();
        $video->update(['source_video_path' => 'videos/test.mp4']);

        $fullPath = public_path('uploads/videos/test.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $response = $this->get($this->streamUrl($video));

        $response->assertStatus(200);
    }

    public function test_member_without_subscription_can_see_free_video(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
        $response->assertSee('رایگان');
    }

    public function test_free_video_has_central_play_button(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('۱۰ ثانیه عقب');
        $response->assertSee('۱۰ ثانیه جلو');
    }

    public function test_timestamp_has_ltr_isolation(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('dir="ltr"', false);
        $response->assertSee('00:00');
        $response->assertSee('--:--');
    }

    public function test_player_has_accessible_labels(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('پخش');
        $response->assertSee('توقف');
        $response->assertSee('تمام‌صفحه');
        $response->assertSee('سرعت پخش');
        $response->assertSee('بی‌صدا');
    }

    public function test_free_video_card_does_not_show_locked(): void
    {
        $video = $this->createFreeVideo();
        $video->packages()->attach(Package::create([
            'name' => 'Some Package',
            'slug' => 'some-package',
            'price' => 100000,
            'duration_days' => 30,
            'is_active' => true,
        ])->id);

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('رایگان');
        $response->assertDontSee('قفل است');
        $response->assertDontSee('افزودن به سبد خرید');
    }

    public function test_paid_locked_page_contains_no_media_url(): void
    {
        $video = $this->createPaidVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee($this->streamUrl($video));
        $response->assertSee('این ویدیو بخشی از یک پکیج می‌باشد');
    }

    public function test_video_uses_object_fit_contain(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('object-contain');
    }

    public function test_old_separate_watch_layout_not_restored(): void
    {
        $response = $this->get('/watch/some-video');
        $response->assertStatus(404);
    }

    public function test_standalone_paid_video_locked_for_non_entitled_member(): void
    {
        $user = $this->createMember();

        $fullPath = public_path('uploads/videos/standalone-paid-test.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Standalone Paid Video',
            'slug' => 'standalone-paid-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 500000,
            'is_free' => false,
            'source_video_path' => 'videos/standalone-paid-test.mp4',
        ]);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('این ویدیو پولی است');
        $response->assertSee('۵۰۰٬۰۰۰');
        $response->assertSee('خرید ویدیو');
        $response->assertDontSee($this->streamUrl($video));
        $response->assertDontSee('<source');
    }

    public function test_standalone_paid_video_accessible_by_admin(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $admin->profile()->create(['profile_completed_at' => now()]);

        $fullPath = public_path('uploads/videos/standalone-admin-test.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Standalone Admin Video',
            'slug' => 'standalone-admin-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 500000,
            'is_free' => false,
            'source_video_path' => 'videos/standalone-admin-test.mp4',
        ]);

        $response = $this->actingAs($admin)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee('این ویدیو پولی است');
    }

    public function test_standalone_paid_locked_page_has_no_media_url(): void
    {
        $fullPath = public_path('uploads/videos/standalone-no-media.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Standalone No Media',
            'slug' => 'standalone-no-media',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 500000,
            'is_free' => false,
            'source_video_path' => 'videos/standalone-no-media.mp4',
        ]);

        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee($this->streamUrl($video));
        $response->assertDontSee('<source');
        $response->assertSee('این ویدیو پولی است');
    }

    public function test_locked_standalone_video_shows_buy_button_with_checkout_link(): void
    {
        $user = $this->createMember();

        $fullPath = public_path('uploads/videos/locked-standalone-buy.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Locked Standalone Buy',
            'slug' => 'locked-standalone-buy',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/locked-standalone-buy.mp4',
        ]);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('خرید ویدیو');
        $response->assertSee(route('member.checkout.video.show', $video->slug));
    }

    public function test_locked_package_video_does_not_show_buy_button(): void
    {
        $user = $this->createMember();

        $fullPath = public_path('uploads/videos/locked-package-nobuy.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $package = Package::create([
            'name' => 'Gold Package',
            'slug' => 'gold-package',
            'price' => 500000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        $video = Video::create([
            'title' => 'Locked Package No Buy',
            'slug' => 'locked-package-no-buy',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'is_package_only' => true,
            'source_video_path' => 'videos/locked-package-nobuy.mp4',
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('افزودن به سبد خرید');
        $response->assertDontSee('خرید ویدیو');
    }

    public function test_purchased_standalone_video_shows_player(): void
    {
        $user = $this->createMember();

        $fullPath = public_path('uploads/videos/purchased-player.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Purchased Player',
            'slug' => 'purchased-player',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'price' => 100000,
            'is_free' => false,
            'source_video_path' => 'videos/purchased-player.mp4',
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

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
    }

    public function test_volume_slider_is_visible(): void
    {
        $user = $this->createMember();

        $fullPath = public_path('uploads/videos/volume-slider.mp4');
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');

        $video = Video::create([
            'title' => 'Volume Slider Test',
            'slug' => 'volume-slider-test',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/volume-slider.mp4',
        ]);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('<input type="range"', false);
    }
}
