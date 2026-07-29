@extends('gym.layouts.admin')

@section('title', 'ویرایش ویدیو')

@section('header', 'ویرایش ویدیو')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.videos.index') }}" class="p-2 rounded-lg hover:bg-gray-100 transition">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">ویرایش ویدیو: {{ $video->title }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.videos.update', $video) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Info --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">اطلاعات پایه</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">عنوان <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $video->title) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                            @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">توضیحات</label>
                            <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">{{ old('description', $video->description) }}</textarea>
                            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Files --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">فایل‌ها</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @if($video->thumbnail_path)
                            <div>
                                <p class="text-sm font-medium text-gray-700 mb-2">تصویر کاور فعلی</p>
                                <img src="{{ asset('uploads/' . $video->thumbnail_path) }}" class="h-32 rounded-lg object-cover" alt="">
                            </div>
                        @endif
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">فایل ویدیوی جدید</label>
                            <input type="file" name="video_file" accept="video/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 file:ml-3 file:rounded-lg file:border-0 file:bg-red-50 file:text-red-700 file:px-4 file:py-1.5 file:text-sm file:font-semibold hover:file:bg-red-100">
                            <p class="mt-1 text-xs text-gray-500">خالی بگذارید تا فایل فعلی حفظ شود.</p>
                            @error('video_file')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تصویر کاور جدید</label>
                            <p class="text-xs text-gray-400 mb-1">فرمت پیشنهادی: JPG یا PNG، حداکثر ۲ مگابایت</p>
                            <input type="file" name="thumbnail" accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 file:ml-3 file:rounded-lg file:border-0 file:bg-red-50 file:text-red-700 file:px-4 file:py-1.5 file:text-sm file:font-semibold hover:file:bg-red-100">
                            @error('thumbnail')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Categories --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">دسته‌بندی‌ها</h2>
                    </div>
                    <div class="p-6 space-y-2 max-h-48 overflow-y-auto">
                        @foreach($categories as $category)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" {{ $video->categories->contains($category->id) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <span class="text-sm text-gray-700">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Tags --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">برچسب‌ها</h2>
                    </div>
                    <div class="p-6 space-y-2 max-h-48 overflow-y-auto">
                        @foreach($tags as $tag)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" {{ $video->tags->contains($tag->id) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <span class="text-sm text-gray-700">{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Packages --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">پکیج‌ها</h2>
                    </div>
                    <div class="p-6 space-y-2 max-h-48 overflow-y-auto">
                        @foreach($packages as $package)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="package_ids[]" value="{{ $package->id }}" {{ $video->packages->contains($package->id) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <span class="text-sm text-gray-700">{{ $package->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="border-t border-gray-100 px-6 py-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">شماره قسمت</label>
                        <input type="number" name="episode_number" value="{{ old('episode_number', $video->packages->first()?->pivot->episode_number) }}" min="1" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr" placeholder="مثلاً ۱">
                        <p class="mt-1 text-xs text-gray-400">شماره قسمت در پکیج (اختیاری)</p>
                        @error('episode_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Submit --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 p-6">
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                            ذخیره تغییرات
                        </button>
                        <a href="{{ route('admin.videos.index') }}" class="w-full rounded-lg bg-gray-100 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition text-center">
                            انصراف
                        </a>
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-red-200 p-6">
                    <h3 class="text-sm font-semibold text-red-700 mb-2">منطقه خطر</h3>
                    <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('آیا از حذف این ویدیو اطمینان دارید؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">
                            حذف ویدیو
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
