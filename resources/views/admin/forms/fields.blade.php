@extends('gym.layouts.admin')

@section('title', 'فیلدهای فرم')

@section('header', 'فیلدهای فرم')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">فیلدهای فرم: {{ $form->title }}</h1>
            <p class="text-sm text-gray-400 mt-1">مدیریت فیلدهای فرم</p>
        </div>
        <a href="{{ route('admin.forms.show', $form) }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    {{-- Add Field Form --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <h2 class="text-lg font-bold text-white mb-4">افزودن فیلد جدید</h2>
        <form method="POST" action="{{ route('admin.forms.storeFields', $form) }}">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">برچسب</label>
                    <input type="text" name="label" required class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="نام فیلد...">
                    @error('label')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">نوع</label>
                    <select name="type" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="text">متن</option>
                        <option value="email">ایمیل</option>
                        <option value="number">عدد</option>
                        <option value="textarea">متن بلند</option>
                        <option value="select">انتخابی</option>
                        <option value="checkbox">چک‌باکس</option>
                        <option value="file">فایل</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">گزینه‌ها (اختیاری)</label>
                    <input type="text" name="options" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="گزینه۱,گزینه۲,گزینه۳">
                </div>
                <div class="flex items-end gap-3">
                    <div class="flex items-center gap-2 pb-2">
                        <input type="checkbox" name="required" value="1" id="required" class="h-4 w-4 rounded border-gray-600 bg-gray-700 text-red-600 focus:ring-red-500">
                        <label for="required" class="text-sm font-medium text-gray-300">الزامی</label>
                    </div>
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">افزودن</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Existing Fields --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-700">
            <h2 class="text-lg font-bold text-white">فیلدهای موجود</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">برچسب</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">نوع</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">الزامی</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">گزینه‌ها</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($form->fields as $index => $field)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-400">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-white font-medium">{{ $field->label ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $typeClass = match($field->type ?? 'text') {
                                        'text' => 'bg-gray-700 text-gray-300 hover:bg-gray-600',
                                        'email' => 'bg-blue-500/10 text-blue-400',
                                        'number' => 'bg-purple-500/10 text-purple-400',
                                        'textarea' => 'bg-red-500/10 text-red-400',
                                        'select' => 'bg-emerald-500/10 text-emerald-400',
                                        'checkbox' => 'bg-pink-500/10 text-pink-400',
                                        'file' => 'bg-red-500/10 text-red-400',
                                        default => 'bg-gray-700 text-gray-300 hover:bg-gray-600',
                                    };
                                    $typeText = match($field->type ?? 'text') {
                                        'text' => 'متن',
                                        'email' => 'ایمیل',
                                        'number' => 'عدد',
                                        'textarea' => 'متن بلند',
                                        'select' => 'انتخابی',
                                        'checkbox' => 'چک‌باکس',
                                        'file' => 'فایل',
                                        default => $field->type,
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $typeClass }}">{{ $typeText }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($field->required)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/10 text-red-400">بله</span>
                                @else
                                    <span class="text-gray-500 text-sm">خیر</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $field->options ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <form method="POST" action="{{ route('admin.forms.destroyField', [$form, $field]) }}" onsubmit="return confirm('آیا از حذف این فیلد اطمینان دارید؟')" class="inline">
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
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">فیلدی تعریف نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
