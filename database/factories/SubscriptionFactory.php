<?php
namespace Database\Factories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition()
    {
        $startsAt = $this->faker->dateTimeBetween('-30 days', 'now');
        $endsAt = (clone $startsAt)->modify('+' . $this->faker->numberBetween(30, 365) . ' days');
        return [
            'status' => $this->faker->randomElement(['active', 'expired', 'paused', 'cancelled']),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ];
    }
}
