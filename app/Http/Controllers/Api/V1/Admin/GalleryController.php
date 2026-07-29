<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $items = Gallery::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'details' => 'nullable|string',
            'gradient' => 'nullable|string',
            'link' => 'nullable|string',
            'category_slug' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/gallery'), $filename);
            $imagePath = 'images/gallery/' . $filename;
        }

        $validated['image'] = $imagePath;

        $item = Gallery::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Gallery item created successfully.',
            'data' => $item,
        ], 201);
    }

    public function destroy($id)
    {
        $item = Gallery::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Gallery item not found.',
            ], 404);
        }

        if ($item->image && File::exists(public_path($item->image))) {
            File::delete(public_path($item->image));
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gallery item deleted successfully.',
        ]);
    }
}
