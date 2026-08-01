<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\VideoCategory;
use App\Services\MediaDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $this->authorize('viewAny', VideoCategory::class);

        $categories = VideoCategory::withCount(['videos', 'packages'])
            ->orderBy('sort_order')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorize('create', VideoCategory::class);

        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->authorize('create', VideoCategory::class);

        $category = VideoCategory::create($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    public function show(VideoCategory $category)
    {
        $this->authorize('view', $category);

        $category->load(['videos']);

        return view('admin.categories.show', compact('category'));
    }

    public function edit(VideoCategory $category)
    {
        $this->authorize('update', $category);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, VideoCategory $category)
    {
        $this->authorize('update', $category);

        $category->update($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(VideoCategory $category)
    {
        $this->authorize('delete', $category);

        $category->videos()->detach();
        $category->packages()->detach();
        $category->delete();

        Log::info('Category deleted', ['category_id' => $category->id, 'name' => $category->name]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }

    public function toggleActive(VideoCategory $category)
    {
        $this->authorize('update', $category);

        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'وضعیت فعال دسته‌بندی تغییر کرد.');
    }

    public function reorder(Request $request)
    {
        $this->authorize('update', VideoCategory::class);

        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:video_categories,id',
        ]);

        foreach ($request->input('order') as $index => $id) {
            VideoCategory::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['message' => 'دسته‌بندی‌ها با موفقیت مرتب‌سازی شدند.']);
    }
}
