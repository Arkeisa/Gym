@extends('layouts.member')

@section('title', 'مرکز عملکرد ورزشکار')

@section('content')
{{-- ====================================================================
     ATHLETE PERFORMANCE COMMAND CENTER
     Premium dark immersive dashboard — Homepage design DNA
     ==================================================================== }}



{{-- ── Immersive Page Canvas ────────────────────────────────────────── --}}
<div class="apcc-page">

    {{-- Background Layers --}}
    <div class="apcc-bg-base" aria-hidden="true"></div>
    <div class="apcc-bg-glow apcc-bg-glow--primary" aria-hidden="true"></div>
    <div class="apcc-bg-glow apcc-bg-glow--secondary" aria-hidden="true"></div>
    <div class="apcc-bg-grid" aria-hidden="true"></div>
    <div class="apcc-bg-noise" aria-hidden="true"></div>

    <div class="relative max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">

        {{-- ================================================================
             A. FULL-WIDTH ATHLETE IDENTITY HERO
             ================================================================ --}}
        <section class="apcc-hero" role="banner" aria-label=" هویت ورزشکار">
            <div class="apcc-hero-inner">
                {{-- Content Side (RTL: right) --}}
                <div class="apcc-hero-content">
                    {{-- Status Badge --}}
                    @if($activeSubscription)
                        <div class="apcc-hero-badge apcc-hero-badge--active">
                            <span class="apcc-hero-badge-dot"></span>
                            عضویت فعال
                        </div>
                    @else
                        <div class="apcc-hero-badge apcc-hero-badge--inactive">
                            بدون عضویت فعال
                        </div>
                    @endif

                    {{-- Athlete Name --}}
                    <h1 class="apcc-hero-name">
                        {{ $user->display_name }}
                    </h1>
                    @if($user->athlete_name && $user->athlete_name !== $user->name)
                        <p class="apcc-hero-alias">{{ $user->athlete_name }}</p>
                    @endif

                    {{-- Identity Chips --}}
                    <div class="apcc-hero-chips">
                        @if($profile->fitness_goal ?? null)
                            <span class="apcc-chip apcc-chip--brand">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                {{ $profile->fitness_goal }}
                            </span>
                        @endif
                        @if($profile->experience_level ?? null)
                            <span class="apcc-chip apcc-chip--accent">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                {{ ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'][$profile->experience_level] ?? $profile->experience_level }}
                            </span>
                        @endif
                        @if($profile->birth_date ?? null)
                            <span class="apcc-chip apcc-chip--ghost">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ \Morilog\Jalali\Jalalian::fromCarbon($profile->birth_date)->format('Y/m/d') }}
                            </span>
                        @endif
                    </div>

                    {{-- Bio --}}
                    @if($profile->bio ?? null)
                        <p class="apcc-hero-bio">{{ $profile->bio }}</p>
                    @endif

                    {{-- Physical Metrics Inline --}}
                    <div class="apcc-hero-metrics">
                        @if($profile->height ?? null)
                            <div class="apcc-hero-metric">
                                <span class="apcc-hero-metric-val">{{ $profile->height }}</span>
                                <span class="apcc-hero-metric-lbl">سانتی‌متر</span>
                            </div>
                        @endif
                        @if($profile->current_weight ?? null)
                            <div class="apcc-hero-metric">
                                <span class="apcc-hero-metric-val">{{ $profile->current_weight }}</span>
                                <span class="apcc-hero-metric-lbl">کیلوگرم فعلی</span>
                            </div>
                        @endif
                        @if($profile->starting_weight ?? null)
                            <div class="apcc-hero-metric apcc-hero-metric--muted">
                                <span class="apcc-hero-metric-val">{{ $profile->starting_weight }}</span>
                                <span class="apcc-hero-metric-lbl">وزن شروع</span>
                            </div>
                        @endif
                        @if($weightDiff !== null && $weightDiff != 0)
                            <div class="apcc-hero-metric {{ $weightDiff < 0 ? 'apcc-hero-metric--success' : 'apcc-hero-metric--warn' }}">
                                <span class="apcc-hero-metric-val">{{ $weightDiff > 0 ? '+' : '' }}{{ $weightDiff }}</span>
                                <span class="apcc-hero-metric-lbl">تغییر کیلو</span>
                            </div>
                        @endif
                    </div>

                    {{-- Edit Action --}}
                    <div class="apcc-hero-actions">
                        <a href="{{ route('member.profile.edit') }}" class="apcc-btn apcc-btn--outline-hero">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            ویرایش پروفایل
                        </a>
                        {{-- Profile Completion --}}
                        <div class="apcc-hero-completion">
                            <div class="apcc-hero-completion-ring" aria-hidden="true">
                                <svg viewBox="0 0 44 44">
                                    <circle cx="22" cy="22" r="18" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="3"/>
                                    <circle cx="22" cy="22" r="18" fill="none" stroke="{{ $profileCompletion['is_complete'] ? '#22c55e' : '#dc2626' }}" stroke-width="3" stroke-linecap="round"
                                        stroke-dasharray="{{ round(2 * 3.14159 * 18) }}"
                                        stroke-dashoffset="{{ round(2 * 3.14159 * 18 * (1 - $profileCompletion['percent'] / 100)) }}"
                                        transform="rotate(-90 22 22)"/>
                                </svg>
                                <span class="apcc-hero-completion-pct">{{ $profileCompletion['percent'] }}%</span>
                            </div>
                            <span class="apcc-hero-completion-label">
                                {{ $profileCompletion['is_complete'] ? 'پروفایل کامل' : ($profileCompletion['total'] - $profileCompletion['filled']) . ' فیلد باقی‌مانده' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Avatar Side (RTL: left) --}}
                <div class="apcc-hero-avatar-area">
                    <div class="apcc-hero-avatar-frame">
                        @if($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}" alt="آواتار {{ $user->display_name }}" class="apcc-hero-avatar-img" width="144" height="144" loading="eager">
                        @else
                            <div class="apcc-hero-avatar-fallback">
                                <span>{{ mb_substr($user->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div class="apcc-hero-avatar-ring" aria-hidden="true"></div>
                        <div class="apcc-hero-avatar-glow" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
            {{-- Hero accent line --}}
            <div class="apcc-hero-accent" aria-hidden="true"></div>
        </section>

        {{-- ================================================================
             B. CURRENT PROGRAM + MEMBERSHIP
             ================================================================ --}}
        @if($activeSubscription)
            @php
                $pkg = $activeSubscription->package;
            @endphp
            <section class="apcc-section" aria-label="برنامه فعال">
                <div class="apcc-program-card">
                    <div class="apcc-program-accent" aria-hidden="true"></div>
                    <div class="apcc-program-inner">
                        <div class="apcc-program-main">
                            <div class="apcc-program-icon">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div class="apcc-program-info">
                                <h2 class="apcc-program-title">{{ $pkg->name ?? 'عضویت فعال' }}</h2>
                                <div class="apcc-program-meta">
                                    <span class="apcc-program-meta-item">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        شروع: {{ \Morilog\Jalali\Jalalian::fromCarbon($activeSubscription->starts_at)->format('Y/m/d') }}
                                    </span>
                                    @if($activeSubscription->ends_at)
                                        <span class="apcc-program-meta-item">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            پایان: {{ \Morilog\Jalali\Jalalian::fromCarbon($activeSubscription->ends_at)->format('Y/m/d') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="apcc-program-stats">
                            @if($totalAccessibleVideos > 0)
                                <div class="apcc-program-stat">
                                    <span class="apcc-program-stat-val">{{ $totalAccessibleVideos }}</span>
                                    <span class="apcc-program-stat-lbl">ویدیو</span>
                                </div>
                            @endif
                            @if($daysRemaining !== null)
                                <div class="apcc-program-stat {{ $daysRemaining <= 7 ? 'apcc-program-stat--warn' : 'apcc-program-stat--ok' }}">
                                    <span class="apcc-program-stat-val">{{ $daysRemaining }}</span>
                                    <span class="apcc-program-stat-lbl">روز باقی‌مانده</span>
                                </div>
                            @endif
                            <div class="apcc-program-stat">
                                <span class="apcc-program-stat-val">{{ $completedVideosCount }}</span>
                                <span class="apcc-program-stat-lbl">تکمیل شده</span>
                            </div>
                        </div>
                    </div>

                    {{-- Subscription Progress --}}
                    @if($daysRemaining !== null)
                    <div class="apcc-program-progress">
                        <div class="apcc-progress-bar apcc-progress-bar--green">
                            <div class="apcc-progress-fill" style="width: {{ $subscriptionProgress }}%"></div>
                        </div>
                    </div>
                    @endif

                    {{-- Actions --}}
                    <div class="apcc-program-actions">
                        <a href="{{ route('videos.index') }}" class="apcc-btn apcc-btn--primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            ادامه تمرین
                        </a>
                        <a href="{{ route('packages.index') }}" class="apcc-btn apcc-btn--ghost-light">مشاهده پکیج‌ها</a>
                    </div>
                </div>
            </section>
        @else
            {{-- No Package: Premium Discovery State --}}
            <section class="apcc-section" aria-label="پکیج تمرینی">
                <div class="apcc-discovery-card">
                    <div class="apcc-discovery-inner">
                        <div class="apcc-discovery-icon" aria-hidden="true">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h2 class="apcc-discovery-title">سفر تمرینی خود را شروع کنید</h2>
                        <p class="apcc-discovery-desc">
                            با انتخاب یک پکیج تمرینی، به صدها ویدیوی حرفه‌ای و برنامه‌های اختصاصی دسترسی پیدا کنید.
                        </p>
                        <div class="apcc-discovery-actions">
                            <a href="{{ route('packages.index') }}" class="apcc-btn apcc-btn--primary apcc-btn--lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                کشف پکیج‌ها
                            </a>
                            @if($totalAccessibleVideos > 0)
                                <a href="{{ route('videos.index') }}" class="apcc-btn apcc-btn--outline-discovery">
                                    مشاهده ویدیوهای رایگان
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="apcc-discovery-decor" aria-hidden="true">
                        <svg class="w-32 h-32 opacity-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
            </section>
        @endif

        {{-- ================================================================
             C. NEXT BEST ACTION (single focused)
             ================================================================ --}}
        @if($nextBestAction)
        <section class="apcc-section" aria-label="اقدام بعدی">
            <a href="{{ $nextBestAction['route'] }}" class="apcc-action-banner apcc-action-banner--{{ $nextBestAction['color'] }}">
                <div class="apcc-action-banner-icon">
                    @if($nextBestAction['type'] === 'profile')
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    @elseif($nextBestAction['type'] === 'continue_watching')
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($nextBestAction['type'] === 'photo')
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    @elseif($nextBestAction['type'] === 'package')
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    @endif
                </div>
                <div class="apcc-action-banner-text">
                    <h3 class="apcc-action-banner-title">{{ $nextBestAction['title'] }}</h3>
                    <p class="apcc-action-banner-desc">{{ $nextBestAction['desc'] }}</p>
                </div>
                <span class="apcc-action-banner-cta">
                    {{ $nextBestAction['routeLabel'] }}
                    <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>
        </section>
        @endif

        {{-- ================================================================
             D. CONTENT BENTO GRID
             ================================================================ --}}
        <div class="apcc-bento">

            {{-- ── D1. Continue Watching (Primary) ── --}}
            @if($continueWatching->count())
            <div class="apcc-bento-card apcc-bento-card--wide">
                <div class="apcc-bento-header">
                    <h2 class="apcc-bento-title">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        ادامه تماشا
                    </h2>
                    <a href="{{ route('videos.index') }}" class="apcc-bento-link">مشاهده همه</a>
                </div>
                <div class="apcc-bento-body">
                    <div class="apcc-continue-grid">
                        @foreach($continueWatching as $history)
                            @if($history->video)
                                @php $progress = round($history->highest_watched_percentage ?? 0); @endphp
                                <a href="{{ route('videos.show', $history->video->slug) }}" class="apcc-video-item">
                                    <div class="apcc-video-thumb">
                                        @if($history->video->thumbnail_url)
                                            <img src="{{ $history->video->thumbnail_url }}" alt="{{ $history->video->title }}" class="apcc-video-thumb-img" loading="lazy" width="240" height="135">
                                        @else
                                            <div class="apcc-video-thumb-placeholder">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                                            </div>
                                        @endif
                                        <div class="apcc-video-play-overlay">
                                            <div class="apcc-video-play-btn">
                                                <svg class="w-5 h-5 text-red-600 mr-[-2px]" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            </div>
                                        </div>
                                        @if($history->video->formatted_duration)
                                            <span class="apcc-video-duration">{{ $history->video->formatted_duration }}</span>
                                        @endif
                                    </div>
                                    <div class="apcc-video-info">
                                        <h3 class="apcc-video-title">{{ $history->video->title }}</h3>
                                        <div class="apcc-video-progress">
                                            <div class="apcc-progress-bar apcc-progress-bar--red apcc-progress-bar--sm">
                                                <div class="apcc-progress-fill" style="width: {{ $progress }}%"></div>
                                            </div>
                                            <span class="apcc-video-progress-text">{{ $progress }}%</span>
                                        </div>
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- ── D2. Body Progress ── --}}
            @if(($profile->current_weight ?? null) || ($profile->starting_weight ?? null) || $totalPhotosCount > 0)
            <div class="apcc-bento-card">
                <div class="apcc-bento-header">
                    <h2 class="apcc-bento-title">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        پیشرفت بدنی
                    </h2>
                    <a href="{{ route('member.profile.photos') }}" class="apcc-bento-link">آلبوم عکس</a>
                </div>
                <div class="apcc-bento-body">
                    <div class="apcc-progress-tiles">
                        @if($profile->starting_weight ?? null)
                            <div class="apcc-ptile">
                                <span class="apcc-ptile-val">{{ $profile->starting_weight }}</span>
                                <span class="apcc-ptile-lbl">وزن شروع</span>
                            </div>
                        @endif
                        @if($profile->current_weight ?? null)
                            <div class="apcc-ptile apcc-ptile--highlight">
                                <span class="apcc-ptile-val">{{ $profile->current_weight }}</span>
                                <span class="apcc-ptile-lbl">وزن فعلی</span>
                            </div>
                        @endif
                        @if($weightDiff !== null)
                            <div class="apcc-ptile {{ $weightDiff < 0 ? 'apcc-ptile--success' : ($weightDiff > 0 ? 'apcc-ptile--warn' : '') }}">
                                <span class="apcc-ptile-val">{{ $weightDiff > 0 ? '+' : '' }}{{ $weightDiff }}</span>
                                <span class="apcc-ptile-lbl">تغییر (کیلو)</span>
                            </div>
                        @endif
                        <div class="apcc-ptile apcc-ptile--photo">
                            <span class="apcc-ptile-val">{{ $totalPhotosCount }}</span>
                            <span class="apcc-ptile-lbl">عکس پیشرفت</span>
                        </div>
                    </div>
                    <div class="apcc-ptile-actions">
                        <a href="{{ route('member.profile.photos') }}" class="apcc-btn apcc-btn--sm apcc-btn--outline-light">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            مشاهده آلبوم
                        </a>
                    </div>
                </div>
            </div>
            @endif

            {{-- ── D3. Package Progress (if multiple packages) ── --}}
            @if($activePackages->count() > 0)
            <div class="apcc-bento-card apcc-bento-card--wide">
                <div class="apcc-bento-header">
                    <h2 class="apcc-bento-title">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        پیشرفت پکیج‌ها
                    </h2>
                </div>
                <div class="apcc-bento-body">
                    <div class="apcc-pkg-progress-list">
                        @foreach($activePackages as $pkg)
                            @php $pp = $packagesProgress[$pkg->id] ?? ['total' => 0, 'completed' => 0, 'percent' => 0]; @endphp
                            <div class="apcc-pkg-progress-item">
                                <div class="apcc-pkg-progress-head">
                                    <h3 class="apcc-pkg-progress-name">{{ $pkg->name }}</h3>
                                    <span class="apcc-pkg-progress-pct">{{ $pp['percent'] }}%</span>
                                </div>
                                <div class="apcc-pkg-progress-bar-wrap">
                                    <div class="apcc-progress-bar">
                                        <div class="apcc-progress-fill" style="width: {{ $pp['percent'] }}%"></div>
                                    </div>
                                </div>
                                <div class="apcc-pkg-progress-meta">
                                    <span>{{ $pp['completed'] }} / {{ $pp['total'] }} ویدیو</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- ── D4. Metrics Bento ── --}}
            <div class="apcc-bento-card apcc-bento-metrics">
                <div class="apcc-metric-tile apcc-metric-tile--primary">
                    <div class="apcc-metric-tile-icon apcc-metric-tile-icon--red">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="apcc-metric-tile-num">{{ $totalAccessibleVideos }}</span>
                    <span class="apcc-metric-tile-lbl">ویدیو در دسترس</span>
                </div>
                <div class="apcc-metric-tile">
                    <div class="apcc-metric-tile-icon apcc-metric-tile-icon--green">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="apcc-metric-tile-num">{{ $completedVideosCount }}</span>
                    <span class="apcc-metric-tile-lbl">تکمیل شده</span>
                </div>
                <div class="apcc-metric-tile">
                    <div class="apcc-metric-tile-icon apcc-metric-tile-icon--purple">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="apcc-metric-tile-num">{{ $totalPhotosCount }}</span>
                    <span class="apcc-metric-tile-lbl">عکس پیشرفت</span>
                </div>
                <div class="apcc-metric-tile">
                    <div class="apcc-metric-tile-icon apcc-metric-tile-icon--{{ $profileCompletion['is_complete'] ? 'green' : 'muted' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="apcc-metric-tile-num">{{ $profileCompletion['percent'] }}<span class="apcc-metric-tile-pct">%</span></span>
                    <span class="apcc-metric-tile-lbl">پروفایل</span>
                </div>
            </div>
        </div>

        {{-- ================================================================
             E. QUICK NAVIGATION DOCK
             ================================================================ --}}
        <section class="apcc-section" aria-label="دسترسی سریع">
            <div class="apcc-nav-dock">
                <a href="{{ route('videos.index') }}" class="apcc-nav-item">
                    <div class="apcc-nav-icon apcc-nav-icon--red">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">ویدیوها</span>
                        <span class="apcc-nav-meta">{{ $totalAccessibleVideos }} ویدیو</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('packages.index') }}" class="apcc-nav-item">
                    <div class="apcc-nav-icon apcc-nav-icon--blue">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">پکیج‌ها</span>
                        <span class="apcc-nav-meta">مشاهده برنامه‌ها</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('member.profile.edit') }}" class="apcc-nav-item">
                    <div class="apcc-nav-icon apcc-nav-icon--gray">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">پروفایل</span>
                        <span class="apcc-nav-meta">ویرایش اطلاعات</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('member.profile.photos') }}" class="apcc-nav-item">
                    <div class="apcc-nav-icon apcc-nav-icon--purple">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">عکس پیشرفت</span>
                        <span class="apcc-nav-meta">{{ $totalPhotosCount }} عکس</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('member.orders.index') }}" class="apcc-nav-item">
                    <div class="apcc-nav-icon apcc-nav-icon--amber">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">سفارشات</span>
                        <span class="apcc-nav-meta">تاریخچه خرید</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </section>

    </div>
