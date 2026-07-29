<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoComment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoCommentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(?string $email = null): User
    {
        $data = $email ? ['email' => $email] : [];
        $user = User::factory()->create($data);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['email' => 'admin@test.com']);
        $user->assignRole('super-admin');
        return $user;
    }

    private function createFreeVideo(): Video
    {
        return Video::create([
            'title' => 'Free Test Video',
            'slug' => 'free-test-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'is_free_preview' => true,
            'duration_seconds' => 300,
            'comments_enabled' => true,
        ]);
    }

    private function createPaidVideo(Package $package): Video
    {
        $video = Video::create([
            'title' => 'Paid Test Video',
            'slug' => 'paid-test-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'is_free_preview' => false,
            'duration_seconds' => 600,
            'comments_enabled' => true,
        ]);
        $video->packages()->attach($package->id);
        return $video;
    }

    public function test_guest_can_list_comments(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->getJson(route('videos.comments.index', $video->id));

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'comments' => [
                    'data',
                    'current_page',
                    'last_page',
                ],
            ]);
    }

    public function test_member_can_list_comments(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        VideoComment::create([
            'video_id' => $video->id,
            'user_id' => $user->id,
            'body' => 'Great video!',
        ]);

        $response = $this->actingAs($user)->getJson(route('videos.comments.index', $video->id));

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'comments' => [
                    'data',
                    'current_page',
                    'last_page',
                ],
            ]);
    }

    public function test_member_can_post_comment_on_free_video(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => 'This is a great workout!',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'comment' => ['id', 'body', 'user'],
            ]);

        $this->assertDatabaseHas('video_comments', [
            'video_id' => $video->id,
            'user_id' => $user->id,
            'body' => 'This is a great workout!',
        ]);
    }

    public function test_member_can_comment_on_paid_video_with_access(): void
    {
        $user = $this->createMember();
        $admin = $this->createAdmin();
        $package = Package::create([
            'name' => 'Pro',
            'slug' => 'pro-access',
            'price' => 500000,
            'duration_days' => 30,
            'is_active' => true,
        ]);
        $video = $this->createPaidVideo($package);

        $user->manualGrants()->create([
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'granted_at' => now(),
            'expires_at' => now()->addDays(30),
        ]);

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => 'Worth every penny!',
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('video_comments', [
            'video_id' => $video->id,
            'user_id' => $user->id,
            'body' => 'Worth every penny!',
        ]);
    }

    public function test_member_without_access_cannot_comment_on_paid_video(): void
    {
        $user = $this->createMember();
        $package = Package::create([
            'name' => 'Pro',
            'slug' => 'pro-no-access',
            'price' => 500000,
            'duration_days' => 30,
            'is_active' => true,
        ]);
        $video = $this->createPaidVideo($package);

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => 'Trying to comment without access',
        ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('video_comments', [
            'video_id' => $video->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_cannot_comment_when_comments_disabled(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();
        $video->update(['comments_enabled' => false]);

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => 'Trying to comment on disabled video',
        ]);

        $response->assertStatus(422);

        $this->assertDatabaseMissing('video_comments', [
            'video_id' => $video->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_comment_requires_body(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['body']);
    }

    public function test_comment_body_max_length(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => str_repeat('a', 1001),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['body']);
    }

    public function test_admin_can_delete_comment(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        $comment = VideoComment::create([
            'video_id' => $video->id,
            'user_id' => $user->id,
            'body' => 'Comment to be deleted',
        ]);

        $response = $this->actingAs($admin)->deleteJson(
            route('videos.comments.destroy', [$video->id, $comment->id])
        );

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSoftDeleted('video_comments', ['id' => $comment->id]);
    }

    public function test_non_admin_cannot_delete_others_comment(): void
    {
        $user = $this->createMember();
        $otherUser = $this->createMember();
        $video = $this->createFreeVideo();

        $comment = VideoComment::create([
            'video_id' => $video->id,
            'user_id' => $otherUser->id,
            'body' => 'A regular comment',
        ]);

        $response = $this->actingAs($user)->deleteJson(
            route('videos.comments.destroy', [$video->id, $comment->id])
        );

        $response->assertStatus(403);

        $this->assertDatabaseHas('video_comments', ['id' => $comment->id]);
    }

    public function test_comment_store_returns_user_data(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        $response = $this->actingAs($user)->postJson(route('videos.comments.store', $video->id), [
            'body' => 'Checking response structure',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'comment' => [
                    'id',
                    'body',
                    'user' => ['id', 'name'],
                ],
            ]);
    }

    public function test_comments_list_is_paginated(): void
    {
        $user = $this->createMember();
        $video = $this->createFreeVideo();

        VideoComment::factory()->count(15)->create([
            'video_id' => $video->id,
        ]);

        $response = $this->actingAs($user)->getJson(route('videos.comments.index', $video->id));

        $response->assertOk()
            ->assertJsonPath('comments.last_page', 2)
            ->assertJsonCount(10, 'comments.data');
    }
}
