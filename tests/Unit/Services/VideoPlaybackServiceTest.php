<?php

namespace Tests\Unit\Services;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use App\Services\VideoPlaybackService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoPlaybackServiceTest extends TestCase
{
    use RefreshDatabase;

    private VideoPlaybackService $service;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
        $this->service = app(VideoPlaybackService::class);
    }

    private function createSourceFile(string $relativePath): void
    {
        $fullPath = public_path('uploads/' . $relativePath);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, 'dummy');
    }

    public function test_entitled_user_gets_full_mode(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 10, 'duration_days' => 30]);
        $video = Video::create([
            'title' => 'Test', 'slug' => 'test',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/test.mp4', 'duration_seconds' => 300,
        ]);
        $video->packages()->attach($package);
        $this->createSourceFile('videos/test.mp4');

        $user->manualGrants()->create([
            'package_id' => $package->id,
            'granted_by' => User::factory()->create()->id,
            'starts_at' => now(), 'granted_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('full_progressive', $result['mode']);
    }

    public function test_free_video_is_playable_for_everyone(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Free Vid', 'slug' => 'free-vid',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/free.mp4', 'duration_seconds' => 300,
            'is_free' => true,
        ]);
        $this->createSourceFile('videos/free.mp4');

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('full_progressive', $result['mode']);
    }

    public function test_free_video_is_playable_for_guest(): void
    {
        $guest = User::factory()->create();
        $guest->assignRole('member');
        $guest->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Free Guest', 'slug' => 'free-guest',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/free_guest.mp4', 'duration_seconds' => 300,
            'is_free' => true,
        ]);
        $this->createSourceFile('videos/free_guest.mp4');

        $result = $this->service->resolve($video, null);
        $this->assertEquals('full_progressive', $result['mode']);
    }

    public function test_free_video_without_source_returns_unavailable(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Free No Source', 'slug' => 'free-no-source',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'is_free' => true, 'duration_seconds' => 300,
        ]);

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('unavailable', $result['mode']);
    }

    public function test_non_entitled_user_gets_locked(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 10, 'duration_days' => 30]);
        $video = Video::create([
            'title' => 'Test', 'slug' => 'test',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/test.mp4', 'duration_seconds' => 300,
        ]);
        $video->packages()->attach($package);

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('locked', $result['mode']);
    }

    public function test_admin_gets_full_mode_even_without_package_access(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $admin->profile()->create(['profile_completed_at' => now()]);

        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 10, 'duration_days' => 30]);
        $video = Video::create([
            'title' => 'Test', 'slug' => 'test',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/test.mp4', 'duration_seconds' => 300,
        ]);
        $video->packages()->attach($package);
        $this->createSourceFile('videos/test.mp4');

        $result = $this->service->resolve($video, $admin);
        $this->assertEquals('full_progressive', $result['mode']);
    }

    public function test_standalone_paid_video_locked_for_normal_user(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Standalone Paid', 'slug' => 'standalone-paid',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/standalone.mp4', 'duration_seconds' => 300,
            'price' => 500000, 'is_free' => false,
        ]);
        $this->createSourceFile('videos/standalone.mp4');

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('locked', $result['mode']);
    }

    public function test_standalone_paid_video_accessible_by_admin(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $admin->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Standalone Admin', 'slug' => 'standalone-admin',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/standalone-admin.mp4', 'duration_seconds' => 300,
            'price' => 500000, 'is_free' => false,
        ]);
        $this->createSourceFile('videos/standalone-admin.mp4');

        $result = $this->service->resolve($video, $admin);
        $this->assertEquals('full_progressive', $result['mode']);
    }

    public function test_standalone_paid_video_locked_for_guest(): void
    {
        $video = Video::create([
            'title' => 'Standalone Guest', 'slug' => 'standalone-guest',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/standalone-guest.mp4', 'duration_seconds' => 300,
            'price' => 500000,
        ]);
        $this->createSourceFile('videos/standalone-guest.mp4');

        $result = $this->service->resolve($video, null);
        $this->assertEquals('locked', $result['mode']);
    }

    public function test_it_grants_access_to_standalone_purchased_video(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Purchased Standalone', 'slug' => 'purchased-standalone',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/purchased-standalone.mp4', 'duration_seconds' => 300,
            'price' => 100000, 'is_free' => false,
        ]);
        $this->createSourceFile('videos/purchased-standalone.mp4');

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

        $result = $this->service->resolve($video, $user);
        $this->assertTrue($this->service->isPlayable($result));
    }

    public function test_it_does_not_grant_access_to_unpurchased_standalone_video(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Unpurchased Standalone', 'slug' => 'unpurchased-standalone',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/unpurchased-standalone.mp4', 'duration_seconds' => 300,
            'price' => 100000, 'is_free' => false,
        ]);
        $this->createSourceFile('videos/unpurchased-standalone.mp4');

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('locked', $result['mode']);
    }

    public function test_it_does_not_grant_access_with_pending_payment(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Pending Payment', 'slug' => 'pending-payment',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/pending-payment.mp4', 'duration_seconds' => 300,
            'price' => 100000, 'is_free' => false,
        ]);
        $this->createSourceFile('videos/pending-payment.mp4');

        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => 'pending',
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
            'status' => 'pending',
        ]);

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('locked', $result['mode']);
    }

    public function test_it_does_not_grant_access_with_refunded_payment(): void
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        $video = Video::create([
            'title' => 'Refunded Payment', 'slug' => 'refunded-payment',
            'publication_status' => 'published', 'processing_status' => 'completed',
            'source_video_path' => 'videos/refunded-payment.mp4', 'duration_seconds' => 300,
            'price' => 100000, 'is_free' => false,
        ]);
        $this->createSourceFile('videos/refunded-payment.mp4');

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
            'status' => 'refunded',
        ]);

        $result = $this->service->resolve($video, $user);
        $this->assertEquals('locked', $result['mode']);
    }
}
