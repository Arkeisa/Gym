<?php
namespace Database\Factories;

use App\Models\Form;
use Illuminate\Database\Eloquent\Factories\Factory;

class FormFactory extends Factory
{
    protected $model = Form::class;

    public function definition()
    {
        return [
            'title' => $this->faker->randomElement(['پرسشنامه سلامت', 'پرسشنامه فیتنس', 'فرم مشاوره', 'فرم ثبت‌نام']),
            'description' => $this->faker->sentence,
            'is_active' => true,
        ];
    }
}
