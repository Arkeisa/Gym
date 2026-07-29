<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommentToggleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['email' => 'admin@test.com']);
        $user->assignRole('super-admin');
        return $user;
    }

    private function createMember(): User
    {
        $user = User::factory()->create(['email' => 'member@test.com']);
        $user->assignRole('member');
        return $user;
    }

    private function createVideo(): Video
    {
        return Video::create([
            'title' => 'Toggle Test Video',
            'slug' => 'toggle-test-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'is_free_preview' => true,
            'duration_seconds' => 300,
            'comments_enabled' => true,
        ]);
    }

    public function test_admin_can_disable_comments(): void
    {
        $admin = $this->createAdmin();
        $video = $this->createVideo();

        $this->assertTrue($video->comments_enabled);

        $response = $this->actingAs($admin)->patchJson(
            route('admin.videos.comments.toggle', $video->id),
            ['comments_enabled' => false]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'comments_enabled' => false,
            ]);

        $video->refresh();
        $this->assertFalse($video->comments_enabled);
    }

    public function test_admin_can_enable_comments(): void
    {
        $admin = $this->createAdmin();
        $video = $this->createVideo();
        $video->update(['comments_enabled' => false]);

        $response = $this->actingAs($admin)->patchJson(
            route('admin.videos.comments.toggle', $video->id),
            ['comments_enabled' => true]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'comments_enabled' => true,
            ]);

        $video->refresh();
        $this->assertTrue($video->comments_enabled);
    }

    public function test_non_admin_cannot_toggle_comments(): void
    {
        $member = $this->createMember();
        $video = $this->createVideo();

        $response = $this->actingAs($member)->patchJson(
            route('admin.videos.comments.toggle', $video->id),
            ['comments_enabled' => false]
        );

        $response->assertStatus(403);

        $video->refresh();
        $this->assertTrue($video->comments_enabled);
    }

    public function test_guest_cannot_toggle_comments(): void
    {
        $video = $this->createVideo();

        $response = $this->patchJson(
            route('admin.videos.comments.toggle', $video->id),
            ['comments_enabled' => false]
        );

        $response->assertStatus(401);
    }

    public function test_toggle_requires_comments_enabled_field(): void
    {
        $admin = $this->createAdmin();
        $video = $this->createVideo();

        $response = $this->actingAs($admin)->patchJson(
            route('admin.videos.comments.toggle', $video->id),
            []
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['comments_enabled']);
    }

    public function test_toggle_response_includes_message(): void
    {
        $admin = $this->createAdmin();
        $video = $this->createVideo();

        $response = $this->actingAs($admin)->patchJson(
            route('admin.videos.comments.toggle', $video->id),
            ['comments_enabled' => false]
        );

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'comments_enabled',
                'message',
            ]);
    }

    public function test_toggle_only_affects_target_video(): void
    {
        $admin = $this->createAdmin();
        $video1 = $this->createVideo();
        $video2 = Video::create([
            'title' => 'Other Video',
            'slug' => 'other-video',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'is_free_preview' => true,
            'duration_seconds' => 200,
            'comments_enabled' => true,
        ]);

        $this->actingAs($admin)->patchJson(
            route('admin.videos.comments.toggle', $video1->id),
            ['comments_enabled' => false]
        );

        $video1->refresh();
        $video2->refresh();

        $this->assertFalse($video1->comments_enabled);
        $this->assertTrue($video2->comments_enabled);
    }
}
