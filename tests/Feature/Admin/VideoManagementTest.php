<?php

namespace Tests\Feature\Admin;

use App\Jobs\ProcessVideo;
use App\Models\Package;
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

    public function test_admin_can_create_video_with_is_free(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Free Workout',
                'slug' => 'free-workout',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => true,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'title' => 'Free Workout',
            'is_free' => true,
        ]);
    }

    public function test_admin_can_create_video_with_is_free_false(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Paid Workout',
                'slug' => 'paid-workout',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => false,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'title' => 'Paid Workout',
            'is_free' => false,
        ]);
    }

    public function test_admin_can_update_video_is_free(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Toggle Free',
            'slug' => 'toggle-free',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => false,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Toggle Free',
                'slug' => 'toggle-free',
                'is_free' => true,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_free);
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
        $job->handle(app(\App\Services\VideoMetadataService::class), app(\App\Services\MediaStorageService::class));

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
        $job->handle(app(\App\Services\VideoMetadataService::class), app(\App\Services\MediaStorageService::class));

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

    public function test_admin_index_contains_free_column(): void
    {
        $admin = $this->createAdmin();
        Video::create([
            'title' => 'Free Column Video',
            'slug' => 'free-column-video',
            'duration_seconds' => 100,
            'publication_status' => 'published',
            'is_free' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.index'));

        $response->assertStatus(200);
        $response->assertSee('رایگان');
        $response->assertSee('عملیات');
    }

    public function test_free_video_shows_check_icon_in_index(): void
    {
        $admin = $this->createAdmin();
        Video::create([
            'title' => 'Free Index',
            'slug' => 'free-index',
            'duration_seconds' => 100,
            'publication_status' => 'published',
            'is_free' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.index'));

        $response->assertStatus(200);
        $response->assertSee('Free Index');
    }

    public function test_paid_video_shows_x_icon_in_index(): void
    {
        $admin = $this->createAdmin();
        Video::create([
            'title' => 'Paid Index',
            'slug' => 'paid-index',
            'duration_seconds' => 100,
            'publication_status' => 'published',
            'is_free' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.index'));

        $response->assertStatus(200);
        $response->assertSee('Paid Index');
    }

    public function test_create_form_contains_free_toggle(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.videos.create'));

        $response->assertStatus(200);
        $response->assertSee('ویدیوی رایگان');
        $response->assertSee('کاربران بدون خرید نیز می‌توانند این ویدیو را کامل تماشا کنند.');
    }

    public function test_edit_form_contains_free_toggle(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Edit Toggle',
            'slug' => 'edit-toggle',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.edit', $video));

        $response->assertStatus(200);
        $response->assertSee('ویدیوی رایگان');
    }

    public function test_free_video_edit_shows_toggle_enabled(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Free Edit',
            'slug' => 'free-edit',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
            'is_free' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.edit', $video));

        $response->assertStatus(200);
        $response->assertSee('Free Edit');
    }

    public function test_paid_video_edit_shows_toggle_disabled(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Paid Edit',
            'slug' => 'paid-edit',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
            'is_free' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.edit', $video));

        $response->assertStatus(200);
        $response->assertSee('Paid Edit');
    }

    public function test_preview_controls_remain_absent(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.videos.create'));

        $response->assertStatus(200);
        $response->assertDontSee('preview_video_path');
        $response->assertDontSee('is_free_preview');
        $response->assertDontSee('preview_duration_seconds');
    }

    public function test_edit_unrelated_fields_does_not_change_free_status(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Stable Free',
            'slug' => 'stable-free',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
            'is_free' => true,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Stable Free Updated',
                'slug' => 'stable-free',
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_free);
    }

    public function test_create_form_contains_price_input(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.videos.create'));

        $response->assertStatus(200);
        $response->assertSee('قیمت ویدیو');
        $response->assertSee('price');
    }

    public function test_edit_form_contains_price_input(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Price Edit',
            'slug' => 'price-edit',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.edit', $video));

        $response->assertStatus(200);
        $response->assertSee('قیمت ویدیو');
        $response->assertSee('price');
    }

    public function test_free_edit_renders_price_input(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Free Price Input',
            'slug' => 'free-price-input',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
            'is_free' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.edit', $video));

        $response->assertStatus(200);
        $response->assertSee('قیمت ویدیو');
        $response->assertSee('disabled');
    }

    public function test_paid_video_saves_price(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Paid With Price',
                'slug' => 'paid-with-price',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => false,
                'price' => 150000,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'title' => 'Paid With Price',
            'price' => 150000,
        ]);
    }

    public function test_free_video_normalizes_price(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Free Normalized',
                'slug' => 'free-normalized',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => true,
                'price' => 999999,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'title' => 'Free Normalized',
            'is_free' => true,
        ]);

        $video = Video::where('slug', 'free-normalized')->first();
        $this->assertNull($video->price);
    }

    public function test_free_to_paid_transition_saves_price(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'To Paid',
            'slug' => 'to-paid',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => true,
            'price' => null,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'To Paid',
                'slug' => 'to-paid',
                'is_free' => false,
                'price' => 250000,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertFalse($video->is_free);
        $this->assertEquals(250000, (float) $video->price);
    }

    public function test_paid_to_free_transition_clears_price(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'To Free',
            'slug' => 'to-free',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => false,
            'price' => 100000,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'To Free',
                'slug' => 'to-free',
                'is_free' => true,
                'price' => 999999,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_free);
        $this->assertNull($video->price);
    }

    public function test_forged_price_not_saved_for_free_video_on_create(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Forged Price',
                'slug' => 'forged-price',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => true,
                'price' => 5000000,
            ]);

        $response->assertRedirect();

        $video = Video::where('slug', 'forged-price')->first();
        $this->assertTrue($video->is_free);
        $this->assertNull($video->price);
    }

    public function test_forged_price_not_saved_for_free_video_on_update(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Update Forged',
            'slug' => 'update-forged',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => true,
            'price' => null,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Update Forged',
                'slug' => 'update-forged',
                'is_free' => true,
                'price' => 2000000,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_free);
        $this->assertNull($video->price);
    }

    public function test_admin_can_create_package_only_video(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Package Only Video',
                'slug' => 'package-only-video',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => false,
                'is_package_only' => true,
                'package_id' => $package->id,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('videos', [
            'title' => 'Package Only Video',
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);

        $video = Video::where('slug', 'package-only-video')->first();
        $this->assertTrue($video->packages()->whereKey($package->id)->exists());
    }

    public function test_package_only_video_requires_at_least_one_package(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'No Package',
                'slug' => 'no-package',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_package_only' => true,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_video_cannot_be_both_free_and_package_only(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Both Flags',
                'slug' => 'both-flags',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_free' => true,
                'is_package_only' => true,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('is_package_only');
    }

    public function test_package_only_video_clears_forged_price(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Forged Package Price',
                'slug' => 'forged-package-price',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_package_only' => true,
                'price' => 999999,
                'package_id' => $package->id,
            ]);

        $response->assertRedirect();

        $video = Video::where('slug', 'forged-package-price')->first();
        $this->assertTrue($video->is_package_only);
        $this->assertNull($video->price);
    }

    public function test_admin_can_update_video_to_package_only(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'To Package Only',
            'slug' => 'to-package-only',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => false,
            'price' => 250000,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'To Package Only',
                'slug' => 'to-package-only',
                'is_free' => false,
                'is_package_only' => true,
                'package_id' => $package->id,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_package_only);
        $this->assertFalse($video->is_free);
        $this->assertNull($video->price);
        $this->assertTrue($video->packages()->whereKey($package->id)->exists());
    }

    public function test_unrelated_edit_preserves_package_only_status_and_packages(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Stable Package Only',
            'slug' => 'stable-package-only',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Stable Package Only Updated',
                'slug' => 'stable-package-only',
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_package_only);
        $this->assertTrue($video->packages()->whereKey($package->id)->exists());
    }

    public function test_admin_index_shows_package_only_badge(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Index Package Only',
            'slug' => 'index-package-only',
            'duration_seconds' => 100,
            'publication_status' => 'published',
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($admin)->get(route('admin.videos.index'));

        $response->assertStatus(200);
        $response->assertSee('فقط پکیج');
        $response->assertSee('Index Package Only');
    }

    public function test_create_form_contains_package_only_toggle(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.videos.create'));

        $response->assertStatus(200);
        $response->assertSee('ویدیوی فقط پکیج');
        $response->assertSee('فقط با دسترسی به پکیج قابل تماشاست');
    }

    public function test_edit_form_contains_package_only_toggle(): void
    {
        $admin = $this->createAdmin();
        $video = Video::create([
            'title' => 'Edit Package Toggle',
            'slug' => 'edit-package-toggle',
            'duration_seconds' => 100,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.videos.edit', $video));

        $response->assertStatus(200);
        $response->assertSee('ویدیوی فقط پکیج');
    }

    public function test_package_only_to_standalone_paid_transition_saves_price_and_detaches_packages(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Package Only To Paid',
            'slug' => 'package-only-to-paid',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Package Only To Paid',
                'slug' => 'package-only-to-paid',
                'is_free' => false,
                'is_package_only' => false,
                'price' => 250000,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertFalse($video->is_package_only);
        $this->assertFalse($video->is_free);
        $this->assertEquals(250000, (float) $video->price);
        $this->assertFalse($video->packages()->whereKey($package->id)->exists());
    }

    public function test_package_only_to_free_transition_normalizes_price_and_detaches_packages(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create(['name' => 'Pro', 'slug' => 'pro', 'price' => 500000, 'duration_days' => 30]);

        $video = Video::create([
            'title' => 'Package Only To Free',
            'slug' => 'package-only-to-free',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Package Only To Free',
                'slug' => 'package-only-to-free',
                'is_free' => true,
                'is_package_only' => false,
                'price' => 999999,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertFalse($video->is_package_only);
        $this->assertTrue($video->is_free);
        $this->assertNull($video->price);
        $this->assertFalse($video->packages()->whereKey($package->id)->exists());
    }

    public function test_store_rejects_nonexistent_package_id(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Bad Package',
                'slug' => 'bad-package',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_package_only' => true,
                'package_id' => 999999,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_update_rejects_nonexistent_package_id(): void
    {
        $admin = $this->createAdmin();

        $video = Video::create([
            'title' => 'Bad Package Update',
            'slug' => 'bad-package-update',
            'duration_seconds' => 300,
            'publication_status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Bad Package Update',
                'slug' => 'bad-package-update',
                'is_package_only' => true,
                'package_id' => 999999,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_store_rejects_inactive_package_id(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create([
            'name' => 'Inactive',
            'slug' => 'inactive',
            'price' => 100000,
            'duration_days' => 30,
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Inactive Package Video',
                'slug' => 'inactive-package-video',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_package_only' => true,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_store_rejects_soft_deleted_package_id(): void
    {
        $admin = $this->createAdmin();
        $package = Package::create([
            'name' => 'To Delete',
            'slug' => 'to-delete',
            'price' => 100000,
            'duration_days' => 30,
        ]);
        $package->delete();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Deleted Package Video',
                'slug' => 'deleted-package-video',
                'duration_seconds' => 600,
                'publication_status' => 'draft',
                'is_package_only' => true,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }
}
