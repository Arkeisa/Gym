<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePackageRequest;
use App\Http\Requests\Admin\UpdatePackageRequest;
use App\Models\Package;
use App\Models\VideoCategory;
use App\Services\MediaDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminPackageController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Package::class);

        $packages = Package::query()
            ->withCount('subscriptions')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->featured, fn ($q) => $q->where('featured', true))
            ->when($request->active !== null, fn ($q) => $q->where('is_active', $request->boolean('active')))
            ->latest()
            ->paginate(15);

        return view('gym.admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $this->authorize('create', Package::class);

        $categories = VideoCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('gym.admin.packages.create', compact('categories'));
    }

    public function store(StorePackageRequest $request)
    {
        $this->authorize('create', Package::class);

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('packages/thumbnails', 'public');
        }

        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')->store('packages/banners', 'public');
        }

        unset($data['thumbnail'], $data['banner']);

        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $package = Package::create($data);

        if (!empty($categoryIds)) {
            $package->categories()->sync($categoryIds);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'پکیج با موفقیت ایجاد شد.');
    }

    public function show(Package $package)
    {
        $this->authorize('view', $package);

        $package->loadCount('subscriptions');

        return view('gym.admin.packages.edit', compact('package'));
    }

    public function edit(Package $package)
    {
        $this->authorize('update', $package);

        $categories = VideoCategory::where('is_active', true)->orderBy('sort_order')->get();
        $packageCategoryIds = $package->categories()->pluck('video_categories.id')->toArray();

        return view('gym.admin.packages.edit', compact('package', 'categories', 'packageCategoryIds'));
    }

    public function update(UpdatePackageRequest $request, Package $package)
    {
        $this->authorize('update', $package);

        $data = $request->validated();
        $oldThumbnail = $package->thumbnail_path;
        $oldBanner = $package->banner_path;

        DB::beginTransaction();
        try {
            if ($request->hasFile('thumbnail')) {
                $data['thumbnail_path'] = $request->file('thumbnail')->store('packages/thumbnails', 'public');
            }

            if ($request->hasFile('banner')) {
                $data['banner_path'] = $request->file('banner')->store('packages/banners', 'public');
            }

            unset($data['thumbnail'], $data['banner']);

            if (array_key_exists('category_ids', $data)) {
                $categoryIds = $data['category_ids'] ?? [];
                unset($data['category_ids']);
                $package->categories()->sync($categoryIds);
            } else {
                unset($data['category_ids']);
            }

            $package->update($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Package update failed', ['package_id' => $package->id, 'error' => $e->getMessage()]);
            return back()->withInput()->withErrors(['update' => 'خطا در به‌روزرسانی پکیج.']);
        }

        $deletionService = app(MediaDeletionService::class);
        if (isset($data['thumbnail_path']) && $oldThumbnail) {
            $deletionService->deletePublicFile($oldThumbnail);
        }
        if (isset($data['banner_path']) && $oldBanner) {
            $deletionService->deletePublicFile($oldBanner);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'پکیج با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Package $package)
    {
        $this->authorize('delete', $package);

        $package->categories()->detach();
        $package->videos()->detach();
        $package->delete();

        Log::info('Package deleted', ['admin_id' => auth()->id(), 'package_id' => $package->id]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'پکیج با موفقیت حذف شد.');
    }

    public function toggleFeatured(Package $package)
    {
        $this->authorize('update', $package);

        $data = ['featured' => !$package->featured];
        if ($package->featured) {
            $data['homepage_order'] = null;
        }

        $package->update($data);

        return back()->with('success', 'وضعیت ویژه تغییر کرد.');
    }

    public function toggleActive(Package $package)
    {
        $this->authorize('update', $package);

        $package->update(['is_active' => !$package->is_active]);

        return back()->with('success', 'وضعیت فعال تغییر کرد.');
    }
}
