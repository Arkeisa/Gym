@extends('gym.layouts.admin')

@section('title', $page->title)

@section('header', $page->title)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $page->title }}</h1>
            <p class="text-sm text-gray-400 mt-1">مشاهده جزئیات صفحه</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.pages.edit', $page) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                ویرایش
            </a>
            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('آیا از حذف این صفحه اطمینان دارید؟')" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    حذف
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 mb-6">
            <div>
                <span class="text-sm font-medium text-gray-400">عنوان</span>
                <p class="mt-1 text-white font-semibold">{{ $page->title }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">نامک</span>
                <p class="mt-1 text-white font-mono text-sm">{{ $page->slug }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">وضعیت</span>
                <div class="mt-1">
                    @if($page->is_published)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">منتشر شده</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-700 text-gray-300">پیش‌نویس</span>
                    @endif
                </div>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">نوع صفحه</span>
                <p class="mt-1 text-white text-sm">{{ $page->page_type ?? 'page' }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">تاریخ ایجاد</span>
                <p class="mt-1 text-white text-sm">{{ \Morilog\Jalali\Jalalian::fromCarbon($page->created_at)->format('Y/m/d H:i') }}</p>
            </div>
        </div>
        <div>
            <span class="text-sm font-medium text-gray-400">آخرین بروزرسانی</span>
            <p class="mt-1 text-white text-sm">{{ \Morilog\Jalali\Jalalian::fromCarbon($page->updated_at)->format('Y/m/d H:i') }}</p>
        </div>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <h2 class="text-lg font-bold text-white mb-4">محتوا</h2>
        <div class="prose prose-sm prose-invert max-w-none text-gray-300 leading-relaxed">
            {{ $page->content }}
        </div>
    </div>
</div>
@endsection
