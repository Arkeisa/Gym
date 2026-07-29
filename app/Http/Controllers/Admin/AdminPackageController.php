<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePackageRequest;
use App\Http\Requests\Admin\UpdatePackageRequest;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        return view('gym.admin.packages.create');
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

        $package = Package::create($data);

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

        return view('gym.admin.packages.edit', compact('package'));
    }

    public function update(UpdatePackageRequest $request, Package $package)
    {
        $this->authorize('update', $package);

        $data = $request->validated();
        $oldThumbnail = $package->thumbnail_path;
        $oldBanner = $package->banner_path;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('packages/thumbnails', 'public');
        }

        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')->store('packages/banners', 'public');
        }

        unset($data['thumbnail'], $data['banner']);

        $package->update($data);

        if (isset($data['thumbnail_path']) && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }
        if (isset($data['banner_path']) && $oldBanner) {
            Storage::disk('public')->delete($oldBanner);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'پکیج با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Package $package)
    {
        $this->authorize('delete', $package);

        if ($package->thumbnail_path) {
            Storage::disk('public')->delete($package->thumbnail_path);
        }
        if ($package->banner_path) {
            Storage::disk('public')->delete($package->banner_path);
        }

        $package->delete();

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
