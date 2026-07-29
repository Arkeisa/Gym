<?php
namespace Database\Factories;

use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserProfileFactory extends Factory
{
    protected $model = UserProfile::class;

    public function definition()
    {
        return [
            'phone' => $this->faker->numerify('09#########'),
            'date_of_birth' => $this->faker->dateTimeBetween('-30 years', '-18 years'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'height_cm' => $this->faker->numberBetween(150, 200),
            'weight_kg' => $this->faker->numberBetween(50, 120),
            'fitness_level' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'goals' => $this->faker->randomElements(['strength', 'cardio', 'weight_loss', 'muscle_gain', 'flexibility'], 2),
        ];
    }
}
