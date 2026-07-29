<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoEpisodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createActiveUser(): User
    {
        $user = User::factory()->create(['email' => 'member@test.com']);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);
        return $user->fresh();
    }

    public function test_episode_number_can_be_set_on_pivot(): void
    {
        $package = Package::factory()->create();
        $video = Video::factory()->create();

        $video->packages()->attach($package->id, ['episode_number' => 5]);

        $pivot = $video->packages()->first()->pivot;
        $this->assertEquals(5, $pivot->episode_number);
    }

    public function test_videos_ordered_by_episode_number(): void
    {
        $package = Package::factory()->create();
        $video1 = Video::factory()->create(['title' => 'Z Video', 'publication_status' => 'published']);
        $video2 = Video::factory()->create(['title' => 'A Video', 'publication_status' => 'published']);
        $video3 = Video::factory()->create(['title' => 'M Video', 'publication_status' => 'published']);

        $package->videos()->attach($video1->id, ['episode_number' => 3]);
        $package->videos()->attach($video2->id, ['episode_number' => 1]);
        $package->videos()->attach($video3->id, ['episode_number' => 2]);

        $package->load('videos');
        $ordered = $package->videos->pluck('id')->toArray();

        $this->assertEquals([$video2->id, $video3->id, $video1->id], $ordered);
    }

    public function test_videos_without_episode_number_sorted_by_sort_order(): void
    {
        $package = Package::factory()->create();
        $video1 = Video::factory()->create(['sort_order' => 5, 'publication_status' => 'published']);
        $video2 = Video::factory()->create(['sort_order' => 1, 'publication_status' => 'published']);

        $package->videos()->attach($video1->id, ['episode_number' => null, 'sort_order' => 5]);
        $package->videos()->attach($video2->id, ['episode_number' => null, 'sort_order' => 1]);

        $package->load('videos');
        $ordered = $package->videos->pluck('id')->toArray();

        $this->assertEquals([$video2->id, $video1->id], $ordered);
    }

    public function test_mixed_episode_and_sort_order_ordering(): void
    {
        $package = Package::factory()->create();
        $video1 = Video::factory()->create(['title' => 'Episode 1', 'publication_status' => 'published']);
        $video2 = Video::factory()->create(['title' => 'No Episode', 'publication_status' => 'published']);
        $video3 = Video::factory()->create(['title' => 'Episode 2', 'publication_status' => 'published']);

        $package->videos()->attach($video1->id, ['episode_number' => 1, 'sort_order' => 0]);
        $package->videos()->attach($video2->id, ['episode_number' => null, 'sort_order' => 5]);
        $package->videos()->attach($video3->id, ['episode_number' => 2, 'sort_order' => 0]);

        $package->load('videos');
        $ordered = $package->videos->pluck('id')->toArray();

        $this->assertEquals([$video1->id, $video3->id, $video2->id], $ordered);
    }

    public function test_episode_number_nullable_and_defaults(): void
    {
        $package = Package::factory()->create();
        $video = Video::factory()->create();

        $video->packages()->attach($package->id);

        $pivot = $video->packages()->first()->pivot;
        $this->assertNull($pivot->episode_number);
    }

    public function test_episode_number_shown_on_package_page(): void
    {
        $user = $this->createActiveUser();
        $package = Package::factory()->create(['is_active' => true, 'slug' => 'test-package']);
        $video = Video::factory()->create([
            'title' => 'My Video',
            'publication_status' => 'published',
            'is_free_preview' => true,
        ]);

        $video->packages()->attach($package->id, ['episode_number' => 7]);

        $response = $this->actingAs($user)->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('7');
        $response->assertSee('My Video');
    }
}
