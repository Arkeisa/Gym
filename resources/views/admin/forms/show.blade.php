@extends('gym.layouts.admin')

@section('title', 'جزئیات فرم')

@section('header', 'جزئیات فرم')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $form->title }}</h1>
            <p class="text-sm text-gray-400 mt-1">مشاهده جزئیات فرم</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.forms.edit', $form) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                ویرایش
            </a>
            <form method="POST" action="{{ route('admin.forms.destroy', $form) }}" onsubmit="return confirm('آیا از حذف این فرم اطمینان دارید؟')" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    حذف
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <span class="text-sm font-medium text-gray-400">عنوان</span>
                <p class="mt-1 text-white font-semibold">{{ $form->title }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">وضعیت</span>
                <div class="mt-1">
                    @if($form->status === 'active')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">فعال</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-700 text-gray-300">غیرفعال</span>
                    @endif
                </div>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">تعداد فیلدها</span>
                <p class="mt-1 text-white font-semibold">{{ $form->fields->count() ?? 0 }}</p>
            </div>
        </div>
        @if($form->description)
            <div class="mt-4 pt-4 border-t border-gray-700">
                <span class="text-sm font-medium text-gray-400">توضیحات</span>
                <p class="mt-1 text-white text-sm">{{ $form->description }}</p>
            </div>
        @endif
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="{{ route('admin.forms.fields', $form) }}" class="rounded-xl bg-gray-800 border border-gray-700 p-5 hover:border-red-500 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-500/10 group-hover:bg-red-500/20 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-white group-hover:text-red-400 transition">مدیریت فیلدها</p>
                    <p class="text-xs text-gray-400">افزودن و ویرایش فیلدهای فرم</p>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.forms.submissions', $form) }}" class="rounded-xl bg-gray-800 border border-gray-700 p-5 hover:border-red-500 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 group-hover:bg-blue-500/20 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-white group-hover:text-red-400 transition">مشاهده ارسال‌ها</p>
                    <p class="text-xs text-gray-400">لیست ارسال‌های کاربران</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
