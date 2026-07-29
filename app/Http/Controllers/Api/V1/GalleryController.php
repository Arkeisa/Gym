<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Http\Resources\GalleryResource;

class GalleryController extends Controller
{
    public function index()
    {
        $items = Gallery::latest()->get();

        return GalleryResource::collection($items)->additional([
            'success' => true,
        ]);
    }
}
