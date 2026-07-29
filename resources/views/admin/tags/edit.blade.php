@extends('gym.layouts.admin')

@section('title', 'ویرایش برچسب')

@section('header', 'ویرایش برچسب')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">ویرایش: {{ $tag->name }}</h1>
            <p class="text-sm text-gray-400 mt-1">ویرایش اطلاعات برچسب</p>
        </div>
        <a href="{{ route('admin.tags.show', $tag) }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">عنوان</label>
                        <input type="text" name="name" value="{{ old('name', $tag->name) }}" required class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="نام برچسب...">
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">نامک ( Slug )</label>
                        <input type="text" name="slug" value="{{ old('slug', $tag->slug) }}" required class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="my-tag-slug">
                        @error('slug')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('admin.tags.show', $tag) }}" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">انصراف</a>
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">بروزرسانی</button>
            </div>
        </form>
    </div>
</div>
@endsection
