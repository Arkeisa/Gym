@extends('gym.layouts.admin')

@section('title', 'تنظیمات پوسته')

@section('header', 'پوسته')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">تنظیمات پوسته</h1>
            <p class="text-sm text-gray-400 mt-1">تنظیمات ظاهر و نمای سایت</p>
        </div>
        <form method="POST" action="{{ route('admin.theme.clearCache') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-500/10 px-4 py-2.5 text-sm font-semibold text-red-400 hover:bg-red-500/20 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                پاک کردن کش
            </button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.theme.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Colors --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">رنگ‌ها</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">رنگ اصلی</label>
                    <div class="flex gap-2">
                        <input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#d97706' }}" class="h-10 w-14 rounded-lg border border-gray-600 cursor-pointer">
                        <input type="text" value="{{ $settings['primary_color'] ?? '#d97706' }}" class="flex-1 rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" readonly>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">رنگ فرعی</label>
                    <div class="flex gap-2">
                        <input type="color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#f59e0b' }}" class="h-10 w-14 rounded-lg border border-gray-600 cursor-pointer">
                        <input type="text" value="{{ $settings['secondary_color'] ?? '#f59e0b' }}" class="flex-1 rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" readonly>
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <input type="checkbox" name="dark_mode" value="1" id="dark_mode" {{ ($settings['dark_mode'] ?? false) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-600 text-red-600 focus:ring-red-500">
                    <label for="dark_mode" class="text-sm font-medium text-gray-300">حالت تاریک</label>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">محتوا</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">عنوان هیرو</label>
                    <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" placeholder="عنوان اصلی صفحه..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">زیرعنوان هیرو</label>
                    <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" placeholder="زیرعنوان صفحه..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">متن فوتر</label>
                    <textarea name="footer_text" rows="3" placeholder="متن فوتر سایت..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">{{ $settings['footer_text'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- File Uploads --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">تصاویر</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">لوگو</label>
                    <input type="file" name="logo" accept="image/*" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 file:ml-3 file:rounded-md file:border-0 file:bg-red-500/10 file:text-red-400 file:font-semibold file:text-xs file:px-3 file:py-1.5 hover:file:bg-red-500/20">
                    @if($settings['logo'] ?? null)
                        <p class="mt-2 text-xs text-gray-400">فایل فعلی: {{ basename($settings['logo']) }}</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">فاویکون</label>
                    <input type="file" name="favicon" accept="image/*" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 file:ml-3 file:rounded-md file:border-0 file:bg-red-500/10 file:text-red-400 file:font-semibold file:text-xs file:px-3 file:py-1.5 hover:file:bg-red-500/20">
                    @if($settings['favicon'] ?? null)
                        <p class="mt-2 text-xs text-gray-400">فایل فعلی: {{ basename($settings['favicon']) }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">ذخیره تغییرات</button>
        </div>
    </form>
</div>
@endsection
