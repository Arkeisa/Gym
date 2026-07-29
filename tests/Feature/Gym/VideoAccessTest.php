<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use App\Models\WatchHistory;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createActiveUser(): User
    {
        $user = User::factory()->create([
            'email' => 'member@test.com',
        ]);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        return $user->fresh();
    }

    public function test_member_video_requires_auth(): void
    {
        $package = Package::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price' => 49.99,
            'duration_days' => 30,
        ]);

        $video = Video::create([
            'title' => 'Premium Workout',
            'slug' => 'premium-workout',
            'publication_status' => 'published',
            'is_free_preview' => false,
            'duration_seconds' => 600,
        ]);

        $video->packages()->attach($package->id);

        $response = $this->get(route('member.videos.play', $video->slug));

        $response->assertRedirect();
    }

    public function test_video_progress_can_be_updated(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Progress Video',
            'slug' => 'progress-video',
            'publication_status' => 'published',
            'is_free_preview' => true,
            'duration_seconds' => 300,
        ]);

        $response = $this->actingAs($user)->postJson(route('member.videos.progress', $video->id), [
            'position' => 60,
            'total_watched' => 60,
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);
    }

    public function test_video_can_be_completed(): void
    {
        $user = $this->createActiveUser();

        $video = Video::create([
            'title' => 'Completable Video',
            'slug' => 'completable-video',
            'publication_status' => 'published',
            'is_free_preview' => true,
            'duration_seconds' => 300,
        ]);

        $response = $this->actingAs($user)->postJson(route('member.videos.complete', $video->id));

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);

        $history = WatchHistory::where('user_id', $user->id)->where('video_id', $video->id)->first();
        $this->assertNotNull($history->completed_at);
    }
}
