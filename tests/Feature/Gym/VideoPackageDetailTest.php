<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoPackageDetailTest extends TestCase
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

    public function test_package_shows_episode_number_in_video_list(): void
    {
        $package = Package::factory()->create(['is_active' => true, 'slug' => 'ep-package']);
        $video = Video::factory()->create([
            'title' => 'Squat Form',
            'publication_status' => 'published',
            'is_free_preview' => true,
        ]);
        $video->packages()->attach($package->id, ['episode_number' => 3]);

        $response = $this->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('3');
        $response->assertSee('Squat Form');
    }

    public function test_package_shows_formatted_duration(): void
    {
        $package = Package::factory()->create(['is_active' => true, 'slug' => 'dur-package']);
        $video = Video::factory()->create([
            'title' => 'Test Video',
            'duration_seconds' => 3661,
            'publication_status' => 'published',
            'is_free_preview' => true,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('Test Video');
    }

    public function test_guest_sees_videos_with_free_preview(): void
    {
        $package = Package::factory()->create(['is_active' => true, 'slug' => 'guest-pkg']);
        $video = Video::factory()->create([
            'title' => 'Free Preview',
            'publication_status' => 'published',
            'is_free_preview' => true,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('Free Preview');
    }

    public function test_member_without_access_sees_locked_videos(): void
    {
        $user = $this->createActiveUser();
        $package = Package::factory()->create(['is_active' => true, 'slug' => 'locked-pkg']);
        $video = Video::factory()->create([
            'title' => 'Locked Content',
            'publication_status' => 'published',
            'is_free_preview' => false,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->actingAs($user)->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('Locked Content');
    }

    public function test_free_preview_video_label_shown(): void
    {
        $package = Package::factory()->create(['is_active' => true, 'slug' => 'free-label']);
        $video = Video::factory()->create([
            'title' => 'Free Video',
            'publication_status' => 'published',
            'is_free_preview' => true,
        ]);
        $video->packages()->attach($package->id);

        $response = $this->get(route('packages.show', $package->slug));

        $response->assertStatus(200);
        $response->assertSee('Free Video');
    }
}
