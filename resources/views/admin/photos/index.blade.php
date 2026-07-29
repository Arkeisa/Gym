@extends('gym.layouts.admin')

@section('title', 'مدیریت عکس‌ها')

@section('header', 'عکس‌های پیشرفت')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">عکس‌های پیشرفت</h1>
        <p class="text-sm text-gray-400 mt-1">بررسی و مدیریت عکس‌های ارسالی کاربران</p>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="GET" action="{{ route('admin.photos.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="نام یا ایمیل کاربر..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">وضعیت بررسی</label>
                <select name="review_status" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه</option>
                    <option value="pending" {{ request('review_status') === 'pending' ? 'selected' : '' }}>در انتظار بررسی</option>
                    <option value="accepted" {{ request('review_status') === 'accepted' ? 'selected' : '' }}>تایید شده</option>
                    <option value="rejected" {{ request('review_status') === 'rejected' ? 'selected' : '' }}>رد شده</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.photos.index') }}" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Photos Grid --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($photos as $photo)
            <a href="{{ route('admin.photos.show', $photo) }}" class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden hover:border-red-500 transition group">
                <div class="aspect-square bg-gray-900/50 relative overflow-hidden">
                    @if($photo->storage_path)
                        <img src="{{ asset('uploads/' . $photo->storage_path) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    @php
                        $statusBadge = match($photo->review_status) {
                            'accepted' => 'bg-emerald-500 text-white',
                            'rejected' => 'bg-red-500 text-white',
                            default => 'bg-yellow-500 text-white',
                        };
                        $statusText = match($photo->review_status) {
                            'accepted' => 'تایید شده',
                            'rejected' => 'رد شده',
                            default => 'در انتظار',
                        };
                    @endphp
                    <span class="absolute top-2 right-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusBadge }}">{{ $statusText }}</span>
                </div>
                <div class="p-4">
                    <div class="flex items-center gap-2">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-700 text-xs font-medium text-gray-300">
                            {{ mb_substr($photo->user->name ?? 'ک', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $photo->user->name ?? 'نامشخص' }}</p>
                            <p class="text-xs text-gray-400">{{ \Morilog\Jalali\Jalalian::fromCarbon($photo->created_at)->format('Y/m/d') }}</p>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
        @if($photos->isEmpty())
            <div class="sm:col-span-2 lg:col-span-3 xl:col-span-4 rounded-xl bg-gray-800 border border-gray-700 px-6 py-12 text-center text-gray-500">
                عکسی برای بررسی وجود ندارد.
            </div>
        @endif
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 px-6 py-4">
        {{ $photos->withQueryString()->links() }}
    </div>
</div>
@endsection
