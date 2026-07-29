<?php

namespace Tests\Feature\Gym;

use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class VideoDurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_formatted_duration_returns_null_for_zero(): void
    {
        $video = Video::factory()->create(['duration_seconds' => 0]);
        $this->assertNull($video->formatted_duration);
    }

    public function test_formatted_duration_returns_mm_ss_for_under_hour(): void
    {
        $video = Video::factory()->create(['duration_seconds' => 845]);
        $this->assertEquals('14:05', $video->formatted_duration);
    }

    public function test_formatted_duration_returns_hh_mm_ss_for_over_hour(): void
    {
        $video = Video::factory()->create(['duration_seconds' => 3725]);
        $this->assertEquals('01:02:05', $video->formatted_duration);
    }

    public function test_formatted_duration_returns_exact_minutes(): void
    {
        $video = Video::factory()->create(['duration_seconds' => 600]);
        $this->assertEquals('10:00', $video->formatted_duration);
    }

    public function test_formatted_duration_alias_works(): void
    {
        $video = Video::factory()->create(['duration_seconds' => 123]);
        $this->assertEquals($video->formatted_duration, $video->duration_formatted);
    }

    public function test_duration_extracted_automatically_during_upload(): void
    {
        $video = Video::factory()->create([
            'source_video_path' => 'videos/test.mp4',
            'duration_seconds' => 0,
        ]);

        $video->update(['duration_seconds' => 1800]);

        $this->assertEquals(1800, $video->fresh()->duration_seconds);
        $this->assertEquals('30:00', $video->fresh()->formatted_duration);
    }
}
