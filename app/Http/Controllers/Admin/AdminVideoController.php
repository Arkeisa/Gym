<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVideoRequest;
use App\Http\Requests\Admin\UpdateVideoRequest;
use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminVideoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Video::class);

        $videos = Video::query()
            ->with(['categories', 'packages'])
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->category_id, fn ($q, $id) => $q->whereHas('categories', fn ($cq) => $cq->where('video_categories.id', $id)))
            ->when($request->package_id, fn ($q, $id) => $q->whereHas('packages', fn ($pq) => $pq->where('packages.id', $id)))
            ->when($request->published !== null, fn ($q) => $q->where('publication_status', $request->boolean('published') ? 'published' : 'draft'))
            ->when($request->processing_status, fn ($q, $s) => $q->where('processing_status', $s))
            ->latest()
            ->paginate(20);

        return view('gym.admin.videos.index', compact('videos'));
    }

    public function create()
    {
        $this->authorize('create', Video::class);

        $categories = VideoCategory::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();

        return view('gym.admin.videos.create', compact('categories', 'packages'));
    }

    public function store(StoreVideoRequest $request)
    {
        $this->authorize('create', Video::class);

        $data = $request->validated();

        if ($request->hasFile('video_file')) {
            $data['source_video_path'] = $request->file('video_file')->store('videos', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        unset($data['video_file'], $data['thumbnail']);

        $video = Video::create($data);

        $video->categories()->sync($request->input('category_ids', []));
        $this->syncPackagesWithEpisode($video, $request);

        \App\Jobs\ProcessVideo::dispatch($video->id);

        Log::info('Video created', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'title' => $video->title]);

        return redirect()->route('admin.videos.index')
            ->with('success', 'ویدیو با موفقیت آپلود شد.');
    }

    public function show(Video $video)
    {
        $this->authorize('view', $video);

        $video->load(['categories', 'packages']);

        return view('gym.admin.videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        $this->authorize('update', $video);

        $video->load(['categories', 'packages']);

        $categories = VideoCategory::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();

        return view('gym.admin.videos.edit', compact('video', 'categories', 'packages'));
    }

    public function update(UpdateVideoRequest $request, Video $video)
    {
        $this->authorize('update', $video);

        Log::info('Video update started', ['admin_id' => auth()->id(), 'video_id' => $video->id]);

        $data = $request->validated();

        $oldSourcePath = $video->source_video_path;
        $oldThumbnailPath = $video->thumbnail_path;
        $oldIsFreePreview = $video->is_free_preview;
        $oldPreviewDuration = $video->preview_duration_seconds;

        $needsReprocessing = false;

        try {
            if ($request->hasFile('video_file')) {
                $data['source_video_path'] = $request->file('video_file')->store('videos', 'public');
                $needsReprocessing = true;
            }

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            unset($data['video_file'], $data['thumbnail']);

            $previewJustEnabled = !$oldIsFreePreview && ($data['is_free_preview'] ?? false);
            $durationChanged = isset($data['preview_duration_seconds']) && (int) $data['preview_duration_seconds'] !== (int) $oldPreviewDuration;

            if ($previewJustEnabled || $durationChanged) {
                $needsReprocessing = true;
            }

            $previewNowDisabled = $oldIsFreePreview && isset($data['is_free_preview']) && !$data['is_free_preview'];

            $video->update($data);

            if ($previewNowDisabled && $video->preview_video_path) {
                Storage::disk('public')->delete($video->preview_video_path);
                $video->update(['preview_video_path' => null]);
            }

            $video->categories()->sync($request->input('category_ids', []));
            $this->syncPackagesWithEpisode($video, $request);

            if ($needsReprocessing) {
                if (!in_array($video->processing_status, [Video::PROCESSING_PROCESSING, Video::PROCESSING_COMPLETED])) {
                    $video->update(['processing_status' => Video::PROCESSING_PENDING]);
                }
                \App\Jobs\ProcessVideo::dispatch($video->id);
            }

            if ($request->hasFile('video_file') && $oldSourcePath) {
                Storage::disk('public')->delete($oldSourcePath);
            }

            if ($request->hasFile('thumbnail') && $oldThumbnailPath) {
                Storage::disk('public')->delete($oldThumbnailPath);
            }

            Log::info('Video updated', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'needs_reprocessing' => $needsReprocessing]);

            return redirect()->route('admin.videos.index')
                ->with('success', 'ویدیو با موفقیت به‌روزرسانی شد.');
        } catch (\Exception $e) {
            if (isset($data['source_video_path']) && $data['source_video_path'] !== $oldSourcePath) {
                Storage::disk('public')->delete($data['source_video_path']);
            }
            if (isset($data['thumbnail_path']) && $data['thumbnail_path'] !== $oldThumbnailPath) {
                Storage::disk('public')->delete($data['thumbnail_path']);
            }

            Log::error('Video update failed', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['update' => 'خطا در به‌روزرسانی ویدیو. لطفاً دوباره تلاش کنید.']);
        }
    }

    public function destroy(Video $video)
    {
        $this->authorize('delete', $video);

        if ($video->source_video_path) {
            Storage::disk('public')->delete($video->source_video_path);
        }
        if ($video->preview_video_path) {
            Storage::disk('public')->delete($video->preview_video_path);
        }
        if ($video->thumbnail_path) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        $video->delete();

        Log::info('Video deleted', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'title' => $video->title]);

        return redirect()->route('admin.videos.index')
            ->with('success', 'ویدیو با موفقیت حذف شد.');
    }

    public function togglePublished(Video $video)
    {
        $this->authorize('update', $video);

        $newStatus = $video->publication_status === Video::PUBLICATION_PUBLISHED
            ? Video::PUBLICATION_DRAFT
            : Video::PUBLICATION_PUBLISHED;

        $video->update([
            'publication_status' => $newStatus,
            'published_at' => $newStatus === Video::PUBLICATION_PUBLISHED ? now() : null,
        ]);

        Log::info('Video publication toggled', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'new_status' => $newStatus]);

        return back()->with('success', 'وضعیت انتشار تغییر کرد.');
    }

    public function processingStatus(Request $request)
    {
        $this->authorize('viewAny', Video::class);

        $videoIds = $request->input('video_ids');

        $videos = Video::query()
            ->select('id', 'processing_status', 'thumbnail_path', 'updated_at')
            ->when($videoIds, fn ($q, $ids) => $q->whereIn('id', (array) $ids))
            ->latest('updated_at')
            ->limit(50)
            ->get();

        return response()->json([
            'videos' => $videos->map(fn ($v) => [
                'id' => $v->id,
                'processing_status' => $v->processing_status,
                'cover_url' => $v->thumbnail_path ? asset('uploads/' . $v->thumbnail_path) : null,
                'updated_at' => $v->updated_at->toIso8601String(),
            ]),
        ]);
    }

    public function triggerProcessing(Video $video)
    {
        $this->authorize('update', $video);

        if (in_array($video->processing_status, [Video::PROCESSING_PROCESSING, Video::PROCESSING_COMPLETED])) {
            return back()->with('error', 'این ویدیو در حال پردازش است یا قبلاً پردازش شده.');
        }

        $video->update(['processing_status' => Video::PROCESSING_PENDING]);

        \App\Jobs\ProcessVideo::dispatch($video->id);

        return back()->with('success', 'پردازش ویدیو در صف قرار گرفت.');
    }

    public function retryProcessing(Video $video)
    {
        $this->authorize('update', $video);

        if ($video->processing_status !== Video::PROCESSING_FAILED) {
            return back()->with('error', 'تنها ویدیوهای با وضعیت "ناموفق" قابل ارسال مجدد هستند.');
        }

        $video->update(['processing_status' => Video::PROCESSING_PENDING]);

        \App\Jobs\ProcessVideo::dispatch($video->id);

        Log::info('Video retry processing', ['admin_id' => auth()->id(), 'video_id' => $video->id]);

        return back()->with('success', 'پردازش مجدد ویدیو در صف قرار گرفت.');
    }

    private function syncPackagesWithEpisode(Video $video, Request $request): void
    {
        $packageIds = $request->input('package_ids', []);
        $episodeNumber = $request->input('episode_number');
        $syncData = [];

        foreach ($packageIds as $packageId) {
            $syncData[$packageId] = ['episode_number' => $episodeNumber];
        }

        $video->packages()->sync($syncData);
    }

}
