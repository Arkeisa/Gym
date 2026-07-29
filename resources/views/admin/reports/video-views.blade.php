@extends('gym.layouts.admin')

@section('title', 'گزارش بازدید ویدیوها')

@section('header', 'گزارش بازدید ویدیوها')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">گزارش بازدید ویدیوها</h1>
        <p class="text-sm text-gray-400 mt-1">تحلیل بازدید ویدیوهای آموزشی</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Top Videos --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-700">
                <h2 class="text-lg font-bold text-white">پربازدیدترین ویدیوها</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">عنوان</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">بازدید</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($topVideos as $index => $video)
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-white font-medium">{{ $video->title ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/10 text-red-400">{{ number_format($video->view_count ?? $video->views ?? 0) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-500">داده‌ای وجود ندارد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Views Over Time --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-700">
                <h2 class="text-lg font-bold text-white">بازدید در طول زمان</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">بازدید</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($viewsOverTime as $item)
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-white font-medium">{{ $item->date ?? $item->period ?? '-' }}</td>
                                <td class="px-6 py-4 text-white font-semibold">{{ number_format($item->count ?? $item->views ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-12 text-center text-gray-500">داده‌ای وجود ندارد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Category Views --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-700">
            <h2 class="text-lg font-bold text-white">بازدید بر اساس دسته‌بندی</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">دسته‌بندی</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تعداد بازدید</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">درصد کل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($categoryViews as $item)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-white font-medium">{{ $item->name ?? $item->category_name ?? '-' }}</td>
                            <td class="px-6 py-4 text-white font-semibold">{{ number_format($item->count ?? $item->views ?? 0) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-red-500 rounded-full" style="width: {{ $item->percentage ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-400 w-10 text-left">{{ number_format($item->percentage ?? 0, 1) }}٪</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500">داده‌ای وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
