@extends('gym.layouts.admin')

@section('title', 'ویرایش پکیج')

@section('header', 'ویرایش پکیج')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.packages.index') }}" class="p-2 rounded-lg hover:bg-gray-700 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">ویرایش پکیج: {{ $package->name }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.packages.update', $package) }}">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Info --}}
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">اطلاعات پایه</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">نام پکیج <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $package->name) }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
                            @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">توضیحات</label>
                            <textarea name="description" rows="3" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">{{ old('description', $package->description) }}</textarea>
                            @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">قیمت و مدت</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">قیمت (تومان) <span class="text-red-500">*</span></label>
                            <input type="number" name="price" value="{{ old('price', $package->price) }}" required min="0" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('price')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">مدت (روز) <span class="text-red-500">*</span></label>
                            <input type="number" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}" required min="1" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('duration_days')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">تنظیمات</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-600 rounded bg-gray-900">
                            <span class="text-sm font-medium text-gray-300">فعال</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $package->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-600 rounded bg-gray-900">
                            <span class="text-sm font-medium text-gray-300">ویژه</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="featured" value="1" {{ old('featured', $package->featured) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-600 rounded bg-gray-900">
                            <span class="text-sm font-medium text-gray-300">ستاره‌دار</span>
                        </label>
                    </div>
                </div>

                <div class="rounded-xl bg-gray-800 border border-gray-700 p-6">
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                            ذخیره تغییرات
                        </button>
                        <a href="{{ route('admin.packages.index') }}" class="w-full rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition text-center">
                            انصراف
                        </a>
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="rounded-xl bg-gray-800 border border-red-500/30 p-6">
                    <h3 class="text-sm font-semibold text-red-400 mb-2">منطقه خطر</h3>
                    <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('آیا از حذف این پکیج اطمینان دارید؟ تمام اشتراک‌های مرتبط تحت تأثیر قرار خواهند گرفت.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">
                            حذف پکیج
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
