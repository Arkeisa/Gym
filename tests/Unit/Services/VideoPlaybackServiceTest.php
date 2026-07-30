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
}
