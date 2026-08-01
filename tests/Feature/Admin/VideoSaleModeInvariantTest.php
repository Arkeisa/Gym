<?php

namespace Tests\Feature\Admin;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoSaleModeInvariantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function completeChunkedUpload(User $admin, string $title, string $slug, array $extra = []): \Illuminate\Testing\TestResponse
    {
        Storage::fake('public');

        $sessionResponse = $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.start'), [
                'filename' => 'test.mp4',
                'file_size' => 100,
                'mime_type' => 'video/mp4',
                'total_chunks' => 1,
            ]);
        $sessionId = $sessionResponse->json('session_id');

        $this->actingAs($admin)
            ->post(route('admin.videos.upload.chunk', $sessionId), [
                'chunk_index' => 0,
                'chunk' => UploadedFile::fake()->create('chunk_000000', 50),
            ])->assertOk();

        return $this->actingAs($admin)
            ->postJson(route('admin.videos.upload.complete', $sessionId), array_merge([
                'title' => $title,
                'slug' => $slug,
            ], $extra));
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create(['email' => 'admin@test.com']);
        $admin->assignRole('super-admin');
        return $admin;
    }

    private function createPackage(): Package
    {
        return Package::create([
            'name' => 'Pro',
            'slug' => 'pro-' . uniqid(),
            'price' => 500000,
            'duration_days' => 30,
        ]);
    }

    private function createPackageOnlyVideo(Package $package): Video
    {
        $video = Video::create([
            'title' => 'Package Video',
            'slug' => 'package-video-' . uniqid(),
            'publication_status' => 'draft',
            'is_free' => false,
            'is_package_only' => true,
            'price' => null,
        ]);
        $video->packages()->attach($package->id);
        return $video;
    }

    public function test_store_requires_package_for_package_only_video(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'No Package',
                'slug' => 'no-package-' . uniqid(),
                'is_package_only' => true,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_store_package_only_video_attaches_exactly_one_package(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Single Package',
                'slug' => 'single-package-' . uniqid(),
                'is_free' => false,
                'is_package_only' => true,
                'package_id' => $package->id,
                'episode_number' => 3,
            ]);

        $response->assertRedirect();

        $video = Video::latest('id')->first();
        $this->assertTrue($video->is_package_only);
        $this->assertFalse($video->is_free);
        $this->assertNull($video->price);
        $this->assertSame([$package->id], $video->packages->pluck('id')->all());
        $this->assertSame(3, $video->packages->first()->pivot->episode_number);
    }

    public function test_store_rejects_video_that_is_both_free_and_package_only(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Both Flags',
                'slug' => 'both-flags-' . uniqid(),
                'is_free' => true,
                'is_package_only' => true,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('is_package_only');
    }

    public function test_store_rejects_free_video_with_package(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Free With Package',
                'slug' => 'free-with-package-' . uniqid(),
                'is_free' => true,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_store_rejects_standalone_paid_video_with_package(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Standalone With Package',
                'slug' => 'standalone-with-package-' . uniqid(),
                'is_free' => false,
                'price' => 250000,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_store_rejects_forged_legacy_package_ids_array(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->actingAs($admin)
            ->postJson(route('admin.videos.store'), [
                'title' => 'Forged Array',
                'slug' => 'forged-array-' . uniqid(),
                'is_package_only' => true,
                'package_ids' => [$package->id],
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_ids');
    }

    public function test_update_free_video_rejects_attached_package(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();
        $video = Video::create([
            'title' => 'Free Video',
            'slug' => 'free-video-' . uniqid(),
            'publication_status' => 'draft',
            'is_free' => true,
            'price' => null,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => 'Free Video',
                'is_free' => true,
                'package_id' => $package->id,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('package_id');
    }

    public function test_update_reassigns_single_package_and_detaches_previous(): void
    {
        $admin = $this->createAdmin();
        $old = $this->createPackage();
        $fresh = $this->createPackage();
        $video = $this->createPackageOnlyVideo($old);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => $video->title,
                'is_free' => false,
                'is_package_only' => true,
                'package_id' => $fresh->id,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertSame([$fresh->id], $video->packages->pluck('id')->all());
    }

    public function test_update_to_free_detaches_package_and_clears_price(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();
        $video = $this->createPackageOnlyVideo($package);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => $video->title,
                'is_free' => true,
                'is_package_only' => false,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_free);
        $this->assertFalse($video->is_package_only);
        $this->assertNull($video->price);
        $this->assertFalse($video->packages()->whereKey($package->id)->exists());
    }

    public function test_update_with_only_is_free_flag_detaches_stale_package(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();
        $video = $this->createPackageOnlyVideo($package);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.videos.update', $video), [
                'title' => $video->title,
                'is_free' => true,
            ]);

        $response->assertRedirect();

        $video->refresh();
        $this->assertTrue($video->is_free);
        $this->assertFalse($video->is_package_only);
        $this->assertNull($video->price);
        $this->assertFalse($video->packages()->whereKey($package->id)->exists());
    }

    public function test_upload_complete_creates_package_only_video_with_single_package(): void
    {
        Queue::fake();
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->completeChunkedUpload($admin, 'Chunked Package', 'chunked-package-' . uniqid(), [
            'is_free' => '0',
            'is_package_only' => '1',
            'package_id' => $package->id,
            'episode_number' => 2,
        ]);

        $response->assertOk();

        $video = Video::where('title', 'Chunked Package')->first();
        $this->assertNotNull($video);
        $this->assertTrue($video->is_package_only);
        $this->assertFalse($video->is_free);
        $this->assertNull($video->price);
        $this->assertSame([$package->id], $video->packages->pluck('id')->all());
        $this->assertSame(2, $video->packages->first()->pivot->episode_number);
    }

    public function test_upload_complete_rejects_legacy_package_ids_array(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->completeChunkedUpload($admin, 'Chunked Forged', 'chunked-forged-' . uniqid(), [
            'package_ids' => [$package->id],
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('videos', ['title' => 'Chunked Forged']);
    }

    public function test_upload_complete_rejects_free_video_with_package(): void
    {
        $admin = $this->createAdmin();
        $package = $this->createPackage();

        $response = $this->completeChunkedUpload($admin, 'Chunked Free', 'chunked-free-' . uniqid(), [
            'is_free' => '1',
            'package_id' => $package->id,
        ]);

        $response->assertStatus(422);
    }

    public function test_upload_complete_requires_package_for_package_only_video(): void
    {
        $admin = $this->createAdmin();

        $response = $this->completeChunkedUpload($admin, 'Chunked No Pkg', 'chunked-no-pkg-' . uniqid(), [
            'is_package_only' => '1',
        ]);

        $response->assertStatus(422);
    }
}
