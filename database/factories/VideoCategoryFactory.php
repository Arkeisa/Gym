<?php
namespace Database\Factories;

use App\Models\VideoCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class VideoCategoryFactory extends Factory
{
    protected $model = VideoCategory::class;

    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['قدرتی', 'هوازی', 'کششی', 'functional', 'HIIT', 'یوگا', ' Pilates', 'بوکس']),
            'slug' => $this->faker->unique()->slug(1),
            'description' => $this->faker->sentence,
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
