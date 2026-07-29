<?php
namespace Database\Seeders;

use App\Models\VideoCategory;
use Illuminate\Database\Seeder;

class VideoCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'قدرتی', 'slug' => 'strength', 'sort_order' => 1],
            ['name' => 'هوازی', 'slug' => 'cardio', 'sort_order' => 2],
            ['name' => 'کششی', 'slug' => 'flexibility', 'sort_order' => 3],
            ['name' => '-functional', 'slug' => 'functional', 'sort_order' => 4],
            ['name' => 'HIIT', 'slug' => 'hiit', 'sort_order' => 5],
            ['name' => 'یوگا', 'slug' => 'yoga', 'sort_order' => 6],
            ['name' => 'Pilates', 'slug' => 'pilates', 'sort_order' => 7],
            ['name' => 'بوکس', 'slug' => 'boxing', 'sort_order' => 8],
        ];

        foreach ($categories as $category) {
            VideoCategory::updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
