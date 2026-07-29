<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Gallery;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $allCategories = [
            ['icon' => '🥤', 'name' => 'نوشیدنی‌ها', 'slug' => 'drinks', 'desc' => 'انواع نوشیدنی‌های گرم و سرد', 'color' => 'from-blue-500 to-cyan-400', 'img' => '/supermarket_asset/images/slide-2.jpg'],
            ['icon' => '🍎', 'name' => 'میوه', 'slug' => 'fruits', 'desc' => 'میوه‌های تازه و فصلی', 'color' => 'from-red-500 to-pink-400', 'img' => '/supermarket_asset/images/slide-1.jpg'],
            ['icon' => '🥬', 'name' => 'سبزیجات', 'slug' => 'vegetables', 'desc' => 'سبزیجات تازه و ارگانیک', 'color' => 'from-green-500 to-emerald-400', 'img' => '/supermarket_asset/images/slide-3.jpg'],
            ['icon' => '🧀', 'name' => 'لبنیات', 'slug' => 'dairy', 'desc' => 'محصولات لبنی تازه', 'color' => 'from-yellow-500 to-amber-400', 'img' => '/supermarket_asset/images/slide-4.jpg'],
            ['icon' => '🍞', 'name' => 'نان و غلات', 'slug' => 'bakery', 'desc' => 'نان تازه و غلات متنوع', 'color' => 'from-orange-500 to-yellow-400', 'img' => '/supermarket_asset/images/slide-1.jpg'],
            ['icon' => '🧃', 'name' => 'آبمیوه', 'slug' => 'juice', 'desc' => 'آبمیوه‌های طبیعی و تازه', 'color' => 'from-pink-500 to-rose-400', 'img' => '/supermarket_asset/images/slide-2.jpg'],
            ['icon' => '🫒', 'name' => 'روغن', 'slug' => 'oils', 'desc' => 'روغن‌های خوراکی باکیفیت', 'color' => 'from-lime-500 to-green-400', 'img' => '/supermarket_asset/images/slide-3.jpg'],
            ['icon' => '🧂', 'name' => 'ادویه', 'slug' => 'spices', 'desc' => 'ادویه‌های معطر و اصل', 'color' => 'from-amber-600 to-orange-500', 'img' => '/supermarket_asset/images/slide-4.jpg'],
            ['icon' => '❄️', 'name' => 'یخچالی', 'slug' => 'frozen', 'desc' => 'محصولات یخچالی و منجمد', 'color' => 'from-cyan-500 to-blue-400', 'img' => '/supermarket_asset/images/slide-1.jpg'],
            ['icon' => '🥤', 'name' => 'نوشیدنی سرد', 'slug' => 'cold-drinks', 'desc' => 'نوشیدنی‌های خنک و گوارا', 'color' => 'from-sky-500 to-blue-400', 'img' => '/supermarket_asset/images/slide-2.jpg'],
            ['icon' => '☕', 'name' => 'قهوه', 'slug' => 'coffee', 'desc' => 'انواع قهوه و دمنوش', 'color' => 'from-amber-800 to-yellow-600', 'img' => '/supermarket_asset/images/slide-3.jpg'],
            ['icon' => '🧊', 'name' => 'یخ', 'slug' => 'ice', 'desc' => 'یخ و محصولات منجمد', 'color' => 'from-blue-400 to-indigo-300', 'img' => '/supermarket_asset/images/slide-4.jpg'],
        ];

        $shuffled = collect($allCategories)->shuffle();
        $heroCategories = $shuffled->slice(0, 4)->values()->all();

        $bestSelling = Food::latest()->take(8)->get();

        $gradientMap = [
            'from-amber-500 to-orange-500' => 'linear-gradient(to right, #f59e0b, #f97316)',
            'from-red-500 to-pink-500' => 'linear-gradient(to right, #ef4444, #ec4899)',
            'from-blue-500 to-cyan-500' => 'linear-gradient(to right, #3b82f6, #06b6d4)',
            'from-green-500 to-emerald-500' => 'linear-gradient(to right, #22c55e, #10b981)',
            'from-purple-500 to-pink-500' => 'linear-gradient(to right, #a855f7, #ec4899)',
            'from-indigo-500 to-blue-500' => 'linear-gradient(to right, #6366f1, #3b82f6)',
        ];

        $promoSlides = Gallery::latest()->take(7)->get()->map(function ($item) use ($gradientMap) {
            $gradientKey = $item->gradient ?: 'from-amber-500 to-orange-500';
            return [
                'title' => $item->title ?: $item->details,
                'subtitle' => $item->subtitle ?? '',
                'gradient_css' => $gradientMap[$gradientKey] ?? $gradientMap['from-amber-500 to-orange-500'],
                'img' => asset('images/gallery/' . $item->image),
                'link' => $item->frontend_link,
            ];
        });

        return view('welcome', compact('heroCategories', 'bestSelling', 'promoSlides'));
    }

    public function products()
    {
        $allCategories = [
            ['icon' => '🍎', 'name' => 'میوه', 'slug' => 'fruits'],
            ['icon' => '🥬', 'name' => 'سبزیجات', 'slug' => 'vegetables'],
            ['icon' => '🧀', 'name' => 'لبنیات', 'slug' => 'dairy'],
            ['icon' => '🍞', 'name' => 'نان و غلات', 'slug' => 'bakery'],
            ['icon' => '🥤', 'name' => 'نوشیدنی‌ها', 'slug' => 'drinks'],
            ['icon' => '🧃', 'name' => 'آبمیوه', 'slug' => 'juice'],
            ['icon' => '🫒', 'name' => 'روغن', 'slug' => 'oils'],
            ['icon' => '🧂', 'name' => 'ادویه', 'slug' => 'spices'],
            ['icon' => '❄️', 'name' => 'یخچالی', 'slug' => 'frozen'],
            ['icon' => '🥤', 'name' => 'نوشیدنی سرد', 'slug' => 'cold-drinks'],
            ['icon' => '☕', 'name' => 'قهوه', 'slug' => 'coffee'],
            ['icon' => '🧊', 'name' => 'یخ', 'slug' => 'ice'],
        ];

        $categoryProducts = [];
        foreach ($allCategories as $cat) {
            $products = Food::where('category', $cat['name'])->latest()->take(8)->get();
            if ($products->count() > 0) {
                $categoryProducts[] = [
                    'info' => $cat,
                    'products' => $products,
                ];
            }
        }

        return view('pages.products', compact('categoryProducts'));
    }

    public function categories()
    {
        $categories = [
            ['icon' => '🥤', 'name' => 'نوشیدنی‌ها', 'slug' => 'drinks', 'desc' => 'انواع نوشیدنی‌های گرم و سرد'],
            ['icon' => '🍎', 'name' => 'میوه', 'slug' => 'fruits', 'desc' => 'میوه‌های تازه و فصلی'],
            ['icon' => '🥬', 'name' => 'سبزیجات', 'slug' => 'vegetables', 'desc' => 'سبزیجات تازه و ارگانیک'],
            ['icon' => '🧀', 'name' => 'لبنیات', 'slug' => 'dairy', 'desc' => 'محصولات لبنی تازه'],
            ['icon' => '🍞', 'name' => 'نان و غلات', 'slug' => 'bakery', 'desc' => 'نان تازه و غلات متنوع'],
            ['icon' => '🧃', 'name' => 'آبمیوه', 'slug' => 'juice', 'desc' => 'آبمیوه‌های طبیعی و تازه'],
            ['icon' => '🫒', 'name' => 'روغن', 'slug' => 'oils', 'desc' => 'روغن‌های خوراکی باکیفیت'],
            ['icon' => '🧂', 'name' => 'ادویه', 'slug' => 'spices', 'desc' => 'ادویه‌های معطر و اصل'],
            ['icon' => '❄️', 'name' => 'یخچالی', 'slug' => 'frozen', 'desc' => 'محصولات یخچالی و منجمد'],
            ['icon' => '🥤', 'name' => 'نوشیدنی سرد', 'slug' => 'cold-drinks', 'desc' => 'نوشیدنی‌های خنک و گوارا'],
            ['icon' => '☕', 'name' => 'قهوه', 'slug' => 'coffee', 'desc' => 'انواع قهوه و دمنوش'],
            ['icon' => '🧊', 'name' => 'یخ', 'slug' => 'ice', 'desc' => 'یخ و محصولات منجمد'],
        ];

        return view('pages.categories', compact('categories'));
    }

    public function category($slug)
    {
        $categories = [
            'drinks' => ['icon' => '🥤', 'name' => 'نوشیدنی‌ها', 'desc' => 'انواع نوشیدنی‌های گرم و سرد'],
            'fruits' => ['icon' => '🍎', 'name' => 'میوه', 'desc' => 'میوه‌های تازه و فصلی'],
            'vegetables' => ['icon' => '🥬', 'name' => 'سبزیجات', 'desc' => 'سبزیجات تازه و ارگانیک'],
            'dairy' => ['icon' => '🧀', 'name' => 'لبنیات', 'desc' => 'محصولات لبنی تازه'],
            'bakery' => ['icon' => '🍞', 'name' => 'نان و غلات', 'desc' => 'نان تازه و غلات متنوع'],
            'juice' => ['icon' => '🧃', 'name' => 'آبمیوه', 'desc' => 'آبمیوه‌های طبیعی و تازه'],
            'oils' => ['icon' => '🫒', 'name' => 'روغن', 'desc' => 'روغن‌های خوراکی باکیفیت'],
            'spices' => ['icon' => '🧂', 'name' => 'ادویه', 'desc' => 'ادویه‌های معطر و اصل'],
            'frozen' => ['icon' => '❄️', 'name' => 'یخچالی', 'desc' => 'محصولات یخچالی و منجمد'],
            'cold-drinks' => ['icon' => '🥤', 'name' => 'نوشیدنی سرد', 'desc' => 'نوشیدنی‌های خنک و گوارا'],
            'coffee' => ['icon' => '☕', 'name' => 'قهوه', 'desc' => 'انواع قهوه و دمنوش'],
            'ice' => ['icon' => '🧊', 'name' => 'یخ', 'desc' => 'یخ و محصولات منجمد'],
        ];

        if (!isset($categories[$slug])) {
            abort(404);
        }

        $category = $categories[$slug];
        $products = Food::where('category', $category['name'])->latest()->get();

        return view('pages.category', compact('category', 'products', 'slug'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