</div>
@endsection

@push('styles')
<style>
/* ================================================================
   ATHLETE PERFORMANCE COMMAND CENTER
   Dark immersive canvas • Homepage DNA • Premium athletic feel
   ================================================================ */

/* ── Reset & Page Canvas ──────────────────────────── */
.apcc-page {
    position: relative;
    min-height: calc(100vh - 4rem);
    margin: -1.5rem -2rem;
    padding: 2rem 2rem 3rem;
    overflow: hidden;
    background: #0c0d10;
    color: #e2e8f0;
    font-feature-settings: 'tnum';
}
@media (min-width: 640px) { .apcc-page { margin: -1.5rem -2.5rem; padding: 2.5rem 2.5rem 3rem; } }
@media (min-width: 1024px) { .apcc-page { margin: -1.5rem -3rem; padding: 2.5rem 3rem 4rem; } }

/* ── Background Layers ────────────────────────────── */
.apcc-bg-base {
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 15% -10%, rgba(220, 38, 38, 0.08) 0%, transparent 55%),
        radial-gradient(ellipse 60% 50% at 85% 110%, rgba(99, 102, 241, 0.05) 0%, transparent 55%),
        radial-gradient(ellipse 40% 30% at 50% 50%, rgba(220, 38, 38, 0.02) 0%, transparent 70%);
    pointer-events: none; z-index: 0;
}
.apcc-bg-glow {
    position: absolute; border-radius: 50%; filter: blur(100px); pointer-events: none; z-index: 0;
}
.apcc-bg-glow--primary {
    width: 500px; height: 500px; top: -150px; left: -100px;
    background: rgba(220, 38, 38, 0.07);
}
.apcc-bg-glow--secondary {
    width: 400px; height: 400px; bottom: -100px; right: -80px;
    background: rgba(99, 102, 241, 0.04);
}
.apcc-bg-grid {
    position: absolute; inset: 0;
    opacity: 0.03;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23dc2626' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none; z-index: 0;
}
.apcc-bg-noise {
    position: absolute; inset: 0;
    opacity: 0.015;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
    background-repeat: repeat; background-size: 256px 256px;
    pointer-events: none; z-index: 0;
}

