@extends('layouts.member')

@section('title', 'افتخارات')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'global' }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">افتخارات</h1>
            <p class="text-gray-600 mt-1">نشان‌ها را آزاد کنید و برای پیشرفتتان امتیاز کسب کنید.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm px-5 py-3 text-center">
            <p class="text-2xl font-bold text-indigo-600">{{ $totalPoints ?? 0 }}</p>
            <p class="text-xs text-gray-500">مجموع امتیازات</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 bg-gray-100 rounded-lg p-1 w-fit">
        <button @click="activeTab = 'global'" :class="activeTab === 'global' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="px-5 py-2 text-sm font-medium rounded-md transition">
            همه افتخارها
        </button>
        <button @click="activeTab = 'mine'" :class="activeTab === 'mine' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="px-5 py-2 text-sm font-medium rounded-md transition">
            افتخارهای من
        </button>
    </div>

    {{-- Global Achievements --}}
    <div x-show="activeTab === 'global'">
        @if($globalAchievements && $globalAchievements->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($globalAchievements as $achievement)
            <a href="{{ route('member.achievements.show', $achievement->id) }}" class="bg-white rounded-2xl border shadow-sm overflow-hidden transition hover:shadow-md {{ $achievement->is_earned ? 'border-yellow-300 bg-yellow-50/30' : 'border-gray-200' }}">
                <div class="p-5">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0 text-2xl {{ $achievement->is_earned ? 'bg-yellow-100' : 'bg-gray-100' }}">
                            {{ $achievement->icon ?? '🏆' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $achievement->title }}</h3>
                                @if($achievement->is_earned)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">کسب شده</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $achievement->description }}</p>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-xs font-medium text-indigo-600">+{{ $achievement->points }} امتیاز</span>
                            </div>
                        </div>
                    </div>
                    @if($achievement->tasks && $achievement->tasks->count())
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-400">{{ $achievement->tasks->count() }} وظیفه</p>
                    </div>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            <h3 class="text-lg font-semibold text-gray-900 mt-4">افتخاری موجود نیست</h3>
            <p class="text-gray-500 mt-1">افتخارات پس از پیکربندی در اینجا نمایش داده خواهند شد.</p>
        </div>
        @endif
    </div>

    {{-- Package-based Achievements --}}
    @if($packageAchievements && $packageAchievements->count())
    <div x-show="activeTab === 'global'" class="mt-6">
        @foreach($packageAchievements as $packageId => $achievements)
        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-3">{{ $achievements->first()->package->name ?? 'افتخارات پکیج' }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($achievements as $achievement)
                <a href="{{ route('member.achievements.show', $achievement->id) }}" class="bg-white rounded-2xl border shadow-sm overflow-hidden transition hover:shadow-md {{ $achievement->is_earned ? 'border-yellow-300 bg-yellow-50/30' : 'border-gray-200' }}">
                    <div class="p-5">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0 text-2xl {{ $achievement->is_earned ? 'bg-yellow-100' : 'bg-gray-100' }}">
                                {{ $achievement->icon ?? '🏆' }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-semibold text-gray-900 text-sm">{{ $achievement->title }}</h3>
                                    @if($achievement->is_earned)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">کسب شده</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $achievement->description }}</p>
                                <span class="text-xs font-medium text-indigo-600 mt-2 inline-block">+{{ $achievement->points }} امتیاز</span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Earned Achievements (Mine) --}}
    <div x-show="activeTab === 'mine'">
        @php
            $earnedAchievements = $globalAchievements->where('is_earned', true);
            $earnedFromPackages = $packageAchievements->flatten()->where('is_earned', true);
            $allEarned = $earnedAchievements->concat($earnedFromPackages);
        @endphp
        @if($allEarned->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($allEarned as $achievement)
            <a href="{{ route('member.achievements.show', $achievement->id) }}" class="bg-white rounded-2xl border border-yellow-300 shadow-sm overflow-hidden transition hover:shadow-md bg-yellow-50/30">
                <div class="p-5">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0 text-2xl">
                            {{ $achievement->icon ?? '🏆' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $achievement->title }}</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">کسب شده</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $achievement->description }}</p>
                            <span class="text-xs font-medium text-indigo-600 mt-2 inline-block">+{{ $achievement->points }} امتیاز</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            <h3 class="text-lg font-semibold text-gray-900 mt-4">هنوز افتخاری کسب نشده</h3>
            <p class="text-gray-500 mt-1">وظایف را تکمیل کنید و به تمرین ادامه دهید تا اولین نشان خود را کسب کنید!</p>
        </div>
        @endif
    </div>
</div>
@endsection
