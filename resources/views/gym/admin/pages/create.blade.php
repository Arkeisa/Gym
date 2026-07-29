@extends('gym.layouts.admin')

@section('title', isset($page) ? 'Edit Page: ' . $page->title : 'Create Page')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.pages.index') }}" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700/50 hover:text-gray-300 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">{{ isset($page) ? 'Edit Page' : 'Create Page' }}</h1>
    </div>

    <form action="{{ isset($page) ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST"
        x-data="{ slug: '{{ old('slug', $page->slug ?? '') }}', content: '{{ addslashes(old('content', $page->content ?? '')) }}' }">
        @csrf
        @if(isset($page)) @method('PUT') @endif

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Page Content</h2>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-300">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $page->title ?? '') }}" required
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none"
                        @input="slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-300">Slug</label>
                    <input type="text" name="slug" id="slug" x-model="slug" value="{{ old('slug', $page->slug ?? '') }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-300">Content</label>
                    <textarea name="content" id="content" rows="12" x-model="content"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono text-sm">{{ old('content', $page->content ?? '') }}</textarea>
                    @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="page_type" class="block text-sm font-medium text-gray-300">Page Type</label>
                    <select name="page_type" id="page_type"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="page" {{ old('page_type', $page->page_type ?? 'page') === 'page' ? 'selected' : '' }}>Page</option>
                        <option value="blog" {{ old('page_type', $page->page_type ?? '') === 'blog' ? 'selected' : '' }}>Blog</option>
                        <option value="landing" {{ old('page_type', $page->page_type ?? '') === 'landing' ? 'selected' : '' }}>Landing</option>
                        <option value="legal" {{ old('page_type', $page->page_type ?? '') === 'legal' ? 'selected' : '' }}>Legal</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">SEO</h2>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="meta_title" class="block text-sm font-medium text-gray-300">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $page->meta_title ?? '') }}" maxlength="60"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <p class="mt-1 text-xs text-gray-400">Recommended: 50-60 characters</p>
                    @error('meta_title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="meta_description" class="block text-sm font-medium text-gray-300">Meta Description</label>
                    <textarea name="meta_description" id="meta_description" rows="3" maxlength="160"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-gray-400">Recommended: 150-160 characters</p>
                    @error('meta_description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Settings</h2>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">Published</p>
                        <p class="text-xs text-gray-400">Make this page visible to the public</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $page->is_published ?? true) ? 'checked' : '' }} class="peer sr-only">
                        <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-indigo-600 peer-checked:after:translate-x-full"></div>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.pages.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition">Cancel</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">{{ isset($page) ? 'Update Page' : 'Create Page' }}</button>
        </div>
    </form>
</div>
@endsection
