<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageContentRequest;
use App\Http\Requests\UpdatePageContentRequest;
use App\Models\PageContent;
use Illuminate\Http\Request;

class AdminPageContentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', PageContent::class);

        $pages = PageContent::query()
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%")
                ->orWhere('slug', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $s) => $q->where('is_published', $s))
            ->latest()
            ->paginate(20);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $this->authorize('create', PageContent::class);

        return view('admin.pages.create');
    }

    public function store(StorePageContentRequest $request)
    {
        $this->authorize('create', PageContent::class);

        $page = PageContent::create($request->validated());

        return redirect()->route('admin.pages.edit', $page)
            ->with('success', 'Page created successfully.');
    }

    public function show(PageContent $page)
    {
        $this->authorize('view', $page);

        return view('admin.pages.show', compact('page'));
    }

    public function edit(PageContent $page)
    {
        $this->authorize('update', $page);

        return view('admin.pages.edit', compact('page'));
    }

    public function update(UpdatePageContentRequest $request, PageContent $page)
    {
        $this->authorize('update', $page);

        $page->update($request->validated());

        return redirect()->route('admin.pages.show', $page)
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(PageContent $page)
    {
        $this->authorize('delete', $page);

        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page deleted successfully.');
    }
}