/* ── Section Spacing ──────────────────────────────── */
.apcc-section { position: relative; z-index: 1; margin-bottom: 1.5rem; }
@media (min-width: 640px) { .apcc-section { margin-bottom: 2rem; } }

/* ================================================================
   A. ATHLETE IDENTITY HERO
   ================================================================ */
.apcc-hero {
    position: relative; z-index: 1;
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.12) 0%, rgba(15, 15, 20, 0.95) 30%, rgba(12, 13, 16, 0.98) 100%);
    border: 1px solid rgba(220, 38, 38, 0.15);
    border-radius: 1.25rem;
    overflow: hidden;
    margin-bottom: 1.5rem;
    backdrop-filter: blur(12px);
}
@media (min-width: 640px) { .apcc-hero { border-radius: 1.5rem; margin-bottom: 2rem; } }
.apcc-hero-inner {
    display: flex; flex-direction: column-reverse; gap: 1.5rem;
    padding: 1.5rem;
}
@media (min-width: 640px) { .apcc-hero-inner { flex-direction: row; align-items: center; gap: 2rem; padding: 2rem; } }
@media (min-width: 1024px) { .apcc-hero-inner { gap: 2.5rem; padding: 2.5rem; } }
.apcc-hero-content { flex: 1; min-width: 0; }
.apcc-hero-accent {
    height: 3px;
    background: linear-gradient(90deg, #dc2626, #7c3aed, #dc2626);
    opacity: 0.8;
}

/* Hero Badge */
.apcc-hero-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 4px 14px; border-radius: 9999px;
    font-size: 0.75rem; font-weight: 700;
    margin-bottom: 0.75rem;
}
.apcc-hero-badge--active { background: rgba(34, 197, 94, 0.15); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.2); }
.apcc-hero-badge--inactive { background: rgba(255, 255, 255, 0.06); color: #94a3b8; border: 1px solid rgba(255, 255, 255, 0.08); }
.apcc-hero-badge-dot {
    width: 7px; height: 7px; border-radius: 50%; background: currentColor;
    animation: apcc-pulse 2s infinite;
}
@keyframes apcc-pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.35; } }

