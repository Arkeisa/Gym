@extends('gym.layouts.admin')

@section('title', 'بررسی عکس')

@section('header', 'جزئیات عکس')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.photos.index') }}" class="p-2 rounded-lg hover:bg-gray-700/50 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">بررسی عکس پیشرفت</h1>
            <p class="text-sm text-gray-400">{{ $photo->user->name ?? 'نامشخص' }} — {{ \Morilog\Jalali\Jalalian::fromCarbon($photo->created_at)->format('Y/m/d H:i') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            {{-- Photo --}}
            <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
                @if($photo->storage_path)
                    <img src="{{ asset('uploads/' . $photo->storage_path) }}" alt="" class="w-full object-contain bg-gray-900 max-h-[600px]">
                @else
                    <div class="aspect-video bg-gray-900/50 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>

            {{-- Review Note --}}
            @if($photo->review_note)
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">یادداشت بررسی</h2>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-300">{{ $photo->review_note }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Photo Info --}}
            <div class="rounded-xl bg-gray-800 border border-gray-700">
                <div class="border-b border-gray-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">اطلاعات عکس</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs font-medium text-gray-400">کاربر</p>
                        <div class="mt-1 flex items-center gap-2">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-700 text-xs font-medium text-gray-300">
                                {{ mb_substr($photo->user->name ?? 'ک', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $photo->user->name ?? 'نامشخص' }}</p>
                                <p class="text-xs text-gray-400" dir="ltr">{{ $photo->user->email ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">تاریخ ارسال</p>
                        <p class="mt-1 text-sm font-semibold text-white">{{ \Morilog\Jalali\Jalalian::fromCarbon($photo->created_at)->format('Y/m/d H:i') }}</p>
                    </div>
                    @if($photo->reviewed_at)
                        <div>
                            <p class="text-xs font-medium text-gray-400">تاریخ بررسی</p>
                            <p class="mt-1 text-sm font-semibold text-white">{{ \Morilog\Jalali\Jalalian::fromCarbon($photo->reviewed_at)->format('Y/m/d H:i') }}</p>
                        </div>
                    @endif
                    @if($photo->reviewer)
                        <div>
                            <p class="text-xs font-medium text-gray-400">بررسی شده توسط</p>
                            <p class="mt-1 text-sm font-semibold text-white">{{ $photo->reviewer->name }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs font-medium text-gray-400">وضعیت</p>
                        <div class="mt-1">
                            @php
                                $statusClass = match($photo->review_status) {
                                    'accepted' => 'bg-emerald-500/10 text-emerald-400',
                                    'rejected' => 'bg-red-500/10 text-red-400',
                                    default => 'bg-yellow-500/10 text-yellow-400',
                                };
                                $statusText = match($photo->review_status) {
                                    'accepted' => 'تایید شده',
                                    'rejected' => 'رد شده',
                                    default => 'در انتظار بررسی',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClass }}">{{ $statusText }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Review Actions --}}
            @if($photo->review_status === 'pending')
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">عملیات بررسی</h2>
                    </div>
                    <div class="p-6">
                        <form method="POST" action="{{ route('admin.photos.review', $photo) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">یادداشت (اختیاری)</label>
                                <textarea name="review_note" rows="3" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="یادداشت بررسی..."></textarea>
                            </div>
                            <div class="flex gap-3">
                                <button type="submit" name="action" value="accept" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 transition">
                                    تایید
                                </button>
                                <button type="submit" name="action" value="reject" class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                                    رد
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
