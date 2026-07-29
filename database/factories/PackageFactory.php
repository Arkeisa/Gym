<?php
namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['برنزی', 'نقره‌ای', 'طلایی', 'پلاتینیوم', 'VIP']),
            'slug' => $this->faker->unique()->slug(1),
            'short_description' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 100000, 5000000),
            'duration_days' => $this->faker->randomElement([30, 60, 90, 180, 365]),
            'trial_days' => $this->faker->randomElement([0, 3, 7, 14]),
            'level' => $this->faker->numberBetween(1, 5),
            'featured' => $this->faker->boolean(30),
            'homepage_order' => $this->faker->optional(0.3, null)->numberBetween(1, 6),
            'is_active' => true,
            'thumbnail_path' => null,
            'banner_path' => null,
            'benefits' => $this->faker->randomElements(['دسترسی به ویدیوها', 'پشتیبانی', 'گزارش پیشرفت', 'برنامه تمرینی', 'مشاوره'], 3),
        ];
    }
}
