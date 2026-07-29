@extends('gym.layouts.admin')

@section('title', 'ارسال‌های فرم')

@section('header', 'ارسال‌های فرم')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">ارسال‌های فرم: {{ $form->title }}</h1>
            <p class="text-sm text-gray-400 mt-1">مشاهده ارسال‌های کاربران</p>
        </div>
        <a href="{{ route('admin.forms.show', $form) }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">داده‌ها</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ ارسال</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($submissions as $index => $submission)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-400">{{ $submissions->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                @if($submission->user)
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-400 to-red-500 flex items-center justify-center text-white text-xs font-bold">
                                            {{ mb_substr($submission->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">{{ $submission->user->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $submission->user->email }}</p>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-500 text-sm">ناشناس</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $data = is_array($submission->data) ? $submission->data : json_decode($submission->data, true) ?? [];
                                @endphp
                                <div class="space-y-1 max-w-md">
                                    @foreach($data as $key => $value)
                                        <div class="text-xs">
                                            <span class="font-semibold text-gray-300">{{ $key }}:</span>
                                            <span class="text-gray-400">{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                                        </div>
                                    @endforeach
                                    @if(empty($data))
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($submission->created_at)->format('Y/m/d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">ارسالی وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-700">
            {{ $submissions->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
