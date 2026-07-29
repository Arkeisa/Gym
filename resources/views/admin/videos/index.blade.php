@extends('gym.layouts.admin')

@section('title', 'مدیریت ویدیوها')

@section('header', 'ویدیوها')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">ویدیوها</h1>
            <p class="text-sm text-gray-500 mt-1">مدیریت ویدیوهای آموزشی</p>
        </div>
        <a href="{{ route('admin.videos.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            افزودن ویدیو
        </a>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 p-5">
        <form method="GET" action="{{ route('admin.videos.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="عنوان ویدیو..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">انتشار</label>
                <select name="published" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه</option>
                    <option value="1" {{ request('published') === '1' ? 'selected' : '' }}>منتشر شده</option>
                    <option value="0" {{ request('published') === '0' ? 'selected' : '' }}>پیش‌نویس</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت پردازش</label>
                <select name="processing_status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه</option>
                    <option value="pending" {{ request('processing_status') === 'pending' ? 'selected' : '' }}>در انتظار</option>
                    <option value="processing" {{ request('processing_status') === 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                    <option value="completed" {{ request('processing_status') === 'completed' ? 'selected' : '' }}>تکمیل شده</option>
                    <option value="failed" {{ request('processing_status') === 'failed' ? 'selected' : '' }}>خطا</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.videos.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Videos Table --}}
    <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">عنوان</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">دسته‌بندی</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">وضعیت انتشار</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">وضعیت پردازش</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">تاریخ</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-600">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($videos as $index => $video)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $videos->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($video->thumbnail_path)
                                        <img src="{{ asset('uploads/' . $video->thumbnail_path) }}" class="h-10 w-16 rounded-lg object-cover" alt="">
                                    @else
                                        <div class="h-10 w-16 rounded-lg bg-gray-200 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $video->title }}</p>
                                        @if($video->duration)
                                            <p class="text-xs text-gray-500">{{ gmdate('i:s', $video->duration) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($video->categories as $cat)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">{{ $cat->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $isPublished = $video->publication_status === 'published' || $video->is_published;
                                @endphp
                                <form method="POST" action="{{ route('admin.videos.togglePublished', $video) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs font-bold px-3 py-1 rounded-full {{ $isPublished ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                                        {{ $isPublished ? 'منتشر شده' : 'پیش‌نویس' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $psClass = match($video->processing_status ?? 'completed') {
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                        'processing' => 'bg-blue-100 text-blue-700',
                                        'pending' => 'bg-red-100 text-red-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                    $psText = match($video->processing_status ?? 'completed') {
                                        'completed' => 'تکمیل',
                                        'processing' => 'در حال پردازش',
                                        'pending' => 'در انتظار',
                                        'failed' => 'خطا',
                                        default => 'نامشخص',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $psClass }}">{{ $psText }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($video->created_at)->format('Y/m/d') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.videos.edit', $video) }}" class="p-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition" title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('آیا از حذف این ویدیو اطمینان دارید؟')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition" title="حذف">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400">ویدیویی وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $videos->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
