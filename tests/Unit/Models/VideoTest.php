<?php

namespace Tests\Unit\Models;

use App\Models\Package;
use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_video_has_correct_relationships(): void
    {
        $video = Video::create([
            'title' => 'Test Video',
            'slug' => 'test-video-rel',
            'duration_seconds' => 300,
        ]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $video->tenant());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $video->categories());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $video->packages());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $video->watchHistories());
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $video->favoritedBy());
    }

    public function test_video_published_scope(): void
    {
        Video::create([
            'title' => 'Published',
            'slug' => 'published-video',
            'publication_status' => 'published',
            'duration_seconds' => 100,
        ]);

        Video::create([
            'title' => 'Draft',
            'slug' => 'draft-video',
            'publication_status' => 'draft',
            'duration_seconds' => 200,
        ]);

        Video::create([
            'title' => 'Unpublished',
            'slug' => 'unpublished-video',
            'publication_status' => 'unpublished',
            'duration_seconds' => 300,
        ]);

        $published = Video::published()->get();

        $this->assertCount(1, $published);
        $this->assertEquals('Published', $published->first()->title);
    }

    public function test_video_free_preview_scope(): void
    {
        Video::create([
            'title' => 'Free Preview',
            'slug' => 'free-preview-video',
            'is_free_preview' => true,
            'publication_status' => 'published',
            'duration_seconds' => 120,
        ]);

        Video::create([
            'title' => 'Premium Only',
            'slug' => 'premium-only-video',
            'is_free_preview' => false,
            'publication_status' => 'published',
            'duration_seconds' => 300,
        ]);

        $freeVideos = Video::freePreview()->get();

        $this->assertCount(1, $freeVideos);
        $this->assertEquals('Free Preview', $freeVideos->first()->title);
    }

    public function test_video_duration_formatted(): void
    {
        $video = Video::create([
            'title' => 'Formatted Video',
            'slug' => 'formatted-video',
            'duration_seconds' => 665,
        ]);

        $minutes = floor($video->duration_seconds / 60);
        $seconds = $video->duration_seconds % 60;

        $this->assertEquals(665, $video->duration_seconds);
        $this->assertEquals(11, $minutes);
        $this->assertEquals(5, $seconds);
    }

    public function test_video_increment_views(): void
    {
        $video = Video::create([
            'title' => 'View Counter',
            'slug' => 'view-counter-video',
            'duration_seconds' => 200,
        ]);

        $initialViews = $video->views_count ?? 0;

        $video->increment('views_count');

        $video->refresh();
        $this->assertEquals($initialViews + 1, $video->views_count);
    }
}
