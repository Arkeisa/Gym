<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class GymDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            VideoCategorySeeder::class,
            AchievementSeeder::class,
            PageContentSeeder::class,
        ]);
    }
}
