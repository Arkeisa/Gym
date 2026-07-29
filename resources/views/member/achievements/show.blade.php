@extends('layouts.member')

@section('title', $achievement->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('member.achievements.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        بازگشت به افتخارات
    </a>

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 px-6 py-10 text-center text-white">
            <div class="w-24 h-24 mx-auto rounded-2xl bg-white/20 p-3 backdrop-blur-sm flex items-center justify-center text-5xl">
                {{ $achievement->icon ?? '🏆' }}
            </div>
            <h1 class="text-2xl font-bold mt-4">{{ $achievement->title }}</h1>
            <p class="text-indigo-200 mt-2 max-w-md mx-auto">{{ $achievement->description }}</p>
            <div class="mt-4 inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                <span class="font-bold text-lg">{{ $achievement->points }} امتیاز</span>
            </div>
        </div>

        <div class="px-6 py-5">
            <div class="flex items-center justify-between">
                <div>
                    @if($achievement->package)
                    <p class="text-xs text-gray-400">مرتبط با پکیج</p>
                    <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $achievement->package->name }}</p>
                    @else
                    <p class="text-xs text-gray-400">نوع</p>
                    <p class="text-sm font-semibold text-gray-900 mt-0.5">عمومی</p>
                    @endif
                </div>
                <div>
                    @if($isEarned)
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 font-semibold rounded-full text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        کسب شده
                    </span>
                    @else
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-500 font-semibold rounded-full text-sm">هنوز کسب نشده</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Earned Achievement Info --}}
    @if($isEarned && $userAchievement)
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 text-xl">
            {{ $achievement->icon ?? '🏆' }}
        </div>
        <div>
            <p class="text-sm font-medium text-yellow-800">شما این افتخار را کسب کرده‌اید!</p>
            <p class="text-xs text-yellow-600 mt-0.5">تاریخ کسب: {{ $userAchievement->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($userAchievement->created_at)->format('Y/m/d') : '-' }} — {{ $userAchievement->points_earned ?? $achievement->points }} امتیاز</p>
        </div>
    </div>
    @endif

    {{-- Requirements --}}
    @if($achievement->requirements)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-3">پیش‌نیازها</h2>
        <p class="text-sm text-gray-600">{{ $achievement->requirements }}</p>
    </div>
    @endif

    {{-- Tasks --}}
    @if($achievement->tasks && $achievement->tasks->count())
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">وظایف</h2>
        <div class="space-y-4">
            @foreach($achievement->tasks as $task)
            @php
                $progress = $taskProgress->get($task->id);
                $completed = $progress && $progress->is_completed;
                $percent = $progress ? ($progress->current_value / max($progress->target_value, 1) * 100) : 0;
            @endphp
            <div class="flex items-start gap-4">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                    {{ $completed ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                    @if($completed)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    @else
                    <span class="text-xs font-medium">{{ $loop->index + 1 }}</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium {{ $completed ? 'text-gray-500 line-through' : 'text-gray-900' }}">{{ $task->title }}</p>
                    @if($task->description)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $task->description }}</p>
                    @endif
                    @if(!$completed && $progress)
                    <div class="flex items-center gap-3 mt-2">
                        <div class="flex-1 bg-gray-200 rounded-full h-1.5 max-w-xs">
                            <div class="bg-indigo-500 rounded-full h-1.5" style="width: {{ min($percent, 100) }}%"></div>
                        </div>
                        <span class="text-xs text-gray-400">{{ $progress->current_value ?? 0 }} / {{ $progress->target_value ?? '?' }}</span>
                    </div>
                    @endif
                    @if($task->points)
                    <span class="text-xs text-indigo-500 mt-1 inline-block">+{{ $task->points }} امتیاز</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
