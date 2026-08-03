@props(['video', 'cardView' => [], 'userAccess' => false, 'watchHistory' => null, 'index' => 0])

@php
    $cv = $cardView;
    $saleType = $cv['saleType'] ?? null;
    $isAccessible = $cv['isAccessible'] ?? $userAccess;
    $watchedPercent = $watchHistory ? (float)($watchHistory->highest_watched_percentage ?? 0) : 0;
    $isCompleted = $watchHistory && $watchHistory->completed_at;
    $difficultyLabels = ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'];
    $difficultyColors = [
        'beginner' => 'bg-emerald-500/90',
        'intermediate' => 'bg-amber-500/90',
        'advanced' => 'bg-red-500/90',
    ];
    $delay = min($index * 50, 400);
    $isFree = $video->is_free;
    $isStandalonePaid = $saleType === 'standalone_paid';
    $isPackageVideo = $saleType === 'package_video';
    $showBadge = !$isAccessible || $isFree;
    $visibleCategories = $video->categories->take(3);
    $remainingCategories = max($video->categories->count() - 3, 0);
@endphp

<a href="{{ route('videos.show', $video->slug) }}"
   class="video-card group relative flex flex-col bg-[#181b22] rounded-2xl overflow-hidden border border-white/5 hover:border-white/10 hover:shadow-xl hover:shadow-black/20 transition-all duration-300 hover:-translate-y-1 focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-[#111214]{{ $isCompleted ? ' vc-completed' : '' }}"
   style="animation-delay: {{ $delay }}ms"
   role="article"
   aria-label="{{ $video->title }}"
   tabindex="0">

    {{-- Media Area --}}
    <div class="relative aspect-video bg-white/5 overflow-hidden vc-media">
        @if($video->thumbnail_path)
            <img src="{{ asset('uploads/' . $video->thumbnail_path) }}"
                 alt="{{ $video->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                 loading="lazy"
                 width="640" height="360">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-white/5 via-white/[0.02] to-white/5">
                <svg class="w-14 h-14 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        @endif

        {{-- Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        {{-- Play Button --}}
        @if($isFree || $isAccessible)
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-14 h-14 rounded-full bg-red-600/90 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 scale-75 group-hover:scale-100 transition-all duration-300 shadow-xl shadow-red-600/30">
                    <svg class="w-6 h-6 text-white mr-[-2px]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
            </div>
        @else
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-14 h-14 rounded-full bg-black/60 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 scale-75 group-hover:scale-100 transition-all duration-300 shadow-xl border border-white/10">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
            </div>
        @endif

        {{-- Badges --}}
        <div class="absolute top-2.5 right-2.5 flex items-center gap-1.5">
            @if($isFree)
                <span class="px-2.5 py-1 rounded-lg bg-emerald-500/90 backdrop-blur-sm text-white text-[11px] font-bold shadow-sm flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    رایگان
                </span>
            @elseif(!$isAccessible)
                @if($isStandalonePaid)
                    <span class="px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-sm text-white text-[11px] font-bold shadow-sm flex items-center gap-1 border border-white/10">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        قفل شده
                    </span>
                @elseif($isPackageVideo)
                    <span class="px-2.5 py-1 rounded-lg bg-amber-500/20 backdrop-blur-sm text-amber-400 text-[11px] font-bold shadow-sm flex items-center gap-1 border border-amber-500/30">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        داخل پکیج
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-sm text-white text-[11px] font-bold shadow-sm flex items-center gap-1 border border-white/10">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        قفل شده
                    </span>
                @endif
            @endif
        </div>

        <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
            @if(!empty($video->difficulty) && isset($difficultyLabels[$video->difficulty]))
                <span class="px-2.5 py-1 rounded-lg {{ $difficultyColors[$video->difficulty] ?? 'bg-gray-500/90' }} backdrop-blur-sm text-white text-[11px] font-bold shadow-sm">
                    {{ $difficultyLabels[$video->difficulty] }}
                </span>
            @endif
        </div>

        {{-- Duration Badge --}}
        @if($video->formatted_duration)
            <span class="absolute bottom-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-black/70 backdrop-blur-sm text-white text-[11px] font-medium shadow-sm border border-white/10">
                {{ $video->formatted_duration }}
            </span>
        @endif

        {{-- Completed Overlay (premium dimmed check) --}}
        @if($isCompleted)
            <div class="vc-complete" aria-hidden="true">
                <span class="vc-complete-halo"></span>
                <span class="vc-complete-mark">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
        @endif
    </div>

    {{-- Watch Progress Bar --}}
    @if($watchHistory && $watchedPercent > 0)
        <div class="h-1 bg-white/5 relative" role="progressbar" aria-valuenow="{{ round($watchedPercent) }}" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full transition-all duration-500 {{ $isCompleted ? 'bg-emerald-500' : 'bg-gradient-to-l from-red-500 to-red-600' }}"
                 style="width: {{ round($watchedPercent) }}%"></div>
        </div>
    @endif

    {{-- Metadata --}}
    <div class="flex-1 p-4 flex flex-col">
        <h3 class="font-black text-white text-base leading-relaxed line-clamp-2 group-hover:text-red-400 transition-colors duration-200">
            {{ $video->title }}
        </h3>

        {{-- Price row for standalone paid videos --}}
        @if($isStandalonePaid && !empty($cv['formattedPriceFull']))
            <div class="mt-2.5">
                <span class="text-lg font-black text-red-400">{{ $cv['formattedPriceFull'] }}</span>
            </div>
        @elseif($isPackageVideo && ($cv['associatedPackage'] ?? null))
            @php $pkg = $cv['associatedPackage']; @endphp
            <div class="mt-2.5">
                <div class="flex items-center gap-1.5 {{ $isAccessible ? 'text-emerald-400' : 'text-red-400' }}">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-black">{{ $isAccessible ? 'داخل پکیج' : 'فقط داخل پکیج' }}</span>
                </div>
                <div class="mt-1 text-[11px] font-medium text-gray-400 truncate" dir="rtl">
                    دسترسی با پکیج {{ $pkg->name }}
                </div>
            </div>
        @endif

        <div class="mt-auto pt-3.5 flex items-center flex-wrap gap-1.5 text-[11px] text-gray-500">
            @if($video->categories->count() > 0)
                @foreach($visibleCategories as $category)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-white/5 border border-white/5 text-[11px] font-medium text-gray-400 group-hover:border-red-500/25 group-hover:text-gray-300 transition-colors">
                        {{ $category->name }}
                    </span>
                @endforeach
                @if($remainingCategories > 0)
                    <span class="inline-flex items-center px-1.5 text-[11px] font-bold text-gray-500" aria-hidden="true">…</span>
                @endif
            @endif

            @php $trainerName = $video->trainer_display_name; @endphp
            @if($trainerName)
                <span class="inline-flex items-center gap-1 mr-1">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="truncate max-w-[80px]">{{ $trainerName }}</span>
                </span>
            @endif

            @if($isCompleted)
                <span class="inline-flex items-center gap-1 text-emerald-400 font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    تکمیل شده
                </span>
            @endif
        </div>
    </div>
</a>

@once
@push('styles')
<style>
/* Completed-video overlay (premium dimmed check). */
.video-card.vc-completed .vc-media {
    filter: blur(2px) saturate(0.85);
    opacity: 0.62;
    transition: filter 220ms ease, opacity 220ms ease;
}
.video-card.vc-completed:hover .vc-media,
.video-card.vc-completed:focus-within .vc-media {
    filter: none;
    opacity: 1;
}
.vc-complete {
    position: absolute; inset: 0; z-index: 2;
    display: flex; align-items: center; justify-content: center;
    background: rgba(7, 9, 13, 0.32);
    pointer-events: none;
    transition: opacity 220ms ease, background-color 220ms ease;
}
.vc-complete-halo {
    position: absolute; width: 84px; height: 84px; border-radius: 50%;
    background: radial-gradient(circle, rgba(34, 197, 94, 0.28) 0%, rgba(34, 197, 94, 0.05) 55%, transparent 72%);
    filter: blur(12px);
}
.vc-complete-mark {
    position: relative; width: 52px; height: 52px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: rgba(10, 16, 13, 0.92);
    border: 2px solid rgba(34, 197, 94, 0.8);
    color: #22c55e;
    box-shadow: 0 0 24px rgba(34, 197, 94, 0.2);
    transition: transform 220ms ease;
}
.video-card.vc-completed:hover .vc-complete,
.video-card.vc-completed:focus-within .vc-complete {
    opacity: 0;
    background-color: transparent;
}
.video-card.vc-completed:hover .vc-complete-mark,
.video-card.vc-completed:focus-within .vc-complete-mark {
    transform: scale(1.06);
}
@media (prefers-reduced-motion: reduce) {
    .video-card.vc-completed .vc-media,
    .vc-complete,
    .vc-complete-mark {
        transition: none !important;
        transform: none !important;
    }
    .video-card.vc-completed .vc-media { filter: none; opacity: 1; }
    .vc-complete { opacity: 0; background-color: transparent; }
}
@media (hover: none) {
    .video-card.vc-completed .vc-media { opacity: 0.85; filter: none; }
    .vc-complete { background: rgba(7, 9, 13, 0.15); }
    .vc-complete-halo { width: 64px; height: 64px; }
    .vc-complete-mark { width: 40px; height: 40px; }
}
</style>
@endpush
@endonce
