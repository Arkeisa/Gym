<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoShowPageTest extends TestCase
{
    use RefreshDatabase;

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

    private function createFreeVideo(): Video
    {
        return Video::create([
            'title' => 'Free Preview Video',
            'slug' => 'free-preview-video',
            'short_description' => 'A free video for testing',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'is_free_preview' => true,
            'duration_seconds' => 300,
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
            'is_free_preview' => false,
            'duration_seconds' => 600,
        ]);

        $video->packages()->attach($package->id);

        return $video;
    }

    public function test_guest_can_view_free_preview_video(): void
    {
        $video = $this->createFreeVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee($video->title);
    }

    public function test_guest_cannot_view_paid_video(): void
    {
        $video = $this->createPaidVideo();

        $response = $this->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('برای تماشا باید اشتراک پکیج مربوطه را داشته باشید');
        $response->assertSee(route('packages.show', $video->packages->first()->slug));
        $response->assertDontSee(route('member.videos.play', $video->slug));
        $response->assertDontSee(route('media.stream', $video));
    }

    public function test_member_without_access_gets_locked_state(): void
    {
        $user = $this->createMember();
        $video = $this->createPaidVideo();

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('برای تماشا باید اشتراک پکیج مربوطه را داشته باشید');
        $response->assertSee(route('packages.show', $video->packages->first()->slug));
        $response->assertDontSee(route('member.videos.play', $video->slug));
        $response->assertDontSee(route('media.stream', $video));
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
        $video = $this->createFreeVideo();

        $url = route('videos.show', $video->slug);

        $response = $this->get($url);
        $response->assertStatus(200);
    }

    public function test_video_show_route_resolves_by_slug(): void
    {
        $video = $this->createFreeVideo();

        $this->assertStringNotContainsString((string) $video->id, route('videos.show', $video->slug));
        $this->assertStringContainsString($video->slug, route('videos.show', $video->slug));
    }

    public function test_video_show_with_id_fails(): void
    {
        $video = $this->createFreeVideo();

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
        $response->assertStatus(200);
    }

    public function test_non_entitled_user_play_route_returns_403(): void
    {
        $user = $this->createMember();
        $video = $this->createPaidVideo();

        $response = $this->actingAs($user)->get(route('member.videos.play', $video->slug));
        $response->assertStatus(403);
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

        $response = $this->get(route('media.stream', $video));

        $response->assertStatus(403);
    }

    public function test_media_stream_rejects_unauthorized_member(): void
    {
        $user = $this->createMember();
        $video = $this->createPaidVideo();

        $response = $this->actingAs($user)->get(route('media.stream', $video));

        $response->assertStatus(403);
    }
}
