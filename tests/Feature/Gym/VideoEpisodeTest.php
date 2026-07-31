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

    public function test_videos_without_episode_number_sorted_by_created_at(): void
    {
        $package = Package::factory()->create();
        $video1 = Video::factory()->create(['publication_status' => 'published']);
        $video2 = Video::factory()->create(['publication_status' => 'published']);

        $video1->created_at = now()->subDay();
        $video1->save();
        $video2->created_at = now();
        $video2->save();

        $package->videos()->attach($video1->id, ['episode_number' => null]);
        $package->videos()->attach($video2->id, ['episode_number' => null]);

        $package->load('videos');
        $ordered = $package->videos->pluck('id')->toArray();

        $this->assertEquals([$video2->id, $video1->id], $ordered);
    }

    public function test_mixed_episode_and_created_at_ordering(): void
    {
        $package = Package::factory()->create();
        $video1 = Video::factory()->create(['title' => 'Episode 1', 'publication_status' => 'published']);
        $video2 = Video::factory()->create(['title' => 'No Episode', 'publication_status' => 'published']);
        $video3 = Video::factory()->create(['title' => 'Episode 2', 'publication_status' => 'published']);

        $package->videos()->attach($video1->id, ['episode_number' => 1]);
        $package->videos()->attach($video2->id, ['episode_number' => null]);
        $package->videos()->attach($video3->id, ['episode_number' => 2]);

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

        ]);

        $video->packages()->attach($package->id, ['episode_number' => 7]);

        $response = $this->actingAs($user)->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('7');
        $response->assertSee('My Video');
    }

    public function test_package_episodes_section_shows_when_multiple_videos_in_package(): void
    {
        $user = $this->createActiveUser();
        $package = Package::factory()->create(['is_active' => true]);

        $video1 = Video::factory()->create([
            'title' => 'Episode One',
            'publication_status' => 'published',

        ]);
        $video2 = Video::factory()->create([
            'title' => 'Episode Two',
            'publication_status' => 'published',

        ]);

        $package->videos()->attach($video1->id, ['episode_number' => 1]);
        $package->videos()->attach($video2->id, ['episode_number' => 2]);

        $response = $this->actingAs($user)->get(route('videos.show', $video1->slug));

        $response->assertStatus(200);
        $response->assertSee('قسمت‌های این مجموعه');
        $response->assertSee('Episode Two');
    }

    public function test_package_episodes_section_hidden_when_single_video_in_package(): void
    {
        $user = $this->createActiveUser();
        $package = Package::factory()->create(['is_active' => true]);

        $video = Video::factory()->create([
            'title' => 'Solo Video',
            'publication_status' => 'published',

        ]);

        $package->videos()->attach($video->id, ['episode_number' => 1]);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertDontSee('قسمت‌های این مجموعه');
    }

    public function test_related_videos_section_shows_category_based_videos(): void
    {
        $user = $this->createActiveUser();
        $category = \App\Models\VideoCategory::factory()->create();

        $video = Video::factory()->create([
            'title' => 'Main Video',
            'publication_status' => 'published',

        ]);
        $video->categories()->attach($category);

        $related = Video::factory()->create([
            'title' => 'Related Category Video',
            'publication_status' => 'published',

        ]);
        $related->categories()->attach($category);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('ویدیوهای مرتبط');
        $response->assertSee('Related Category Video');
    }

    public function test_package_episodes_and_related_videos_are_separate_sections(): void
    {
        $user = $this->createActiveUser();
        $package = Package::factory()->create(['is_active' => true]);
        $category = \App\Models\VideoCategory::factory()->create();

        $video = Video::factory()->create([
            'title' => 'Main Video',
            'publication_status' => 'published',

        ]);
        $video->categories()->attach($category);
        $package->videos()->attach($video->id, ['episode_number' => 1]);

        $episode = Video::factory()->create([
            'title' => 'Package Episode',
            'publication_status' => 'published',

        ]);
        $package->videos()->attach($episode->id, ['episode_number' => 2]);

        $related = Video::factory()->create([
            'title' => 'Related Video',
            'publication_status' => 'published',

        ]);
        $related->categories()->attach($category);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('قسمت‌های این مجموعه');
        $response->assertSee('Package Episode');
        $response->assertSee('ویدیوهای مرتبط');
        $response->assertSee('Related Video');
    }

    public function test_trainer_display_name_falls_back_to_morabibashgah(): void
    {
        $video = Video::factory()->create([
            'trainer_name' => null,
            'uploader_id' => null,
            'publication_status' => 'published',

        ]);

        $this->assertEquals('مربی باشگاه', $video->trainer_display_name);
    }

    public function test_trainer_display_name_uses_uploader_when_available(): void
    {
        $trainer = User::factory()->create([
            'name' => 'John',
            'lastname' => 'Doe',
            'athlete_name' => 'Coach John',
        ]);
        $trainer->assignRole('member');
        $trainer->profile()->create(['profile_completed_at' => now()]);

        $video = Video::factory()->create([
            'uploader_id' => $trainer->id,
            'trainer_name' => 'Old Name',
            'publication_status' => 'published',

        ]);

        $this->assertEquals('Coach John', $video->trainer_display_name);
    }

    public function test_all_category_badges_show_on_video_page(): void
    {
        $user = $this->createActiveUser();
        $cat1 = \App\Models\VideoCategory::factory()->create(['name' => 'قدرتی']);
        $cat2 = \App\Models\VideoCategory::factory()->create(['name' => 'هوازی']);

        $video = Video::factory()->create([
            'publication_status' => 'published',

        ]);
        $video->categories()->attach([$cat1->id, $cat2->id]);

        $response = $this->actingAs($user)->get(route('videos.show', $video->slug));

        $response->assertStatus(200);
        $response->assertSee('قدرتی');
        $response->assertSee('هوازی');
    }
}
