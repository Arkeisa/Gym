<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessVideo;
use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VideoUploadController extends Controller
{
    protected string $chunkDisk = 'local';

    protected string $chunkDir = 'chunks';

    protected int $maxBytes;

    protected int $chunkBytes;

    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->maxBytes = config('media.upload_max_bytes', 1073741824);
        $this->chunkBytes = config('media.chunk_bytes', 10485760);
    }

    public function startSession(Request $request)
    {
        $this->authorize('create', Video::class);

        $data = $request->validate([
            'filename' => 'required|string|max:255',
            'file_size' => 'required|integer|min:1|max:' . $this->maxBytes,
            'mime_type' => 'nullable|string|max:100',
            'total_chunks' => 'required|integer|min:1|max:10000',
        ]);

        $sessionId = (string) Str::uuid();

        $sessionData = [
            'session_id' => $sessionId,
            'filename' => $data['filename'],
            'file_size' => $data['file_size'],
            'mime_type' => $data['mime_type'] ?? 'video/mp4',
            'total_chunks' => $data['total_chunks'],
            'received_chunks' => [],
            'created_at' => now(),
        ];

        Cache::put('upload_session:' . $sessionId, $sessionData, now()->addHours(2));

        Log::info('Upload session started', ['session_id' => $sessionId, 'filename' => $data['filename'], 'size' => $data['file_size']]);

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'chunk_size' => $this->chunkBytes,
            'total_chunks' => $data['total_chunks'],
        ]);
    }

    public function uploadChunk(Request $request, string $sessionId)
    {
        $sessionData = Cache::get('upload_session:' . $sessionId);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Upload session not found or expired.'], 404);
        }

        $data = $request->validate([
            'chunk_index' => 'required|integer|min:0',
            'chunk' => 'required|file|max:' . ($this->chunkBytes / 1024 + 1024),
        ]);

        $chunkIndex = $data['chunk_index'];

        if (in_array($chunkIndex, $sessionData['received_chunks'])) {
            return response()->json([
                'success' => true,
                'session_id' => $sessionId,
                'chunk_index' => $chunkIndex,
                'message' => 'Chunk already received',
            ]);
        }

        $chunkDir = $this->chunkDir . '/' . $sessionId;
        Storage::disk($this->chunkDisk)->makeDirectory($chunkDir);

        $data['chunk']->storeAs($chunkDir, 'chunk_' . str_pad($chunkIndex, 6, '0', STR_PAD_LEFT), $this->chunkDisk);

        $sessionData['received_chunks'][] = $chunkIndex;
        sort($sessionData['received_chunks']);

        $sessionData['updated_at'] = now();

        Cache::put('upload_session:' . $sessionId, $sessionData, now()->addHours(2));

        $progress = count($sessionData['received_chunks']) / $sessionData['total_chunks'] * 100;

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'chunk_index' => $chunkIndex,
            'received_chunks' => count($sessionData['received_chunks']),
            'total_chunks' => $sessionData['total_chunks'],
            'progress' => round($progress, 2),
        ]);
    }

    public function sessionStatus(string $sessionId)
    {
        $sessionData = Cache::get('upload_session:' . $sessionId);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Upload session not found or expired.'], 404);
        }

        $progress = count($sessionData['received_chunks']) / $sessionData['total_chunks'] * 100;

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'filename' => $sessionData['filename'],
            'file_size' => $sessionData['file_size'],
            'total_chunks' => $sessionData['total_chunks'],
            'received_chunks' => count($sessionData['received_chunks']),
            'progress' => round($progress, 2),
        ]);
    }

    public function uploadCover(Request $request)
    {
        $this->authorize('create', Video::class);

        $data = $request->validate([
            'thumbnail' => 'required|file|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $path = $request->file('thumbnail')->store('thumbnails', 'public');

        Log::info('Cover uploaded', ['admin_id' => auth()->id(), 'path' => $path]);

        return response()->json([
            'success' => true,
            'path' => $path,
        ]);
    }

    public function completeSession(Request $request, string $sessionId)
    {
        $sessionData = Cache::get('upload_session:' . $sessionId);

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'Upload session not found or expired.'], 404);
        }

        $receivedCount = count($sessionData['received_chunks']);
        if ($receivedCount < $sessionData['total_chunks']) {
            return response()->json([
                'success' => false,
                'message' => 'Not all chunks received. Got ' . $receivedCount . '/' . $sessionData['total_chunks'],
            ], 400);
        }

        $chunkDir = $this->chunkDir . '/' . $sessionId;
        $ext = pathinfo($sessionData['filename'], PATHINFO_EXTENSION) ?: 'mp4';
        $finalFilename = 'videos/' . $sessionId . '.' . $ext;

        $finalPath = Storage::disk('media')->path($finalFilename);
        Storage::disk('media')->makeDirectory('videos');

        $handle = fopen($finalPath, 'wb');

        if (!$handle) {
            return response()->json(['success' => false, 'message' => 'Failed to create output file.'], 500);
        }

        try {
            for ($i = 0; $i < $sessionData['total_chunks']; $i++) {
                $chunkPath = Storage::disk($this->chunkDisk)->path(
                    $chunkDir . '/chunk_' . str_pad($i, 6, '0', STR_PAD_LEFT)
                );

                if (!file_exists($chunkPath)) {
                    throw new \RuntimeException('Missing chunk at index ' . $i);
                }

                $chunkData = file_get_contents($chunkPath);
                fwrite($handle, $chunkData);

                unlink($chunkPath);
            }
        } catch (\Exception $e) {
            fclose($handle);
            if (file_exists($finalPath)) {
                unlink($finalPath);
            }
            Storage::disk($this->chunkDisk)->deleteDirectory($chunkDir);
            Cache::forget('upload_session:' . $sessionId);

            Log::error('Chunk assembly failed', ['session_id' => $sessionId, 'error' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'File assembly failed: ' . $e->getMessage()], 500);
        }

        fclose($handle);

        Storage::disk($this->chunkDisk)->deleteDirectory($chunkDir);
        Cache::forget('upload_session:' . $sessionId);

        $videoData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:videos,slug',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'trainer_name' => 'nullable|string|max:255',
            'difficulty' => 'nullable|string|in:beginner,intermediate,advanced',
            'goal' => 'nullable|string|max:255',
            'equipment' => 'nullable|string|max:255',
            'comments_enabled' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:video_categories,id',
            'package_id' => [
                'nullable',
                'integer',
                Rule::exists('packages', 'id')
                    ->where('is_active', 1)
                    ->whereNull('deleted_at'),
            ],
            'episode_number' => 'nullable|integer|min:1',
            'thumbnail_path' => 'nullable|string|max:255',
        ]);

        if ($request->has('package_ids')) {
            return response()->json(['success' => false, 'message' => 'فرمت پکیج نامعتبر است.'], 422);
        }

        $isFree = $request->input('is_free') === '1';
        $isPackageOnly = $request->input('is_package_only') === '1';
        $packageId = $videoData['package_id'] ?? null;

        if ($isFree && $isPackageOnly) {
            return response()->json(['success' => false, 'message' => 'یک ویدیو نمی‌تواند همزمان رایگان و فقط-پکیجی باشد.'], 422);
        }

        $videoData['is_free'] = $isFree;
        $videoData['is_package_only'] = $isPackageOnly;

        if ($isFree) {
            $videoData['price'] = null;
            if (!empty($packageId)) {
                return response()->json(['success' => false, 'message' => 'ویدیوی رایگان نمی‌تواند به پکیج متصل باشد.'], 422);
            }
        } elseif ($isPackageOnly) {
            $videoData['price'] = null;
            if (empty($packageId)) {
                return response()->json(['success' => false, 'message' => 'برای ویدیوی فقط-پکیجی باید یک پکیج انتخاب کنید.'], 422);
            }
        } else {
            $videoData['price'] = normalizePrice($request->input('price'));
            if (!empty($packageId)) {
                return response()->json(['success' => false, 'message' => 'ویدیوی قابل خرید جداگانه نمی‌تواند به پکیج متصل باشد.'], 422);
            }
        }

        $videoData['source_video_path'] = $finalFilename;
        $videoData['processing_status'] = Video::PROCESSING_PENDING;
        $videoData['publication_status'] = $videoData['publication_status'] ?? Video::PUBLICATION_DRAFT;

        $videoData['uploader_id'] = auth()->id();

        $video = Video::create($videoData);

        if (isset($videoData['category_ids'])) {
            $video->categories()->sync($videoData['category_ids']);
        }

        if ($isPackageOnly && !empty($packageId)) {
            $video->packages()->sync([
                $packageId => ['episode_number' => $videoData['episode_number'] ?? null],
            ]);
        }

        ProcessVideo::dispatch($video->id);

        Log::info('Video created via chunked upload', ['admin_id' => auth()->id(), 'video_id' => $video->id, 'session_id' => $sessionId]);

        return response()->json([
            'success' => true,
            'video_id' => $video->id,
            'message' => 'Video uploaded and processing has been queued.',
        ]);
    }

    public function cancelSession(string $sessionId)
    {
        $sessionData = Cache::get('upload_session:' . $sessionId);

        if ($sessionData) {
            $chunkDir = $this->chunkDir . '/' . $sessionId;
            Storage::disk($this->chunkDisk)->deleteDirectory($chunkDir);
            Cache::forget('upload_session:' . $sessionId);
        }

        return response()->json(['success' => true, 'message' => 'Upload cancelled.']);
    }
}
