@extends('gym.layouts.admin')

@section('title', 'مدیریت صفحات')

@section('header', 'صفحات')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">صفحات</h1>
            <p class="text-sm text-gray-400 mt-1">مدیریت صفحات محتوایی سایت</p>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            افزودن صفحه
        </a>
    </div>

    {{-- Search --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="GET" action="{{ route('admin.pages.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="عنوان یا نامک صفحه..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.pages.index') }}" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Pages Table --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">عنوان</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">نامک</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">آخرین بروزرسانی</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($pages as $index => $page)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-400">{{ $pages->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.pages.show', $page) }}" class="font-semibold text-white hover:text-red-400 transition">{{ $page->title }}</a>
                            </td>
                            <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $page->slug }}</td>
                            <td class="px-6 py-4">
                                @if($page->status === 'published')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">منتشر شده</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-700 text-gray-300">پیش‌نویس</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($page->updated_at)->format('Y/m/d H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.pages.show', $page) }}" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="p-1.5 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 transition" title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('آیا از حذف این صفحه اطمینان دارید؟')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="حذف">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">صفحه‌ای وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-700">
            {{ $pages->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
