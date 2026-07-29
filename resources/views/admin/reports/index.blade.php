@extends('gym.layouts.admin')

@section('title', 'گزارش‌ها')

@section('header', 'گزارش‌ها')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">گزارش‌ها</h1>
        <p class="text-sm text-gray-400 mt-1">مشاهده گزارش‌های مختلف باشگاه</p>
    </div>

    {{-- Report Cards --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.reports.revenue') }}" class="rounded-xl bg-gray-800 border border-gray-700 p-6 hover:shadow-lg hover:ring-red-300 transition group">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-500/10 group-hover:bg-emerald-500/20 transition">
                    <svg class="h-6 w-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-white">درآمد</p>
                    <p class="text-xs text-gray-400">گزارش درآمد و تراکنش‌ها</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reports.membership') }}" class="rounded-xl bg-gray-800 border border-gray-700 p-6 hover:shadow-lg hover:ring-red-300 transition group">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-blue-500/10 group-hover:bg-blue-500/20 transition">
                    <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-white">عضویت</p>
                    <p class="text-xs text-gray-400">گزارش عضویت و نرخ بازگشت</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reports.videoViews') }}" class="rounded-xl bg-gray-800 border border-gray-700 p-6 hover:shadow-lg hover:ring-red-300 transition group">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-violet-500/10 group-hover:bg-violet-500/20 transition">
                    <svg class="h-6 w-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-white">بازدید ویدیوها</p>
                    <p class="text-xs text-gray-400">گزارش بازدید ویدیوها</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
