<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserPhotoResource;
use App\Models\UserPhoto;
use Illuminate\Http\Request;

class GymPhotoController extends Controller
{
    public function index()
    {
        $photos = UserPhoto::forUser(auth()->id())
            ->whereNotNull('uploaded_at')
            ->orderByDesc('taken_at')
            ->get();

        return UserPhotoResource::collection($photos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:10240',
            'type' => 'nullable|string|max:50',
            'taken_at' => 'nullable|date',
            'consent' => 'accepted',
        ]);

        $path = $request->file('photo')->store('photos/' . auth()->id(), 'public');

        $photo = UserPhoto::create([
            'user_id' => auth()->id(),
            'tenant_id' => $request->user()->tenant->first()?->id,
            'type' => $request->type ?? 'progress',
            'uploaded_at' => now(),
            'taken_at' => $request->taken_at,
            'storage_path' => $path,
            'file_size' => $request->file('photo')->getSize(),
            'mime_type' => $request->file('photo')->getMimeType(),
            'consent_at' => now(),
        ]);

        return new UserPhotoResource($photo);
    }
}
