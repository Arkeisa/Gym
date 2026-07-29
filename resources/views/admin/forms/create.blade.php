@extends('gym.layouts.admin')

@section('title', 'افزودن فرم')

@section('header', 'افزودن فرم جدید')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.forms.index') }}" class="p-2 rounded-lg hover:bg-gray-700/50 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">افزودن فرم جدید</h1>
    </div>

    <form method="POST" action="{{ route('admin.forms.store') }}">
        @csrf
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">اطلاعات فرم</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">نام فرم <span class="text-red-400">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="مثلاً: فرم ثبت‌نام">
                            @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">توضیحات</label>
                            <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="توضیحات فرم...">{{ old('description') }}</textarea>
                            @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-gray-800 border border-gray-700 p-6">
                <p class="text-sm text-gray-400 mb-4">پس از ایجاد فرم، می‌توانید فیلدهای آن را اضافه و ویرایش کنید.</p>
                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                        ایجاد فرم
                    </button>
                    <a href="{{ route('admin.forms.index') }}" class="w-full rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition text-center">
                        انصراف
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