/* Hero Name */
.apcc-hero-name {
    font-size: 1.75rem; font-weight: 800; color: #f8fafc;
    line-height: 1.3; letter-spacing: -0.01em;
}
@media (min-width: 640px) { .apcc-hero-name { font-size: 2rem; } }
@media (min-width: 1024px) { .apcc-hero-name { font-size: 2.25rem; } }
.apcc-hero-alias {
    font-size: 0.875rem; color: #94a3b8; margin-top: 0.25rem; font-weight: 500;
}

/* Hero Chips */
.apcc-hero-chips { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.75rem; }
.apcc-chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px; border-radius: 9999px;
    font-size: 0.7rem; font-weight: 600; white-space: nowrap;
}
.apcc-chip--brand { background: rgba(220, 38, 38, 0.15); color: #f87171; border: 1px solid rgba(220, 38, 38, 0.2); }
.apcc-chip--accent { background: rgba(234, 179, 8, 0.12); color: #fbbf24; border: 1px solid rgba(234, 179, 8, 0.15); }
.apcc-chip--ghost { background: rgba(255, 255, 255, 0.05); color: #94a3b8; border: 1px solid rgba(255, 255, 255, 0.08); }

/* Hero Bio */
.apcc-hero-bio {
    font-size: 0.875rem; color: #94a3b8; line-height: 1.7;
    margin-top: 0.75rem; max-width: 520px;
}

/* Hero Physical Metrics */
.apcc-hero-metrics {
    display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1rem;
}
.apcc-hero-metric {
    text-align: center; padding: 0.5rem 0.75rem;
    background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.75rem; min-width: 72px;
}
.apcc-hero-metric--muted { opacity: 0.6; }
.apcc-hero-metric--success .apcc-hero-metric-val { color: #22c55e; }
.apcc-hero-metric--warn .apcc-hero-metric-val { color: #fbbf24; }
.apcc-hero-metric-val {
    display: block; font-size: 1.125rem; font-weight: 800; color: #f1f5f9; line-height: 1.3;
    font-variant-numeric: tabular-nums;
}
.apcc-hero-metric-lbl {
    display: block; font-size: 0.6rem; font-weight: 500; color: #64748b; margin-top: 1px;
}

/* Hero Actions */
.apcc-hero-actions {
    display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-top: 1.25rem;
}
.apcc-hero-completion { display: flex; align-items: center; gap: 0.625rem; }
.apcc-hero-completion-ring { position: relative; width: 44px; height: 44px; flex-shrink: 0; }
.apcc-hero-completion-ring svg { width: 100%; height: 100%; }
.apcc-hero-completion-pct {
    position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
    font-size: 0.6rem; font-weight: 800; color: #e2e8f0;
}
.apcc-hero-completion-label { font-size: 0.7rem; color: #94a3b8; font-weight: 500; }

/* Hero Avatar */
.apcc-hero-avatar-area { flex-shrink: 0; display: flex; justify-content: center; }
@media (min-width: 640px) { .apcc-hero-avatar-area { justify-content: flex-start; } }
.apcc-hero-avatar-frame { position: relative; width: 120px; height: 120px; }
@media (min-width: 640px) { .apcc-hero-avatar-frame { width: 144px; height: 144px; } }
.apcc-hero-avatar-img {
    width: 100%; height: 100%; border-radius: 50%; object-fit: cover;
    border: 3px solid rgba(220, 38, 38, 0.3);
    box-shadow: 0 0 30px rgba(220, 38, 38, 0.15);
}
.apcc-hero-avatar-fallback {
    width: 100%; height: 100%; border-radius: 50%;
    background: linear-gradient(135deg, #dc2626, #991b1b);
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem; font-weight: 800; color: #fff;
    border: 3px solid rgba(220, 38, 38, 0.3);
    box-shadow: 0 0 30px rgba(220, 38, 38, 0.15);
}
.apcc-hero-avatar-ring {
    position: absolute; inset: -6px; border-radius: 50%;
    border: 2px solid rgba(220, 38, 38, 0.12);
    pointer-events: none;
}
.apcc-hero-avatar-glow {
    position: absolute; inset: -20px; border-radius: 50%;
    background: radial-gradient(circle, rgba(220, 38, 38, 0.08) 0%, transparent 70%);
    pointer-events: none; z-index: -1;
}

/* ================================================================
   B. CURRENT PROGRAM / MEMBERSHIP
   ================================================================ */
.apcc-program-card {
    position: relative; z-index: 1;
    background: linear-gradient(135deg, rgba(5, 150, 105, 0.08) 0%, rgba(12, 13, 16, 0.95) 40%);
    border: 1px solid rgba(5, 150, 105, 0.15);
    border-radius: 1.25rem; overflow: hidden;
    backdrop-filter: blur(8px);
}
@media (min-width: 640px) { .apcc-program-card { border-radius: 1.5rem; } }
.apcc-program-accent {
    height: 3px;
    background: linear-gradient(90deg, #059669, #22c55e, #059669);
}
.apcc-program-inner {
    padding: 1.25rem;
    display: flex; flex-direction: column; gap: 1rem;
}
@media (min-width: 640px) { .apcc-program-inner { flex-direction: row; align-items: center; justify-content: space-between; padding: 1.5rem; } }
.apcc-program-main { display: flex; align-items: center; gap: 1rem; }
.apcc-program-icon {
    width: 52px; height: 52px; border-radius: 1rem;
    background: rgba(5, 150, 105, 0.12); color: #22c55e;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.apcc-program-title { font-size: 1.125rem; font-weight: 800; color: #f8fafc; }
.apcc-program-meta { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.25rem; }
.apcc-program-meta-item {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 0.8rem; color: #94a3b8;
}
.apcc-program-stats { display: flex; gap: 0.75rem; }
.apcc-program-stat {
    text-align: center; padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.75rem;
}
.apcc-program-stat--ok { border-color: rgba(5, 150, 105, 0.2); }
.apcc-program-stat--warn { border-color: rgba(234, 179, 8, 0.2); background: rgba(234, 179, 8, 0.06); }
.apcc-program-stat-val {
    display: block; font-size: 1.25rem; font-weight: 800; color: #f1f5f9;
    font-variant-numeric: tabular-nums;
}
.apcc-program-stat-lbl { display: block; font-size: 0.65rem; color: #64748b; font-weight: 500; margin-top: 1px; }
.apcc-program-progress { padding: 0 1.25rem; }
@media (min-width: 640px) { .apcc-program-progress { padding: 0 1.5rem; } }
.apcc-program-actions {
    display: flex; flex-wrap: wrap; gap: 0.75rem;
    padding: 0 1.25rem 1.25rem;
}
@media (min-width: 640px) { .apcc-program-actions { padding: 0 1.5rem 1.5rem; } }

/* ── Discovery Card (No Package) ──────────────────── */
.apcc-discovery-card {
    position: relative; z-index: 1;
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.06) 0%, rgba(12, 13, 16, 0.95) 40%);
    border: 1px dashed rgba(220, 38, 38, 0.2);
    border-radius: 1.25rem; overflow: hidden;
}
@media (min-width: 640px) { .apcc-discovery-card { border-radius: 1.5rem; } }
.apcc-discovery-inner { padding: 2rem; text-align: center; position: relative; z-index: 1; }
.apcc-discovery-icon {
    width: 72px; height: 72px; border-radius: 1.25rem;
    background: rgba(220, 38, 38, 0.1); color: #dc2626;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1rem;
}
.apcc-discovery-title { font-size: 1.25rem; font-weight: 800; color: #f8fafc; margin-bottom: 0.5rem; }
.apcc-discovery-desc { font-size: 0.875rem; color: #94a3b8; max-width: 420px; margin: 0 auto 1.5rem; line-height: 1.7; }
.apcc-discovery-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem; }
.apcc-discovery-decor {
    position: absolute; bottom: -10px; left: -10px;
    pointer-events: none; z-index: 0;
}

/* ================================================================
   C. NEXT BEST ACTION
   ================================================================ */
.apcc-action-banner {
    display: flex; align-items: center; gap: 1rem;
    padding: 1rem 1.25rem; border-radius: 1rem;
    text-decoration: none;
    transition: all 160ms ease;
}
@media (min-width: 640px) { .apcc-action-banner { gap: 1.25rem; padding: 1.125rem 1.5rem; } }
.apcc-action-banner:hover { transform: translateY(-1px); }
.apcc-action-banner--info { background: rgba(37, 99, 235, 0.1); border: 1px solid rgba(37, 99, 235, 0.2); color: #93c5fd; }
.apcc-action-banner--info:hover { border-color: rgba(37, 99, 235, 0.35); }
.apcc-action-banner--warning { background: rgba(234, 179, 8, 0.08); border: 1px solid rgba(234, 179, 8, 0.2); color: #fde68a; }
.apcc-action-banner--warning:hover { border-color: rgba(234, 179, 8, 0.35); }
.apcc-action-banner--brand { background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.2); color: #fca5a5; }
.apcc-action-banner--brand:hover { border-color: rgba(220, 38, 38, 0.35); }
.apcc-action-banner-icon {
    width: 44px; height: 44px; border-radius: 0.75rem;
    background: rgba(255, 255, 255, 0.06);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.apcc-action-banner-text { flex: 1; min-width: 0; }
.apcc-action-banner-title { font-size: 0.9rem; font-weight: 700; color: #f1f5f9; }
.apcc-action-banner-desc { font-size: 0.75rem; color: #94a3b8; margin-top: 2px; }
.apcc-action-banner-cta {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 6px 14px; border-radius: 0.5rem;
    background: rgba(255, 255, 255, 0.06); color: #cbd5e1;
    font-size: 0.75rem; font-weight: 700; white-space: nowrap;
    transition: background-color 160ms ease; flex-shrink: 0;
}
.apcc-action-banner:hover .apcc-action-banner-cta { background: rgba(255, 255, 255, 0.1); }

/* ================================================================
   D. BENTO GRID
   ================================================================ */
.apcc-bento {
    position: relative; z-index: 1;
    display: grid; gap: 1rem;
    grid-template-columns: 1fr;
}
@media (min-width: 640px) { .apcc-bento { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .apcc-bento { grid-template-columns: 1.6fr 1fr; } }

.apcc-bento-card {
    background: rgba(20, 22, 28, 0.8);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 1rem; overflow: hidden;
    transition: border-color 200ms ease;
    backdrop-filter: blur(8px);
}
@media (min-width: 640px) { .apcc-bento-card { border-radius: 1.25rem; } }
.apcc-bento-card:hover { border-color: rgba(255, 255, 255, 0.1); }

.apcc-bento-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.25rem 0;
}
.apcc-bento-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.9rem; font-weight: 700; color: #e2e8f0;
}
.apcc-bento-link {
    font-size: 0.75rem; font-weight: 600; color: #dc2626;
    text-decoration: none; transition: color 160ms ease;
}
.apcc-bento-link:hover { color: #f87171; }
.apcc-bento-body { padding: 1rem 1.25rem 1.25rem; }

/* Continue Watching Grid */
.apcc-continue-grid {
    display: flex; gap: 0.75rem; overflow-x: auto;
    padding-bottom: 0.5rem; scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,0.1) transparent;
}
.apcc-continue-grid::-webkit-scrollbar { height: 3px; }
.apcc-continue-grid::-webkit-scrollbar-track { background: transparent; }
.apcc-continue-grid::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 3px; }

.apcc-video-item {
    flex-shrink: 0; width: 220px;
    background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.75rem; overflow: hidden;
    text-decoration: none; transition: all 180ms ease;
}
.apcc-video-item:hover { border-color: rgba(220, 38, 38, 0.3); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3); }
.apcc-video-thumb { position: relative; overflow: hidden; }
.apcc-video-thumb-img { width: 100%; height: 124px; object-fit: cover; display: block; }
.apcc-video-thumb-placeholder {
    width: 100%; height: 124px;
    background: rgba(255, 255, 255, 0.03);
    display: flex; align-items: center; justify-content: center; color: #475569;
}
.apcc-video-play-overlay {
    position: absolute; inset: 0;
    background: rgba(0, 0, 0, 0); display: flex; align-items: center; justify-content: center;
    transition: background-color 180ms ease;
}
.apcc-video-item:hover .apcc-video-play-overlay { background: rgba(0, 0, 0, 0.3); }
.apcc-video-play-btn {
    width: 40px; height: 40px; border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transform: scale(0.8);
    transition: all 180ms ease;
}
.apcc-video-item:hover .apcc-video-play-btn { opacity: 1; transform: scale(1); }
.apcc-video-duration {
    position: absolute; bottom: 6px; left: 6px;
    padding: 2px 8px; border-radius: 0.375rem;
    background: rgba(0, 0, 0, 0.75); color: #fff;
    font-size: 0.7rem; font-weight: 600; backdrop-filter: blur(4px);
}
.apcc-video-info { padding: 0.75rem; }
.apcc-video-title { font-size: 0.8rem; font-weight: 600; color: #e2e8f0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
.apcc-video-progress { display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; }
.apcc-video-progress-text { font-size: 0.65rem; color: #64748b; font-weight: 600; white-space: nowrap; }

/* Package Progress List */
.apcc-pkg-progress-list { display: flex; flex-direction: column; gap: 1rem; }
.apcc-pkg-progress-item { }
.apcc-pkg-progress-head { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.375rem; }
.apcc-pkg-progress-name { font-size: 0.825rem; font-weight: 700; color: #e2e8f0; }
.apcc-pkg-progress-pct { font-size: 0.75rem; font-weight: 700; color: #22c55e; font-variant-numeric: tabular-nums; }
.apcc-pkg-progress-bar-wrap { margin-bottom: 0.25rem; }
.apcc-pkg-progress-meta { font-size: 0.7rem; color: #64748b; font-weight: 500; }

/* Progress Tiles */
.apcc-progress-tiles {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.625rem;
}
.apcc-ptile {
    text-align: center; padding: 0.75rem 0.5rem;
    background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.75rem;
}
.apcc-ptile--highlight { background: rgba(220, 38, 38, 0.08); border-color: rgba(220, 38, 38, 0.15); }
.apcc-ptile--success .apcc-ptile-val { color: #22c55e; }
.apcc-ptile--warn .apcc-ptile-val { color: #fbbf24; }
.apcc-ptile-val { display: block; font-size: 1.125rem; font-weight: 800; color: #f1f5f9; font-variant-numeric: tabular-nums; }
.apcc-ptile-lbl { display: block; font-size: 0.6rem; color: #64748b; font-weight: 500; margin-top: 2px; }
.apcc-ptile-actions { margin-top: 0.75rem; }

/* Metrics Bento */
.apcc-bento-metrics {
    display: contents;
}
.apcc-bento-metrics > .apcc-metric-tile {
    background: rgba(20, 22, 28, 0.8); border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 1rem; padding: 1.125rem; text-align: center;
    transition: all 180ms ease; backdrop-filter: blur(8px);
}
@media (min-width: 640px) { .apcc-bento-metrics > .apcc-metric-tile { border-radius: 1.25rem; } }
.apcc-bento-metrics > .apcc-metric-tile:hover { border-color: rgba(220, 38, 38, 0.2); transform: translateY(-2px); }
.apcc-metric-tile--primary { grid-column: span 1; }
@media (min-width: 640px) { .apcc-metric-tile--primary { grid-column: span 2; } }
.apcc-metric-tile-icon {
    width: 40px; height: 40px; border-radius: 0.75rem;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 0.625rem;
}
.apcc-metric-tile-icon--red { background: rgba(220, 38, 38, 0.12); color: #f87171; }
.apcc-metric-tile-icon--green { background: rgba(5, 150, 105, 0.12); color: #22c55e; }
.apcc-metric-tile-icon--purple { background: rgba(124, 58, 237, 0.12); color: #a78bfa; }
.apcc-metric-tile-icon--muted { background: rgba(255, 255, 255, 0.04); color: #64748b; }
.apcc-metric-tile-num {
    display: block; font-size: 1.5rem; font-weight: 800; color: #f1f5f9;
    line-height: 1.2; font-variant-numeric: tabular-nums;
}
.apcc-metric-tile-pct { font-size: 0.875rem; font-weight: 600; color: #64748b; }
.apcc-metric-tile-lbl {
    display: block; font-size: 0.7rem; color: #64748b; font-weight: 500; margin-top: 2px;
}

/* ================================================================
   E. NAVIGATION DOCK
   ================================================================ */
.apcc-nav-dock {
    display: grid; grid-template-columns: 1fr;
    gap: 0.5rem;
}
@media (min-width: 640px) { .apcc-nav-dock { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .apcc-nav-dock { grid-template-columns: repeat(5, 1fr); } }

.apcc-nav-item {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.875rem 1rem; border-radius: 0.875rem;
    background: rgba(20, 22, 28, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.06);
    text-decoration: none; transition: all 180ms ease;
}
.apcc-nav-item:hover {
    border-color: rgba(220, 38, 38, 0.2);
    background: rgba(220, 38, 38, 0.06);
    transform: translateY(-1px);
}
.apcc-nav-icon {
    width: 40px; height: 40px; border-radius: 0.75rem;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.apcc-nav-icon--red { background: rgba(220, 38, 38, 0.12); color: #f87171; }
.apcc-nav-icon--blue { background: rgba(37, 99, 235, 0.12); color: #60a5fa; }
.apcc-nav-icon--gray { background: rgba(255, 255, 255, 0.06); color: #94a3b8; }
.apcc-nav-icon--purple { background: rgba(124, 58, 237, 0.12); color: #a78bfa; }
.apcc-nav-icon--amber { background: rgba(234, 179, 8, 0.12); color: #fbbf24; }
.apcc-nav-text { flex: 1; min-width: 0; }
.apcc-nav-label { display: block; font-size: 0.8rem; font-weight: 700; color: #e2e8f0; }
.apcc-nav-meta { display: block; font-size: 0.65rem; color: #64748b; font-weight: 500; margin-top: 1px; }
.apcc-nav-arrow { color: #475569; transition: transform 180ms ease; flex-shrink: 0; }
.apcc-nav-item:hover .apcc-nav-arrow { transform: translateX(-3px); color: #f87171; }

/* ================================================================
   PROGRESS BARS (shared)
   ================================================================ */
.apcc-progress-bar {
    width: 100%; height: 6px; background: rgba(255, 255, 255, 0.06);
    border-radius: 9999px; overflow: hidden;
}
.apcc-progress-bar--sm { height: 4px; }
.apcc-progress-fill { height: 100%; border-radius: 9999px; transition: width 600ms cubic-bezier(0.4, 0, 0.2, 1); }
.apcc-progress-bar--green .apcc-progress-fill { background: linear-gradient(90deg, #059669, #22c55e); }
.apcc-progress-bar--red .apcc-progress-fill { background: linear-gradient(90deg, #dc2626, #f87171); }

/* ================================================================
   BUTTONS
   ================================================================ */
.apcc-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    font-weight: 700; border-radius: 0.875rem; cursor: pointer;
    white-space: nowrap; text-decoration: none;
    transition: all 160ms ease; border: none;
}
.apcc-btn:not(.apcc-btn--sm):not(.apcc-btn--lg) { padding: 0.625rem 1.25rem; font-size: 0.85rem; }
.apcc-btn--lg { padding: 0.75rem 1.75rem; font-size: 0.95rem; border-radius: 1rem; }
.apcc-btn--sm { padding: 0.5rem 1rem; font-size: 0.8rem; border-radius: 0.75rem; }
.apcc-btn--primary {
    color: #fff; background: linear-gradient(135deg, #dc2626, #991b1b);
    box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3);
}
.apcc-btn--primary:hover { box-shadow: 0 4px 20px rgba(220, 38, 38, 0.4); transform: translateY(-1px); }
.apcc-btn--primary:active { transform: translateY(0) scale(0.98); }
.apcc-btn--outline-hero {
    color: #cbd5e1; background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
.apcc-btn--outline-hero:hover { background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.18); }
.apcc-btn--ghost-light {
    color: #94a3b8; background: transparent; border: 1px solid transparent;
}
.apcc-btn--ghost-light:hover { color: #e2e8f0; background: rgba(255, 255, 255, 0.05); }
.apcc-btn--outline-light {
    color: #94a3b8; background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}
.apcc-btn--outline-light:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.15); color: #e2e8f0; }
.apcc-btn--outline-discovery {
    color: #94a3b8; background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.1);
}
.apcc-btn--outline-discovery:hover { background: rgba(255, 255, 255, 0.05); color: #e2e8f0; border-color: rgba(255, 255, 255, 0.18); }

/* ================================================================
   FOCUS & ACCESSIBILITY
   ================================================================ */
.apcc-btn:focus-visible, .apcc-nav-item:focus-visible, .apcc-action-banner:focus-visible,
.apcc-video-item:focus-visible, .apcc-hero-actions a:focus-visible {
    outline: 2px solid #dc2626;
    outline-offset: 2px;
}

/* ================================================================
   REDUCED MOTION
   ================================================================ */
@media (prefers-reduced-motion: reduce) {
    .apcc-btn, .apcc-nav-item, .apcc-action-banner, .apcc-video-item,
    .apcc-bento-card, .apcc-hero-avatar-ring, .apcc-nav-arrow,
    .apcc-progress-fill, .apcc-hero-badge-dot {
        transition: none !important;
        animation: none !important;
        transform: none !important;
    }
}
</style>
@endpush
