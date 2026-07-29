<?php

namespace Database\Factories;

use App\Models\VideoComment;
use App\Models\Video;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VideoCommentFactory extends Factory
{
    protected $model = VideoComment::class;

    public function definition(): array
    {
        return [
            'video_id' => Video::factory(),
            'user_id' => User::factory(),
            'body' => $this->faker->paragraph(1),
        ];
    }
}
