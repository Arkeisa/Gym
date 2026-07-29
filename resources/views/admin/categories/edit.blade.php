@extends('gym.layouts.admin')

@section('title', 'ویرایش دسته‌بندی')

@section('header', 'ویرایش دسته‌بندی')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">ویرایش: {{ $category->name }}</h1>
            <p class="text-sm text-gray-400 mt-1">ویرایش اطلاعات دسته‌بندی</p>
        </div>
        <a href="{{ route('admin.categories.show', $category) }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">عنوان</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="عنوان دسته‌بندی...">
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">نامک ( Slug )</label>
                        <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="my-category-slug">
                        @error('slug')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">توضیحات</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="توضیحات دسته‌بندی...">{{ old('description', $category->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">دسته والد</label>
                    <select name="parent_id" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="">بدون والد (ریشه)</option>
                        @foreach($parentCategories as $parent)
                            @if($parent->id !== $category->id)
                                <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('parent_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('admin.categories.show', $category) }}" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">انصراف</a>
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">بروزرسانی</button>
            </div>
        </form>
    </div>
</div>
@endsection
