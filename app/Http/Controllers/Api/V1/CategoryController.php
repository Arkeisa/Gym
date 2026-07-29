<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Food::select('category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category')
            ->map(function ($category) {
                return [
                    'name' => $category,
                    'slug' => Str::slug($category),
                    'product_count' => Food::where('category', $category)->count(),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }
}
