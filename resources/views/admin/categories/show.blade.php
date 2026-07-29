@extends('gym.layouts.admin')

@section('title', 'جزئیات دسته‌بندی')

@section('header', 'جزئیات دسته‌بندی')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $category->name }}</h1>
            <p class="text-sm text-gray-400 mt-1">مشاهده جزئیات دسته‌بندی</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                ویرایش
            </a>
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟')" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    حذف
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <span class="text-sm font-medium text-gray-400">عنوان</span>
                <p class="mt-1 text-white font-semibold">{{ $category->name }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">نامک ( Slug )</span>
                <p class="mt-1 text-white font-mono text-sm">{{ $category->slug }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">دسته والد</span>
                <div class="mt-1">
                    @if($category->parent)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-400">{{ $category->parent->name }}</span>
                    @else
                        <span class="text-gray-500 text-sm">ندارد (ریشه)</span>
                    @endif
                </div>
            </div>
        </div>
        @if($category->description)
            <div class="mt-4 pt-4 border-t border-gray-700">
                <span class="text-sm font-medium text-gray-400">توضیحات</span>
                <p class="mt-1 text-white text-sm">{{ $category->description }}</p>
            </div>
        @endif
    </div>

    {{-- Videos in this category --}}
    @if(isset($category->videos) && $category->videos->count() > 0)
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-700">
                <h2 class="text-lg font-bold text-white">ویدیوهای این دسته‌بندی</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">عنوان</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">بازدید</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($category->videos as $index => $video)
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-white font-medium">{{ $video->title }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-500/10 text-blue-400">{{ number_format($video->views ?? 0) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
