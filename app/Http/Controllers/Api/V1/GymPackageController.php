<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;

class GymPackageController extends Controller
{
    public function index()
    {
        $packages = Package::active()->ordered()->withCount('videos')->get();
        return PackageResource::collection($packages);
    }

    public function show($slug)
    {
        $package = Package::where('slug', $slug)->active()
            ->withCount('videos')
            ->with(['videos' => function ($q) {
                $q->published()->limit(10);
            }])
            ->firstOrFail();

        return new PackageResource($package);
    }
}
