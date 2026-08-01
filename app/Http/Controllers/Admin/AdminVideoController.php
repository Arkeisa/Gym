<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVideoRequest;
use App\Http\Requests\Admin\UpdateVideoRequest;
use App\Jobs\ProcessVideo;
use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\Package;
use App\Services\MediaDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
            $data['source_video_path'] = $request->file('video_file')->store('videos', 'media');
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $data['uploader_id'] = auth()->id();

        unset($data['video_file'], $data['thumbnail'], $data['trainer_name']);

        if (!isset($data['is_free'])) {
            $data['is_free'] = false;
        }

        $data['is_package_only'] = filter_var($data['is_package_only'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($data['is_package_only']) {
            $data['price'] = null;
            $data['is_free'] = false;
        } elseif (!empty($data['is_free'])) {
            $data['price'] = null;
        }

        $video = Video::create($data);

        $video->categories()->sync($request->input('category_ids', []));
        $this->syncPackagesWithEpisode($video, $request, $data['is_package_only']);

        ProcessVideo::dispatch($video->id);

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

        $data = $request->validated();
        $oldSourcePath = $video->source_video_path;
        $oldThumbnailPath = $video->thumbnail_path;
        $hasNewVideo = $request->hasFile('video_file');
        $hasNewCover = $request->hasFile('thumbnail');

        DB::beginTransaction();
        try {
            if ($hasNewVideo) {
                $data['source_video_path'] = $request->file('video_file')->store('videos', 'media');
                $data['processing_status'] = Video::PROCESSING_PENDING;
                $data['duration_seconds'] = 0;
                $data['hls_master_path'] = null;
            }

            if ($hasNewCover) {
                $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            unset($data['video_file'], $data['thumbnail']);

            if (array_key_exists('is_free', $data)) {
                $isFree = filter_var($data['is_free'], FILTER_VALIDATE_BOOLEAN);
                $data['is_free'] = $isFree;
                if ($isFree) {
                    $data['price'] = null;
                    $data['is_package_only'] = false;
                }
            } else {
                unset($data['is_free']);
            }

            if (array_key_exists('is_package_only', $data)) {
                $isPackageOnly = filter_var($data['is_package_only'], FILTER_VALIDATE_BOOLEAN);
                $data['is_package_only'] = $isPackageOnly;
                if ($isPackageOnly) {
                    $data['price'] = null;
                    $data['is_free'] = false;
                }
            } else {
                unset($data['is_package_only']);
            }

            if (!array_key_exists('comments_enabled', $data)) {
                $data['comments_enabled'] = $video->comments_enabled;
            }

            unset($data['uploader_id'], $data['created_at']);

            $video->update($data);

            $video->categories()->sync($request->input('category_ids', []));

            $isPackageOnly = array_key_exists('is_package_only', $data)
                ? (bool) $data['is_package_only']
                : (array_key_exists('is_free', $data) ? false : (bool) $video->is_package_only);

            $this->syncPackagesWithEpisode($video, $request, $isPackageOnly);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            if ($hasNewVideo && isset($data['source_video_path']) && $data['source_video_path'] !== $oldSourcePath) {
                Storage::disk('media')->delete($data['source_video_path']);
            }
            if ($hasNewCover && isset($data['thumbnail_path']) && $data['thumbnail_path'] !== $oldThumbnailPath) {
                Storage::disk('public')->delete($data['thumbnail_path']);
            }
            Log::error('Video update failed', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'error' => $e->getMessage()]);
            return back()->withInput()->withErrors(['update' => 'خطا در به‌روزرسانی ویدیو. لطفاً دوباره تلاش کنید.']);
        }

        if ($hasNewVideo) {
            $deletionService = app(MediaDeletionService::class);
            if ($oldSourcePath) {
                $deletionService->deleteSourceFile($oldSourcePath);
            }
            $deletionService->deleteHlsForVideo($video->id);
            if ($video->hls_master_path && $oldSourcePath) {
                $deletionService->deleteMediaFile($video->hls_master_path);
            }
            ProcessVideo::dispatch($video->id);
        }

        if ($hasNewCover && $oldThumbnailPath) {
            app(MediaDeletionService::class)->deletePublicFile($oldThumbnailPath);
        }

        Log::info('Video updated', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'has_new_video' => $hasNewVideo]);

        return redirect()->route('admin.videos.index')
            ->with('success', 'ویدیو با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Video $video)
    {
        $this->authorize('delete', $video);

        $sourcePath = $video->source_video_path;
        $thumbnailPath = $video->thumbnail_path;
        $hlsMasterPath = $video->hls_master_path;
        $videoId = $video->id;

        DB::beginTransaction();
        try {
            $video->orderItems()->update(['video_id' => null]);
            $video->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Video deletion failed', ['video_id' => $videoId, 'error' => $e->getMessage()]);
            return back()->with('error', 'خطا در حذف ویدیو. لطفاً دوباره تلاش کنید.');
        }

        $deletionService = app(MediaDeletionService::class);
        if ($sourcePath) {
            $deletionService->deleteSourceFile($sourcePath);
        }
        if ($thumbnailPath) {
            $deletionService->deletePublicFile($thumbnailPath);
        }
        if ($hlsMasterPath) {
            $deletionService->deleteMediaFile($hlsMasterPath);
        }
        $deletionService->deleteHlsForVideo($videoId);

        Log::info('Video permanently deleted', ['admin_id' => auth()->id(), 'video_id' => $videoId]);

        return redirect()->route('admin.videos.index')
            ->with('success', 'ویدیو با موفقیت حذف شد.');
    }

    public function destroyCover(Video $video)
    {
        $this->authorize('update', $video);

        if (!$video->thumbnail_path) {
            return back()->with('error', 'این ویدیو کاور ندارد.');
        }

        $oldPath = $video->thumbnail_path;

        $video->update(['thumbnail_path' => null]);

        app(MediaDeletionService::class)->deletePublicFile($oldPath);

        Log::info('Video cover deleted', ['admin_id' => auth()->id(), 'video_id' => $video->id]);

        return back()->with('success', 'کاور ویدیو با موفقیت حذف شد.');
    }

    public function togglePublished(Video $video)
    {
        $this->authorize('update', $video);

        $newStatus = $video->publication_status === Video::PUBLICATION_PUBLISHED
            ? Video::PUBLICATION_DRAFT
            : Video::PUBLICATION_PUBLISHED;

        $video->update(['publication_status' => $newStatus]);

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

        ProcessVideo::dispatch($video->id);

        return back()->with('success', 'پردازش ویدیو در صف قرار گرفت.');
    }

    public function retryProcessing(Video $video)
    {
        $this->authorize('update', $video);

        if ($video->processing_status !== Video::PROCESSING_FAILED) {
            return back()->with('error', 'تنها ویدیوهای با وضعیت "ناموفق" قابل ارسال مجدد هستند.');
        }

        $video->update(['processing_status' => Video::PROCESSING_PENDING]);

        ProcessVideo::dispatch($video->id);

        Log::info('Video retry processing', ['admin_id' => auth()->id(), 'video_id' => $video->id]);

        return back()->with('success', 'پردازش مجدد ویدیو در صف قرار گرفت.');
    }

    private function syncPackagesWithEpisode(Video $video, Request $request, bool $isPackageOnly): void
    {
        if (!$isPackageOnly) {
            $video->packages()->detach();
            return;
        }

        $packageId = $request->input('package_id');
        if (!$packageId) {
            return;
        }

        $episodeNumber = $request->input('episode_number');

        $video->packages()->sync([
            $packageId => ['episode_number' => $episodeNumber],
        ]);
    }
}
