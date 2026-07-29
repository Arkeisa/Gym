@extends('layouts.member')

@section('title', 'آرشیو ویدیوهای تمرینی - باشگاه قدرت')

@section('meta')
    <meta name="description" content="آرشیو کامل ویدیوهای آموزشی باشگاه قدرت - فیلتر و جستجو در دسته‌بندی‌ها و سطوح مختلف">
@endsection

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    .video-card { opacity: 0; animation: videoCardEnter 0.4s ease forwards; }
    .video-card:hover { z-index: 2; }
    @keyframes videoCardEnter { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    .filter-chip-enter { animation: chipEnter 0.2s ease forwards; }
    @keyframes chipEnter { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    .page-header-enter { animation: headerEnter 0.4s ease forwards; }
    @keyframes headerEnter { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
    .toolbar-enter { animation: toolbarEnter 0.35s ease 0.1s forwards; opacity: 0; }
    @keyframes toolbarEnter { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
    .sidebar-enter { animation: sidebarEnter 0.35s ease 0.15s forwards; opacity: 0; }
    @keyframes sidebarEnter { from { opacity: 0; transform: translateX(16px); } to { opacity: 1; transform: translateX(0); } }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    @media (prefers-reduced-motion: reduce) {
        .video-card, .filter-chip-enter, .page-header-enter, .toolbar-enter, .sidebar-enter { animation: none !important; opacity: 1 !important; }
    }
</style>
@endpush

@section('content')

@php
    $difficultyLabels = ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'];
    $durationLabels = [
        '0-10' => 'زیر ۱۰ دقیقه',
        '10-20' => '۱۰ تا ۲۰ دقیقه',
        '20-60' => '۲۰ تا ۶۰ دقیقه',
        '60+' => 'بالای ۶۰ دقیقه',
    ];
    $sortLabels = [
        'newest' => 'جدیدترین',
        'oldest' => 'قدیمی‌ترین',
        'shortest' => 'کوتاه‌ترین',
        'longest' => 'طولانی‌ترین',
        'title_az' => 'عنوان (الف-ی)',
        'title_za' => 'عنوان (ی-الف)',
        'sort_order' => 'ترتیب پیش‌فرض',
    ];
    $activeFilterCount = count($activeFilters ?? []);
    $currentSort = $validated['sort'] ?? 'sort_order';
    $hasFilters = $activeFilterCount > 0;
    $isLoggedIn = auth()->check();
    $accessiblePackageIds = $isLoggedIn ? auth()->user()->accessiblePackageIds() : [];
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10" x-data="videoLibrary()" x-init="init()">

    {{-- Compact Page Header --}}
    <div class="page-header-enter mb-6">
        <nav class="flex items-center gap-2 text-xs text-gray-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-red-400 transition-colors">خانه</a>
            <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-400 font-medium">ویدیوها</span>
        </nav>
        <div class="flex items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">آرشیو ویدیوهای تمرینی</h1>
                <p class="text-sm text-gray-400 mt-1.5">تمرین مناسب خود را بر اساس هدف، سطح، دسته‌بندی و پکیج پیدا کنید.</p>
            </div>
            <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-full bg-red-500/10 text-red-400 text-xs font-bold border border-red-500/20 flex-shrink-0">
                {{ persianNumber($videos->total()) }} ویدیو
            </span>
        </div>
    </div>

    {{-- Discovery Toolbar --}}
    <div class="toolbar-enter bg-[#181b22] rounded-2xl border border-white/5 p-3 sm:p-4 mb-6">
        <form method="GET" action="{{ route('videos.index') }}" id="filterForm" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            {{-- Search --}}
            <div class="relative flex-1 min-w-0">
                <svg class="absolute right-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="جستجو در عنوان، مربی، دسته‌بندی..."
                       class="w-full pr-11 pl-10 py-2.5 sm:py-3 rounded-xl bg-white/5 border border-white/10 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-red-500/50 focus:ring-1 focus:ring-red-500/30 transition-all"
                       aria-label="جستجوی ویدیو"
                       @keyup.enter="$el.closest('form').submit()">
                @if(request('search'))
                    <a href="{{ route('videos.index', request()->except(['search', 'page'])) }}"
                       class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors"
                       aria-label="پاک کردن جستجو">
                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>

            {{-- Sort --}}
            <div class="relative flex-shrink-0">
                <select name="sort"
                        class="appearance-none bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 sm:py-3 pr-9 pl-6 text-sm text-gray-300 font-medium focus:outline-none focus:border-red-500/50 focus:ring-1 focus:ring-red-500/30 transition-all cursor-pointer min-w-[160px]"
                        onchange="this.closest('form').submit()"
                        aria-label="مرتب‌سازی">
                    @foreach($sortLabels as $value => $label)
                        <option value="{{ $value }}" {{ $currentSort === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>

            {{-- Mobile Filter Button --}}
            <button type="button"
                    @click="drawerOpen = true"
                    class="lg:hidden inline-flex items-center gap-2 px-4 py-2.5 sm:py-3 rounded-xl border border-white/10 bg-white/5 text-sm font-medium text-gray-300 hover:bg-white/10 transition-colors flex-shrink-0"
                    aria-label="فیلترها">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                فیلترها
                @if($activeFilterCount > 0)
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white text-[10px] font-bold">{{ persianNumber($activeFilterCount) }}</span>
                @endif
            </button>

            {{-- Results Count (Mobile) --}}
            <span class="sm:hidden text-xs text-gray-500 text-center">
                {{ persianNumber($videos->total()) }} نتیجه
            </span>

            {{-- Hidden inputs for form persistence --}}
            @if(request('category'))
                @foreach(request('category', []) as $cat)
                    <input type="hidden" name="category[]" value="{{ $cat }}">
                @endforeach
            @endif
            @if(request('package'))
                @foreach(request('package', []) as $pkg)
                    <input type="hidden" name="package[]" value="{{ $pkg }}">
                @endforeach
            @endif
            @if(request('difficulty'))
                <input type="hidden" name="difficulty" value="{{ request('difficulty') }}">
            @endif
            @if(request('duration'))
                <input type="hidden" name="duration" value="{{ request('duration') }}">
            @endif
            @if(request('free'))
                <input type="hidden" name="free" value="1">
            @endif
        </form>
    </div>

    {{-- Active Filter Chips --}}
    @if($hasFilters)
        <div class="toolbar-enter flex flex-wrap items-center gap-2 mb-5" role="region" aria-label="فیلترهای فعال">
            @foreach($activeFilters as $filter)
                @php
                    $removeParams = request()->except([$filter['key'] === 'category[]' ? 'category' : $filter['key'], 'page']);
                    if ($filter['key'] === 'category[]') {
                        $cats = request('category', []);
                        $cats = array_filter($cats, fn($c) => $c !== $filter['value']);
                        if (!empty($cats)) {
                            $removeParams['category'] = $cats;
                        } else {
                            unset($removeParams['category']);
                        }
                    } elseif ($filter['key'] === 'package[]') {
                        $pkgs = request('package', []);
                        $pkgs = array_filter($pkgs, fn($p) => (string)$p !== (string)$filter['value']);
                        if (!empty($pkgs)) {
                            $removeParams['package'] = array_values($pkgs);
                        } else {
                            unset($removeParams['package']);
                        }
                    }
                @endphp
                <a href="{{ route('videos.index', $removeParams) }}"
                   class="filter-chip-enter inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-500/10 text-red-400 text-xs font-bold border border-red-500/20 hover:bg-red-500/20 transition-colors"
                   aria-label="حذف فیلتر: {{ $filter['label'] }}">
                    {{ $filter['label'] }}
                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            @endforeach
            <a href="{{ route('videos.index') }}"
               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-medium text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-colors"
               aria-label="پاک کردن همه فیلترها">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                پاک کردن همه
            </a>
        </div>
    @endif

    {{-- Main Content Layout --}}
    <div class="flex gap-8">

        {{-- Desktop Filter Sidebar --}}
        <aside class="hidden lg:block w-64 flex-shrink-0 sidebar-enter" aria-label="فیلترها">
            <div class="sticky top-24 space-y-5 max-h-[calc(100vh-8rem)] overflow-y-auto pr-1 pb-4 scrollbar-thin">
                <form method="GET" action="{{ route('videos.index') }}" id="desktopFilterForm" class="space-y-5">

                    {{-- Categories --}}
                    @if($categories->count() > 0)
                        <fieldset class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                            <legend class="text-xs font-bold text-gray-300 mb-3 flex items-center gap-2 w-full">
                                <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                دسته‌بندی‌ها
                            </legend>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($categories as $category)
                                    <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                        <input type="checkbox"
                                               name="category[]"
                                               value="{{ $category->slug }}"
                                               {{ in_array($category->slug, request('category', [])) ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0 transition-colors"
                                               onchange="this.closest('form').submit()">
                                        <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors truncate flex-1">{{ $category->name }}</span>
                                        @if($category->videos_count > 0)
                                            <span class="text-[11px] text-gray-600 tabular-nums">{{ persianNumber($category->videos_count) }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    {{-- Difficulty --}}
                    <fieldset class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                        <legend class="text-xs font-bold text-gray-300 mb-3 flex items-center gap-2 w-full">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            سطح دشواری
                        </legend>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                <input type="radio" name="difficulty" value="" {{ !request('difficulty') ? 'checked' : '' }} class="w-4 h-4 border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0" onchange="this.closest('form').submit()">
                                <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors">همه</span>
                            </label>
                            @foreach($difficultyLabels as $value => $label)
                                <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                    <input type="radio" name="difficulty" value="{{ $value }}" {{ request('difficulty') === $value ? 'checked' : '' }} class="w-4 h-4 border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0" onchange="this.closest('form').submit()">
                                    <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- Duration --}}
                    <fieldset class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                        <legend class="text-xs font-bold text-gray-300 mb-3 flex items-center gap-2 w-full">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            مدت زمان
                        </legend>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                <input type="radio" name="duration" value="" {{ !request('duration') ? 'checked' : '' }} class="w-4 h-4 border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0" onchange="this.closest('form').submit()">
                                <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors">همه</span>
                            </label>
                            @foreach($durationLabels as $value => $label)
                                <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                    <input type="radio" name="duration" value="{{ $value }}" {{ request('duration') === $value ? 'checked' : '' }} class="w-4 h-4 border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0" onchange="this.closest('form').submit()">
                                    <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- Packages --}}
                    @if($packages->count() > 0)
                        <fieldset class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                            <legend class="text-xs font-bold text-gray-300 mb-3 flex items-center gap-2 w-full">
                                <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                پکیج
                            </legend>
                            <div class="space-y-2 max-h-40 overflow-y-auto">
                                @foreach($packages as $package)
                                    <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                        <input type="checkbox"
                                               name="package[]"
                                               value="{{ $package->id }}"
                                               {{ in_array($package->id, request('package', [])) ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0 transition-colors"
                                               onchange="this.closest('form').submit()">
                                        <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors truncate">{{ $package->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    {{-- Free Preview --}}
                    <fieldset class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                        <legend class="text-xs font-bold text-gray-300 mb-3 flex items-center gap-2 w-full">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            پیش‌نمایش رایگان
                        </legend>
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox"
                                   name="free"
                                   value="1"
                                   {{ request('free') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0 transition-colors"
                                   onchange="this.closest('form').submit()">
                            <span class="text-[13px] text-gray-400 group-hover:text-white transition-colors">فقط ویدیوهای رایگان</span>
                        </label>
                    </fieldset>

                    {{-- Reset --}}
                    @if($hasFilters)
                        <a href="{{ route('videos.index') }}"
                           class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-white/10 text-sm font-medium text-gray-400 hover:bg-red-500/10 hover:text-red-400 hover:border-red-500/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            پاک کردن فیلترها
                        </a>
                    @endif
                </form>
            </div>
        </aside>

        {{-- Video Results --}}
        <div class="flex-1 min-w-0">

            {{-- Results Header (Desktop) --}}
            <div class="hidden sm:flex items-center justify-between mb-5">
                <p class="text-sm text-gray-400">
                    <span class="font-bold text-white">{{ persianNumber($videos->total()) }}</span> نتیجه
                    @if($hasFilters)
                        <span class="text-gray-500">از {{ persianNumber($totalPublished) }} ویدیو</span>
                    @endif
                </p>
            </div>

            {{-- Video Grid --}}
            @if($videos->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5" role="region" aria-label="نتایج ویدیوها">
                    @foreach($videos as $index => $video)
                        @php
                            $videoPackageIds = $video->packages->pluck('id')->toArray();
                            $hasAccess = $video->is_free_preview || !empty(array_intersect($accessiblePackageIds, $videoPackageIds));
                            $wh = $isLoggedIn ? auth()->user()->watchHistories()->where('video_id', $video->id)->first() : null;
                        @endphp
                        <x-video-card :video="$video" :userAccess="$hasAccess" :watchHistory="$wh" :index="$index" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($videos->hasPages())
                    <nav class="mt-10 flex items-center justify-center" aria-label="صفحه‌بندی">
                        <div class="flex items-center gap-1.5 bg-[#181b22] rounded-2xl border border-white/5 px-2 py-2">
                            @if($videos->onFirstPage())
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-600 text-sm font-medium cursor-not-allowed" aria-disabled="true">
                                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            @else
                                <a href="{{ $videos->appends(request()->query())->previousPageUrl() }}"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-400 hover:bg-red-500/10 hover:text-red-400 text-sm font-medium transition-colors"
                                   aria-label="صفحه قبل">
                                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            @endif

                            @foreach($videos->getUrlRange(max(1, $videos->currentPage() - 2), min($videos->lastPage(), $videos->currentPage() + 2)) as $page => $url)
                                @if($page == $videos->currentPage())
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-500 text-white text-sm font-bold" aria-current="page">
                                        {{ persianNumber($page) }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                       class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-400 hover:bg-red-500/10 hover:text-red-400 text-sm font-medium transition-colors">
                                        {{ persianNumber($page) }}
                                    </a>
                                @endif
                            @endforeach

                            @if($videos->hasMorePages())
                                <a href="{{ $videos->appends(request()->query())->nextPageUrl() }}"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-400 hover:bg-red-500/10 hover:text-red-400 text-sm font-medium transition-colors"
                                   aria-label="صفحه بعد">
                                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </a>
                            @else
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-600 text-sm font-medium cursor-not-allowed" aria-disabled="true">
                                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </span>
                            @endif
                        </div>
                    </nav>
                @endif
            @else
                <x-video-empty-state :hasFilters="$hasFilters" :totalPublished="$totalPublished" />
            @endif
        </div>
    </div>

    {{-- Mobile Filter Drawer --}}
    <div x-show="drawerOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 lg:hidden"
         role="dialog"
         aria-modal="true"
         aria-label="فیلترها"
         @keydown.escape.window="drawerOpen = false">

        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="drawerOpen = false" aria-hidden="true"></div>

        <div class="absolute inset-y-0 left-0 w-full max-w-sm bg-[#111318] border-r border-white/5 shadow-2xl flex flex-col"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             @click.stop>

            <div class="flex items-center justify-between px-5 py-4 border-b border-white/5">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    فیلترها
                    @if($activeFilterCount > 0)
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-500 text-white text-[10px] font-bold">{{ persianNumber($activeFilterCount) }}</span>
                    @endif
                </h2>
                <button type="button" @click="drawerOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/10 transition-colors" aria-label="بستن فیلترها">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-5">
                <form method="GET" action="{{ route('videos.index') }}" id="mobileFilterForm">

                    <div class="relative">
                        <svg class="absolute right-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو..." class="w-full pr-10 pl-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-red-500/50 transition-colors">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-300 mb-2 block">مرتب‌سازی</label>
                        <select name="sort" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-red-500/50 transition-colors">
                            @foreach($sortLabels as $value => $label)
                                <option value="{{ $value }}" {{ ($validated['sort'] ?? 'sort_order') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($categories->count() > 0)
                        <fieldset>
                            <legend class="text-xs font-bold text-gray-300 mb-2">دسته‌بندی‌ها</legend>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($categories as $category)
                                    <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                        <input type="checkbox" name="category[]" value="{{ $category->slug }}" {{ in_array($category->slug, request('category', [])) ? 'checked' : '' }} class="w-4 h-4 rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0">
                                        <span class="text-sm text-gray-400 group-hover:text-white transition-colors">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <fieldset>
                        <legend class="text-xs font-bold text-gray-300 mb-2">سطح دشواری</legend>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="document.querySelector('#mobileFilterForm input[name=difficulty][value=\"\"]').checked = true; document.getElementById('mobileFilterForm').submit();" class="px-4 py-2 rounded-xl {{ !request('difficulty') ? 'bg-red-500 text-white' : 'bg-white/5 text-gray-400 border border-white/10' }} text-sm font-medium transition-colors">همه</button>
                            @foreach($difficultyLabels as $value => $label)
                                <button type="button" onclick="document.querySelector('#mobileFilterForm input[name=difficulty][value={{ $value }}]').checked = true; document.getElementById('mobileFilterForm').submit();" class="px-4 py-2 rounded-xl {{ request('difficulty') === $value ? 'bg-red-500 text-white' : 'bg-white/5 text-gray-400 border border-white/10' }} text-sm font-medium transition-colors">{{ $label }}</button>
                            @endforeach
                            @foreach($difficultyLabels as $value => $label)
                                <input type="radio" name="difficulty" value="{{ $value }}" {{ request('difficulty') === $value ? 'checked' : '' }} class="hidden">
                            @endforeach
                            <input type="radio" name="difficulty" value="" {{ !request('difficulty') ? 'checked' : '' }} class="hidden">
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="text-xs font-bold text-gray-300 mb-2">مدت زمان</legend>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="document.querySelector('#mobileFilterForm input[name=duration][value=\"\"]').checked = true; document.getElementById('mobileFilterForm').submit();" class="px-4 py-2 rounded-xl {{ !request('duration') ? 'bg-red-500 text-white' : 'bg-white/5 text-gray-400 border border-white/10' }} text-sm font-medium transition-colors">همه</button>
                            @foreach($durationLabels as $value => $label)
                                <button type="button" onclick="document.querySelector('#mobileFilterForm input[name=duration][value={{ $value }}]').checked = true; document.getElementById('mobileFilterForm').submit();" class="px-4 py-2 rounded-xl {{ request('duration') === $value ? 'bg-red-500 text-white' : 'bg-white/5 text-gray-400 border border-white/10' }} text-sm font-medium transition-colors">{{ $label }}</button>
                            @endforeach
                            @foreach($durationLabels as $value => $label)
                                <input type="radio" name="duration" value="{{ $value }}" {{ request('duration') === $value ? 'checked' : '' }} class="hidden">
                            @endforeach
                            <input type="radio" name="duration" value="" {{ !request('duration') ? 'checked' : '' }} class="hidden">
                        </div>
                    </fieldset>

                    @if($packages->count() > 0)
                        <fieldset>
                            <legend class="text-xs font-bold text-gray-300 mb-2">پکیج</legend>
                            <div class="space-y-2 max-h-40 overflow-y-auto">
                                @foreach($packages as $package)
                                    <label class="flex items-center gap-2.5 cursor-pointer group py-0.5">
                                        <input type="checkbox" name="package[]" value="{{ $package->id }}" {{ in_array($package->id, request('package', [])) ? 'checked' : '' }} class="w-4 h-4 rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0">
                                        <span class="text-sm text-gray-400 group-hover:text-white transition-colors">{{ $package->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <fieldset>
                        <legend class="text-xs font-bold text-gray-300 mb-2">پیش‌نمایش رایگان</legend>
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" name="free" value="1" {{ request('free') ? 'checked' : '' }} class="w-4 h-4 rounded border-white/20 bg-white/5 text-red-500 focus:ring-red-500/30 focus:ring-offset-0">
                            <span class="text-sm text-gray-400 group-hover:text-white transition-colors">فقط ویدیوهای رایگان</span>
                        </label>
                    </fieldset>
                </form>
            </div>

            <div class="px-5 py-4 border-t border-white/5 space-y-2">
                <button type="submit" form="mobileFilterForm" class="w-full py-3 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-colors shadow-lg shadow-red-600/20">
                    اعمال فیلترها
                </button>
                @if($hasFilters)
                    <a href="{{ route('videos.index') }}" class="block w-full py-3 rounded-xl border border-white/10 text-sm font-medium text-gray-400 hover:bg-white/5 transition-colors text-center">
                        پاک کردن همه فیلترها
                    </a>
                @endif
            </div>
        </div>
    </div>

</section>

@endsection

@push('scripts')
<script>
function videoLibrary() {
    return {
        drawerOpen: false,
        init() {
            this.$watch('drawerOpen', (val) => {
                document.body.style.overflow = val ? 'hidden' : '';
            });
        }
    };
}
</script>
@endpush
