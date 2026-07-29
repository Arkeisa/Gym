@extends('gym.layouts.admin')

@section('title', 'افزودن دسته‌بندی')

@section('header', 'افزودن دسته‌بندی جدید')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.categories.index') }}" class="p-2 rounded-lg hover:bg-gray-700 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">افزودن دسته‌بندی جدید</h1>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">اطلاعات دسته‌بندی</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">نام <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="نام دسته‌بندی">
                            @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">slug</label>
                            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr" placeholder="auto-generated">
                            @error('slug')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">توضیحات</label>
                            <textarea name="description" rows="3" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">{{ old('description') }}</textarea>
                            @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">تنظیمات</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">دسته والد</label>
                            <select name="parent_id" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
                                <option value="">بدون والد (دسته اصلی)</option>
                                @foreach($parentCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('parent_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('parent_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">ترتیب نمایش</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('sort_order')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-600 rounded bg-gray-900">
                            <span class="text-sm font-medium text-gray-300">فعال</span>
                        </label>
                    </div>
                </div>

                <div class="rounded-xl bg-gray-800 border border-gray-700 p-6">
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                            ایجاد دسته‌بندی
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="w-full rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition text-center">
                            انصراف
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
