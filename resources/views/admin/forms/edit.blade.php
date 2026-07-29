@extends('gym.layouts.admin')

@section('title', 'ویرایش فرم')

@section('header', 'ویرایش فرم')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">ویرایش: {{ $form->title }}</h1>
            <p class="text-sm text-gray-400 mt-1">ویرایش اطلاعات فرم</p>
        </div>
        <a href="{{ route('admin.forms.show', $form) }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="POST" action="{{ route('admin.forms.update', $form) }}">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">عنوان</label>
                    <input type="text" name="title" value="{{ old('title', $form->title) }}" required class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="عنوان فرم...">
                    @error('title')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">توضیحات</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="توضیحات فرم...">{{ old('description', $form->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">وضعیت</label>
                    <select name="status" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="active" {{ old('status', $form->status) === 'active' ? 'selected' : '' }}>فعال</option>
                        <option value="inactive" {{ old('status', $form->status) === 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('admin.forms.show', $form) }}" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">انصراف</a>
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">بروزرسانی</button>
            </div>
        </form>
    </div>
</div>
@endsection
