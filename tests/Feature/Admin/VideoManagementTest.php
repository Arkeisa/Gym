<?php

namespace Tests\Feature\Admin;

use App\Jobs\ProcessVideo;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
        ]);
        $user->assignRole('super-admin');
        return $user;
    }

    private function createUser(): User
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
        ]);
        $user->assignRole('member');
        return $user;
    }

    public function test_admin_can_create_video(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'New Workout',
                'slug' => 'new-workout',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'title' => 'New Workout',
            'slug' => 'new-workout',
        ]);
    }

    public function test_admin_can_update_video(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Old Title',
            'slug' => 'old-title',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Updated Title',
                'slug' => 'old-title',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'id' => $video->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_admin_can_delete_video(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Delete Me',
            'slug' => 'delete-me-video',
            'duration_seconds' => 120,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->deleteJson(route('admin.videos.destroy', $video));

        $response->assertRedirect();

        $this->assertDatabaseMissing('videos', ['id' => $video->id]);
    }

    public function test_admin_can_toggle_published(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Toggle Video',
            'slug' => 'toggle-video',
            'duration_seconds' => 200,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->patchJson(route('admin.videos.togglePublished', $video));

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_published);
    }

    public function test_store_dispatches_process_video_with_scalar_id(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Queue Test',
                'slug' => 'queue-test',
                'duration_seconds' => 100,
                'publication_status' => 'draft',
            ]);

        Queue::assertPushed(ProcessVideo::class, function ($job) {
            return is_int($job->videoId) && $job->videoId > 0;
        });
    }

    public function test_video_starts_as_pending_when_no_file_uploaded(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.videos.store'), [
                'title' => 'Pending Video',
                'publication_status' => 'draft',
            ]);

        $this->assertDatabaseHas('videos', [
            'title' => 'Pending Video',
            'processing_status' => Video::PROCESSING_PENDING,
        ]);
    }

    public function test_video_without_source_path_stays_pending(): void
    {
        $video = Video::create([
            'title' => 'No Source',
            'slug' => 'no-source',
            'duration_seconds' => 0,
            'processing_status' => Video::PROCESSING_PENDING,
            'publication_status' => 'draft',
        ]);

        $job = new ProcessVideo($video->id);
        $job->handle(app(\App\Services\VideoMetadataService::class));

        $video->refresh();
        $this->assertEquals(Video::PROCESSING_PENDING, $video->processing_status);
    }

    public function test_retry_processing_only_works_for_failed_videos(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Retry Test',
            'slug' => 'retry-test',
            'duration_seconds' => 100,
            'processing_status' => Video::PROCESSING_COMPLETED,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.videos.retryProcessing', $video));

        $response->assertSessionHas('error');
        $video->refresh();
        $this->assertEquals(Video::PROCESSING_COMPLETED, $video->processing_status);
    }

    public function test_retry_processing_resets_failed_video_to_pending(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Retry Failed',
            'slug' => 'retry-failed',
            'duration_seconds' => 0,
            'processing_status' => Video::PROCESSING_FAILED,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.videos.retryProcessing', $video));

        $response->assertSessionHas('success');
        $video->refresh();
        $this->assertEquals(Video::PROCESSING_PENDING, $video->processing_status);
    }

    public function test_process_video_job_has_correct_timeout_and_tries(): void
    {
        $job = new ProcessVideo(1);

        $this->assertEquals(3, $job->tries);
        $this->assertEquals(3600, $job->timeout);
        $this->assertTrue($job->failOnTimeout);
    }

    public function test_process_video_job_sets_correct_queue(): void
    {
        $job = new ProcessVideo(1);

        $this->assertEquals(config('media.processing_queue', 'videos'), $job->queue);
    }

    public function test_chunked_upload_start_session_validates_file_size(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.start'), [
                'filename' => 'test.mp4',
                'file_size' => 999999999999,
                'total_chunks' => 10,
            ]);

        $response->assertStatus(422);
    }

    public function test_chunked_upload_start_creates_session(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.start'), [
                'filename' => 'test.mp4',
                'file_size' => 1000000,
                'mime_type' => 'video/mp4',
                'total_chunks' => 5,
            ]);

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['session_id', 'total_chunks']);
    }

    public function test_chunked_upload_cancel_cleans_up(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.start'), [
                'filename' => 'cancel.mp4',
                'file_size' => 500000,
                'total_chunks' => 3,
            ]);

        $sessionId = $response->json('session_id');

        $cancelResponse = $this->actingAs($admin)
            ->deleteJson(route('admin.videos.upload.cancel', $sessionId));

        $cancelResponse->assertOk();
    }

    public function test_trigger_processing_dispatches_job(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Trigger Process',
            'slug' => 'trigger-process',
            'duration_seconds' => 0,
            'processing_status' => Video::PROCESSING_FAILED,
            'publication_status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.videos.process', $video));

        Queue::assertPushed(ProcessVideo::class, function ($job) use ($video) {
            return $job->videoId === $video->id;
        });
    }

    public function test_upload_limits_read_from_config(): void
    {
        $maxBytes = config('media.upload_max_bytes');
        $chunkBytes = config('media.chunk_bytes');

        $this->assertIsInt($maxBytes);
        $this->assertIsInt($chunkBytes);
        $this->assertGreaterThan(0, $maxBytes);
        $this->assertGreaterThan(0, $chunkBytes);
    }

    public function test_store_request_max_size_uses_config(): void
    {
        $request = new \App\Http\Requests\Admin\StoreVideoRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('video_file', $rules);
        $videoRule = $rules['video_file'];
        $this->assertStringContainsString('max:' . (config('media.upload_max_bytes') / 1024), $videoRule);
    }

    public function test_store_saves_thumbnail_path(): void
    {
        $admin = $this->createAdmin();
        Storage::fake('public');

        $thumbnail = UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($admin)
            ->post(route('admin.videos.store'), [
                'title' => 'Cover Test',
                'slug' => 'cover-test',
                'thumbnail' => $thumbnail,
                'publication_status' => 'draft',
            ]);

        $response->assertRedirect();

        $video = Video::where('slug', 'cover-test')->first();
        $this->assertNotNull($video);
        $this->assertNotNull($video->thumbnail_path);
        $this->assertStringContainsString('thumbnails/', $video->thumbnail_path);
        Storage::disk('public')->assertExists($video->thumbnail_path);
    }

    public function test_update_without_new_thumbnail_preserves_existing(): void
    {
        $admin = $this->createAdmin();
        Storage::fake('public');

        $video = Video::create([
            'title' => 'Original',
            'slug' => 'original',
            'thumbnail_path' => 'thumbnails/existing.jpg',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.videos.update', $video), [
                'title' => 'Updated Title',
                'slug' => 'original',
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertEquals('thumbnails/existing.jpg', $video->thumbnail_path);
        $this->assertEquals('Updated Title', $video->title);
    }

    public function test_process_video_job_does_not_clear_thumbnail(): void
    {
        $video = Video::create([
            'title' => 'Thumbnail Preserved',
            'slug' => 'thumbnail-preserved',
            'duration_seconds' => 0,
            'thumbnail_path' => 'thumbnails/manual-cover.jpg',
            'processing_status' => Video::PROCESSING_PENDING,
            'publication_status' => 'draft',
        ]);

        $thumbnailBefore = $video->thumbnail_path;

        $job = new ProcessVideo($video->id);
        $job->handle(app(\App\Services\VideoMetadataService::class));

        $video->refresh();
        $this->assertEquals($thumbnailBefore, $video->thumbnail_path);
    }

    public function test_processing_status_endpoint_returns_current_state(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Status Test',
            'slug' => 'status-test',
            'duration_seconds' => 0,
            'processing_status' => Video::PROCESSING_PROCESSING,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.videos.processingStatus', ['video_ids' => [$video->id]]));

        $response->assertOk()
            ->assertJsonStructure([
                'videos' => [
                    '*' => ['id', 'processing_status', 'cover_url', 'updated_at'],
                ],
            ]);

        $this->assertEquals($video->id, $response->json('videos.0.id'));
        $this->assertEquals(Video::PROCESSING_PROCESSING, $response->json('videos.0.processing_status'));
    }

    public function test_unauthorized_user_cannot_access_processing_status(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->getJson(route('admin.videos.processingStatus'));

        $response->assertStatus(403);
    }

    public function test_trigger_processing_does_not_dispatch_for_processing_video(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Already Processing',
            'slug' => 'already-processing',
            'duration_seconds' => 0,
            'processing_status' => Video::PROCESSING_PROCESSING,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.videos.process', $video));

        $response->assertSessionHas('error');
        $video->refresh();
        $this->assertEquals(Video::PROCESSING_PROCESSING, $video->processing_status);

        Queue::assertNotPushed(ProcessVideo::class);
    }

    public function test_trigger_processing_does_not_dispatch_for_completed_video(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Already Completed',
            'slug' => 'already-completed',
            'duration_seconds' => 100,
            'processing_status' => Video::PROCESSING_COMPLETED,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.videos.process', $video));

        $response->assertSessionHas('error');
        Queue::assertNotPushed(ProcessVideo::class);
    }

    public function test_complete_session_accepts_thumbnail_path(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();
        Storage::fake('public');

        $sessionResponse = $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.start'), [
                'filename' => 'test.mp4',
                'file_size' => 100,
                'mime_type' => 'video/mp4',
                'total_chunks' => 1,
            ]);

        $sessionId = $sessionResponse->json('session_id');

        $chunkResponse = $this->actingAs($admin)
            ->post(route('admin.videos.upload.chunk', $sessionId), [
                'chunk_index' => 0,
                'chunk' => UploadedFile::fake()->create('chunk_000000', 50),
            ]);

        $chunkResponse->assertOk();

        $completeResponse = $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.complete', $sessionId), [
                'title' => 'Chunked Cover',
                'slug' => 'chunked-cover',
                'thumbnail_path' => 'thumbnails/uploaded-cover.jpg',
            ]);

        $completeResponse->assertOk();

        $this->assertDatabaseHas('videos', [
            'slug' => 'chunked-cover',
            'thumbnail_path' => 'thumbnails/uploaded-cover.jpg',
        ]);
    }

    public function test_cover_upload_endpoint_stores_file(): void
    {
        $admin = $this->createAdmin();
        Storage::fake('public');

        $thumbnail = UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($admin)
            ->post(route('admin.videos.upload.cover'), [
                'thumbnail' => $thumbnail,
            ]);

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['path']);

        $path = $response->json('path');
        $this->assertStringContainsString('thumbnails/', $path);
        Storage::disk('public')->assertExists($path);
    }
}
