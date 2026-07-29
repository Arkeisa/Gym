<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserPhoto;
use Illuminate\Http\Request;

class AdminPhotoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', UserPhoto::class);

        $photos = UserPhoto::query()
            ->with(['user', 'package'])
            ->when($request->search, function ($q, $s) {
                $q->whereHas('user', function ($uq) use ($s) {
                    $uq->where('name', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%")
                        ->orWhere('athlete_name', 'like', "%{$s}%");
                });
            })
            ->when($request->review_status, function ($q, $s) {
                $q->where('review_status', $s);
            })
            ->latest('taken_at')
            ->paginate(20);

        return view('admin.photos.index', compact('photos'));
    }

    public function show(UserPhoto $photo)
    {
        $this->authorize('view', $photo);

        $photo->load(['user', 'package', 'reviewer']);

        return view('admin.photos.show', compact('photo'));
    }

    public function review(Request $request, UserPhoto $photo)
    {
        $this->authorize('view', $photo);

        $validated = $request->validate([
            'action' => 'required|in:accept,reject',
            'review_note' => 'nullable|string|max:1000',
        ]);

        $photo->update([
            'review_status' => $validated['action'] === 'accept' ? 'accepted' : 'rejected',
            'review_note' => $validated['review_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', $validated['action'] === 'accept' ? 'عکس تایید شد.' : 'عکس رد شد.');
    }
}
