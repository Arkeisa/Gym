<?php
namespace Database\Factories;

use App\Models\PageContent;
use Illuminate\Database\Eloquent\Factories\Factory;

class PageContentFactory extends Factory
{
    protected $model = PageContent::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'slug' => $this->faker->unique()->slug(2),
            'content' => $this->faker->paragraphs(3, true),
            'is_published' => true,
            'page_type' => $this->faker->randomElement(['page', 'blog', 'faq']),
            'meta_title' => $this->faker->sentence(2),
            'meta_description' => $this->faker->sentence,
        ];
    }
}
