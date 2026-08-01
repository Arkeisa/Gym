<?php

namespace Tests\Feature\Media;

use App\Models\ManualAccessGrant;
use App\Models\User;
use App\Models\Video;
use App\Services\MediaStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\InteractsWithMediaStreams;
use Tests\TestCase;

class MigratePrivateMediaTest extends TestCase
{
    use RefreshDatabase, InteractsWithMediaStreams;

    protected array $createdPublicFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
        Storage::fake('media');
    }

    protected function tearDown(): void
    {
        foreach ($this->createdPublicFiles as $file) {
            @unlink(public_path('uploads/videos/' . $file));
        }
        unset($_SERVER['HTTP_RANGE']);
        parent::tearDown();
    }

    private function createLegacyFixture(string $file, string $contents = 'legacy-video-bytes'): void
    {
        $fullPath = public_path('uploads/videos/' . $file);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($fullPath, $contents);
        $this->createdPublicFiles[] = $file;
    }

    private function createVideoWithPublicMedia(string $file): Video
    {
        $this->createLegacyFixture($file, str_repeat('A', 1000));

        return Video::create([
            'title' => 'Legacy ' . $file,
            'slug' => 'legacy-' . $file,
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/' . $file,
        ]);
    }

    private function migrateVideo(int $videoId): \Illuminate\Testing\PendingCommand
    {
        return $this->artisan('media:migrate-private', ['--video' => $videoId]);
    }

    public function test_migrates_legacy_public_file_to_private_disk(): void
    {
        $video = $this->createVideoWithPublicMedia('migrate-me.mp4');

        $this->migrateVideo($video->id)->assertExitCode(0);

        $this->assertTrue(Storage::disk('media')->exists('videos/migrate-me.mp4'));
        $this->assertFileDoesNotExist(public_path('uploads/videos/migrate-me.mp4'));

        $video->refresh();
        $this->assertSame('videos/migrate-me.mp4', $video->source_video_path);

        $resolved = app(MediaStorageService::class)->resolvePath($video->source_video_path);
        $this->assertNotNull($resolved);
        $this->assertTrue(app(MediaStorageService::class)->isInsideMediaDisk($resolved));
    }

    public function test_command_is_idempotent(): void
    {
        $video = $this->createVideoWithPublicMedia('idempotent.mp4');

        $this->migrateVideo($video->id)->assertExitCode(0);
        $this->assertTrue(Storage::disk('media')->exists('videos/idempotent.mp4'));
        $privateBytes = Storage::disk('media')->get('videos/idempotent.mp4');

        $this->migrateVideo($video->id)->assertExitCode(0);

        $this->assertTrue(Storage::disk('media')->exists('videos/idempotent.mp4'));
        $this->assertSame($privateBytes, Storage::disk('media')->get('videos/idempotent.mp4'));
        $this->assertFileDoesNotExist(public_path('uploads/videos/idempotent.mp4'));
        $this->assertSame('videos/idempotent.mp4', $video->fresh()->source_video_path);
    }

    public function test_conflict_when_destination_has_different_size(): void
    {
        $video = $this->createVideoWithPublicMedia('conflict.mp4');
        Storage::disk('media')->put('videos/conflict.mp4', str_repeat('B', 2500));

        $this->migrateVideo($video->id)->assertExitCode(0);

        $this->assertTrue(Storage::disk('media')->exists('videos/conflict.mp4'));
        $this->assertSame(str_repeat('B', 2500), Storage::disk('media')->get('videos/conflict.mp4'));
        $this->assertFileExists(public_path('uploads/videos/conflict.mp4'));
        $this->assertSame('videos/conflict.mp4', $video->fresh()->source_video_path);
    }

    public function test_same_size_destination_finalizes_without_overwrite(): void
    {
        $contents = str_repeat('A', 1000);
        $video = $this->createVideoWithPublicMedia('same-size.mp4', $contents);
        Storage::disk('media')->put('videos/same-size.mp4', $contents);

        $this->migrateVideo($video->id)->assertExitCode(0);

        $this->assertSame($contents, Storage::disk('media')->get('videos/same-size.mp4'));
        $this->assertFileDoesNotExist(public_path('uploads/videos/same-size.mp4'));
        $this->assertSame('videos/same-size.mp4', $video->fresh()->source_video_path);
    }

    public function test_missing_source_is_reported_and_record_untouched(): void
    {
        $video = Video::create([
            'title' => 'Missing Source',
            'slug' => 'missing-source',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
            'is_free' => true,
            'source_video_path' => 'videos/never-existed.mp4',
        ]);

        $this->migrateVideo($video->id)->assertExitCode(0);

        $this->assertFalse(Storage::disk('media')->exists('videos/never-existed.mp4'));
        $this->assertFileDoesNotExist(public_path('uploads/videos/never-existed.mp4'));
        $this->assertSame('videos/never-existed.mp4', $video->fresh()->source_video_path);
    }

    public function test_video_without_source_path_is_skipped(): void
    {
        Video::create([
            'title' => 'No Media',
            'slug' => 'no-media',
            'publication_status' => 'published',
            'processing_status' => 'pending',
        ]);

        $this->artisan('media:migrate-private')->assertExitCode(0);
    }

    public function test_dry_run_moves_nothing(): void
    {
        $video = $this->createVideoWithPublicMedia('dry-run.mp4');

        $this->artisan('media:migrate-private', ['--video' => $video->id, '--dry-run' => true])->assertExitCode(0);

        $this->assertFalse(Storage::disk('media')->exists('videos/dry-run.mp4'));
        $this->assertFileExists(public_path('uploads/videos/dry-run.mp4'));
        $this->assertSame('videos/dry-run.mp4', $video->fresh()->source_video_path);
    }

    public function test_old_public_url_returns_no_bytes_after_migration(): void
    {
        $contents = str_repeat('A', 1000);
        $video = $this->createVideoWithPublicMedia('old-url.mp4', $contents);
        $this->migrateVideo($video->id)->assertExitCode(0);

        $this->assertFileDoesNotExist(public_path('uploads/videos/old-url.mp4'));

        $response = $this->get('/uploads/videos/old-url.mp4');

        $response->assertStatus(404);
        $this->assertStringNotContainsString($contents, $response->getContent());
    }

    public function test_migrated_free_video_still_streams_from_private_disk(): void
    {
        $video = $this->createVideoWithPublicMedia('private-stream.mp4', str_repeat('A', 1000));
        $this->migrateVideo($video->id)->assertExitCode(0);

        $response = $this->get($this->streamUrl($video));

        $response->assertStatus(200);
        $this->assertFileDoesNotExist(public_path('uploads/videos/private-stream.mp4'));
    }

    public function test_migrated_standalone_video_streams_with_manual_video_grant(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('member');

        $video = $this->createVideoWithPublicMedia('manual-grant.mp4', str_repeat('A', 1000));
        $video->update([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100000,
        ]);

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'granted_by' => $user->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        $this->migrateVideo($video->id)->assertExitCode(0);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(200);
    }

    public function test_migrated_standalone_video_streams_with_manual_package_grant(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('member');

        $package = \App\Models\Package::create([
            'name' => 'Grant Package',
            'slug' => 'grant-package',
            'price' => 500000,
            'duration_days' => 30,
        ]);

        $video = $this->createVideoWithPublicMedia('manual-package-grant.mp4', str_repeat('A', 1000));
        $video->update([
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        $this->migrateVideo($video->id)->assertExitCode(0);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(200);
    }

    public function test_migrated_video_range_and_seek_still_work(): void
    {
        $video = $this->createVideoWithPublicMedia('private-range.mp4', str_repeat('A', 1000));
        $this->migrateVideo($video->id)->assertExitCode(0);
        $_SERVER['HTTP_RANGE'] = 'bytes=200-599';

        $response = $this->get($this->streamUrl($video));

        $response->assertStatus(206);
        $response->assertHeader('Content-Range', 'bytes 200-599/1000');
        $response->assertHeader('Content-Length', '400');
    }

    public function test_unauthorized_user_remains_denied_after_migration(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('member');

        $video = $this->createVideoWithPublicMedia('still-locked.mp4', str_repeat('A', 1000));
        $video->update(['is_free' => false, 'price' => 100000]);
        $this->migrateVideo($video->id)->assertExitCode(0);

        $response = $this->actingAs($user)->get($this->streamUrl($video));
        $response->assertStatus(403);
    }

    public function test_suspended_user_remains_denied_after_migration(): void
    {
        $user = User::factory()->create(['status' => 'blocked']);
        $user->assignRole('member');

        $video = $this->createVideoWithPublicMedia('suspended.mp4', str_repeat('A', 1000));
        $video->update(['is_free' => false, 'price' => 100000]);
        $this->migrateVideo($video->id)->assertExitCode(0);

        $response = $this->actingAs($user->fresh())->get($this->streamUrl($video));
        $response->assertStatus(403);
    }
}
