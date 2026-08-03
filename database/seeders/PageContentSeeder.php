<?php
namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run()
    {
        $pages = [
            [
                'title' => 'صفحه اصلی - هیرو',
                'slug' => 'homepage-hero',
                'content' => '<h1>به باشگاه آنلاین خوش آمدید</h1><p>بهترین برنامه‌های تمرینی و تغذیه با بهترین مربیان</p>',
                'page_type' => 'hero',
            ],
            [
                'title' => 'درباره ما',
                'slug' => 'about',
                'content' => '<h2>درباره باشگاه ما</h2><p>ما با بیش از ۱۰ سال تجربه در زمینه آموزش آنلاین فیتنس...</p>',
                'page_type' => 'page',
            ],
            [
                'title' => 'تماس با ما',
                'slug' => 'contact',
                'content' => '<h2>تماس با ما</h2><p>اطلاعات تماس باشگاه از بخش مدیریت قابل تنظیم است.</p>',
                'page_type' => 'page',
            ],
        ];

        foreach ($pages as $page) {
            PageContent::updateOrCreate(
                ['slug' => $page['slug']],
                array_merge($page, ['is_published' => true])
            );
        }
    }
}
