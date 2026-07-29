<?php
namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

class VideoFactory extends Factory
{
    protected $model = Video::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'slug' => $this->faker->unique()->slug(2),
            'description' => $this->faker->paragraph,
            'thumbnail_path' => null,
            'duration_seconds' => $this->faker->numberBetween(300, 3600),
            'difficulty' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'is_free_preview' => $this->faker->boolean(20),
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'sort_order' => 0,
        ];
    }
}
