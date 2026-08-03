@extends('layouts.member')

@section('title', 'مرکز عملکرد ورزشکار')

@section('content')
{{-- ====================================================================
     ATHLETE PERFORMANCE COMMAND CENTER
     Premium dark immersive dashboard — Homepage design DNA
     ==================================================================== }}



{{-- ── Immersive Page Canvas ────────────────────────────────────────── --}}
<x-public.ambient variant="ember" density="low" />

<div class="apcc-page" data-member-dashboard>

    {{-- Background Layers --}}
    <div class="apcc-bg-base" aria-hidden="true"></div>
    <div class="apcc-bg-glow apcc-bg-glow--primary" aria-hidden="true"></div>
    <div class="apcc-bg-glow apcc-bg-glow--secondary" aria-hidden="true"></div>
    <div class="apcc-bg-grid" aria-hidden="true"></div>
    <div class="apcc-bg-noise" aria-hidden="true"></div>

    <div class="apcc-shell">

        {{-- ================================================================
             A. FULL-WIDTH ATHLETE IDENTITY HERO
             ================================================================ --}}
        <section class="apcc-hero" data-pc-hero role="banner" aria-label="هویت ورزشکار">
            <div class="apcc-hero-inner">
                {{-- Content Side (RTL: right) --}}
                <div class="apcc-hero-content">
                    {{-- Status Badge --}}
                    @if($activeSubscription)
                        <div class="apcc-hero-badge apcc-hero-badge--active">
                            <span class="apcc-hero-badge-dot"></span>
                            عضویت فعال
                        </div>
                    @elseif($hasAnyAccess)
                        <div class="apcc-hero-badge apcc-hero-badge--grant">
                            <span class="apcc-hero-badge-dot"></span>
                            دسترسی ویژه فعال
                        </div>
                    @else
                        <div class="apcc-hero-badge apcc-hero-badge--inactive">
                            بدون دسترسی فعال
                        </div>
                    @endif

                    {{-- Real Name --}}
                    <h1 class="apcc-hero-name" data-hero-name>
                        {{ $user->full_name }}
                    </h1>
                    @if($user->athlete_name && $user->athlete_name !== $user->full_name)
                        <p class="apcc-hero-alias" data-hero-alias>{{ $user->athlete_name }}</p>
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
                        @if($latestWeightEntry)
                            <div class="apcc-hero-metric">
                                <span class="apcc-hero-metric-val">{{ $latestWeightEntry->weight_kg }}</span>
                                <span class="apcc-hero-metric-lbl">کیلوگرم فعلی</span>
                            </div>
                        @elseif($profile->current_weight ?? null)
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
                            <img src="{{ $user->profile_photo_url }}" alt="آواتار {{ $user->full_name }}" class="apcc-hero-avatar-img" width="144" height="144" loading="eager">
                        @else
                            <div class="apcc-hero-avatar-fallback" aria-hidden="true">
                                <span>{{ mb_substr($user->name, 0, 1) }}{{ isset($user->lastname) && $user->lastname ? mb_substr($user->lastname, 0, 1) : '' }}</span>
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
             B. QUICK ACCESS DOCK — immediately below the Profile Hero
             ================================================================ --}}
        <section class="apcc-section" data-quick-access data-pc-card aria-label="دسترسی سریع">
            <div class="apcc-nav-dock">
                <a href="{{ route('member.dashboard') . '#programs' }}" class="apcc-nav-item" data-qa="programs" aria-label="برنامه‌های من">
                    <div class="apcc-nav-icon apcc-nav-icon--purple">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">برنامه‌های من</span>
                        <span class="apcc-nav-meta">برنامه‌های فعال شما</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('videos.index') }}" class="apcc-nav-item" data-qa="videos" aria-label="ویدیوها">
                    <div class="apcc-nav-icon apcc-nav-icon--red">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">ویدیوها</span>
                        <span class="apcc-nav-meta">{{ $totalAccessibleVideos }} ویدیو</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('packages.index') }}" class="apcc-nav-item" data-qa="packages" aria-label="پکیج‌ها">
                    <div class="apcc-nav-icon apcc-nav-icon--blue">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="apcc-nav-text">
                        <span class="apcc-nav-label">پکیج‌ها</span>
                        <span class="apcc-nav-meta">مشاهده برنامه‌ها</span>
                    </div>
                    <svg class="w-4 h-4 apcc-nav-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('member.orders.index') }}" class="apcc-nav-item" data-qa="orders" aria-label="سفارشات">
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

        {{-- ================================================================
             C. CURRENT PROGRAM / MEMBERSHIP (primary active-program CTA)
             ================================================================ --}}
        @if($activeSubscription)
            @php
                $pkg = $activeSubscription->package;
            @endphp
            <section class="apcc-section" data-pc-card aria-label="برنامه فعال">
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
                        @if($pkg ?? null)
                            <a href="{{ route('member.packages.show', $pkg->slug) }}" class="apcc-btn apcc-btn--outline-light">برنامه من</a>
                        @endif
                        <a href="{{ route('packages.index') }}" class="apcc-btn apcc-btn--ghost-light">مشاهده پکیج‌ها</a>
                    </div>
                </div>
            </section>
        @else
            {{-- No Package: Premium Discovery State --}}
            <section class="apcc-section" data-pc-card aria-label="پکیج تمرینی">
                <div class="apcc-discovery-card">
                    <div class="apcc-discovery-inner">
                        <div class="apcc-discovery-icon" aria-hidden="true">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h2 class="apcc-discovery-title">{{ $hasAnyAccess ? 'برنامه‌های شما آماده‌اند' : 'سفر تمرینی خود را شروع کنید' }}</h2>
                        <p class="apcc-discovery-desc">
                            {{ $hasAnyAccess ? 'از برنامه‌های فعال خود استفاده کنید یا با خرید پکیج جدید، ویدیوهای بیشتری باز کنید.' : 'با انتخاب یک پکیج تمرینی، به ویدیوهای حرفه‌ای و برنامه‌های اختصاصی دسترسی پیدا کنید.' }}
                        </p>
                        <div class="apcc-discovery-actions">
                            @if($hasAnyAccess && $primaryPackage)
                                <a href="{{ route('member.packages.show', $primaryPackage->slug) }}" class="apcc-btn apcc-btn--primary apcc-btn--lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    ادامه تمرین
                                </a>
                            @else
                                <a href="{{ route('packages.index') }}" class="apcc-btn apcc-btn--primary apcc-btn--lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    کشف پکیج‌ها
                                </a>
                            @endif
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
             D. YOUR PROGRAMS — only Packages the User can actually access
             ================================================================ --}}
        <section class="apcc-section" id="programs" data-package-grid aria-label="برنامه‌های شما">
            <div class="apcc-section-head">
                <h2 class="apcc-section-title">برنامه‌های شما</h2>
                <a href="{{ route('packages.index') }}" class="apcc-bento-link">مشاهده پکیج‌های بیشتر</a>
            </div>

            @if($activePackages->count())
                <div class="apcc-pkg-grid">
                    @foreach($activePackages as $pkg)
                        @php
                            $pp = $packagesProgress[$pkg->id] ?? ['total_videos' => 0, 'completed_videos' => 0, 'percent' => 0, 'is_completed' => false, 'source' => null, 'ends_at' => null];
                        @endphp
                        <div class="apcc-pkg-card {{ $pp['is_completed'] ? 'apcc-pkg-card--completed' : 'apcc-pkg-card--open' }}"
                             data-pkg-card data-pkg-id="{{ $pkg->id }}"
                             @if($pp['is_completed']) data-pkg-completed @endif>
                            <div class="apcc-pkg-card-content">
                                <div class="apcc-pkg-card-cover">
                                    @if($pkg->thumbnail_url)
                                        <img src="{{ $pkg->thumbnail_url }}" alt="" class="apcc-pkg-card-cover-img" loading="lazy" width="320" height="180">
                                    @else
                                        <div class="apcc-pkg-card-cover-fallback" aria-hidden="true">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                    @endif
                                    <div class="apcc-pkg-card-badges">
                                        @if($pp['source'] === 'subscription')
                                            <span class="apcc-pkg-badge apcc-pkg-badge--active">عضویت فعال</span>
                                        @else
                                            <span class="apcc-pkg-badge apcc-pkg-badge--grant">دسترسی ویژه</span>
                                        @endif
                                    </div>
                                </div>

                                <h3 class="apcc-pkg-card-name">{{ $pkg->name }}</h3>
                                @if($pkg->short_description)
                                    <p class="apcc-pkg-card-desc">{{ $pkg->short_description }}</p>
                                @endif

                                <div class="apcc-pkg-card-meta">
                                    @if($pp['total_videos'] > 0)
                                        <span class="apcc-pkg-card-meta-item">{{ $pp['total_videos'] }} ویدیو</span>
                                    @endif
                                    @if($pkg->formatted_duration)
                                        <span class="apcc-pkg-card-meta-item">{{ $pkg->formatted_duration }}</span>
                                    @endif
                                    @if($pp['ends_at'])
                                        <span class="apcc-pkg-card-meta-item">تا {{ \Morilog\Jalali\Jalalian::fromCarbon($pp['ends_at'])->format('Y/m/d') }}</span>
                                    @endif
                                </div>

                                @if($pp['total_videos'] > 0)
                                    <div class="apcc-pkg-card-progress">
                                        <div class="apcc-pkg-card-progress-head">
                                            <span class="apcc-pkg-card-progress-text">{{ $pp['completed_videos'] }} / {{ $pp['total_videos'] }} تکمیل</span>
                                            <span class="apcc-pkg-card-progress-pct">{{ $pp['percent'] }}%</span>
                                        </div>
                                        <div class="apcc-progress-bar apcc-progress-bar--green">
                                            <div class="apcc-progress-fill" style="width: {{ $pp['percent'] }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <div class="apcc-pkg-card-actions">
                                    <a href="{{ route('member.packages.show', $pkg->slug) }}" class="apcc-btn apcc-btn--primary apcc-btn--sm apcc-pkg-card-btn">
                                        {{ $pp['percent'] > 0 && $pp['percent'] < 100 ? 'ادامه برنامه' : 'ورود به برنامه' }}
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>

                            @if($pp['is_completed'])
                                <span class="apcc-pkg-completed-label">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    تکمیل‌شده
                                </span>
                                <div class="apcc-pkg-complete" aria-hidden="true">
                                    <div class="apcc-pkg-complete-halo"></div>
                                    <div class="apcc-pkg-complete-mark">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="apcc-pkg-empty" data-pkg-empty>
                    <div class="apcc-pkg-empty-icon" aria-hidden="true">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="apcc-pkg-empty-title">هنوز برنامه فعالی ندارید</h3>
                    <p class="apcc-pkg-empty-desc">برای شروع مسیر تمرینی خود، پکیج‌های موجود را بررسی کنید.</p>
                    <a href="{{ route('packages.index') }}" class="apcc-btn apcc-btn--primary">مشاهده پکیج‌ها</a>
                </div>
            @endif
        </section>

        {{-- ================================================================
             E. PROFILE COMPLETION REMINDER (only while incomplete)
             ================================================================ --}}
        @if($nextBestAction && $nextBestAction['type'] === 'profile')
        <section class="apcc-section" data-pc-card aria-label="تکمیل پروفایل">
            <a href="{{ $nextBestAction['route'] }}" class="apcc-action-banner apcc-action-banner--{{ $nextBestAction['color'] }}">
                <div class="apcc-action-banner-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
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
             F. CONTENT BENTO GRID
             ================================================================ --}}
        <div class="apcc-bento">

            {{-- ── F1. Continue Watching (Primary) ── --}}
            @if($continueWatching->count())
            <div class="apcc-bento-card apcc-bento-card--wide" data-pc-card>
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

            {{-- ── F2. Weight History Chart ── --}}
            <div class="apcc-bento-card apcc-bento-card--wide" data-pc-card data-weight-chart>
                <div class="apcc-bento-header">
                    <h2 class="apcc-bento-title">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                        روند وزن
                    </h2>
                    <span class="apcc-bento-link apcc-bento-link--muted">ثبت‌های شما</span>
                </div>
                <div class="apcc-bento-body">
                    @php
                        $chartWeights = $weightChart['weights'];
                        $chartLabels = $weightChart['labels'];
                        $range = $weightChart['range'];
                        $firstEntry = $weightSeries->first();
                    @endphp
                    <div class="apcc-wsum">
                        @if($latestWeightEntry)
                            <div class="apcc-ptile apcc-ptile--highlight">
                                <span class="apcc-ptile-val">{{ $latestWeightEntry->weight_kg }}</span>
                                <span class="apcc-ptile-lbl">وزن فعلی</span>
                            </div>
                        @elseif($profile->current_weight ?? null)
                            <div class="apcc-ptile apcc-ptile--highlight">
                                <span class="apcc-ptile-val">{{ $profile->current_weight }}</span>
                                <span class="apcc-ptile-lbl">وزن فعلی</span>
                            </div>
                        @endif
                        @if($firstEntry)
                            <div class="apcc-ptile">
                                <span class="apcc-ptile-val">{{ $firstEntry->weight_kg }}</span>
                                <span class="apcc-ptile-lbl">اولین ثبت</span>
                            </div>
                        @elseif($profile->starting_weight ?? null)
                            <div class="apcc-ptile">
                                <span class="apcc-ptile-val">{{ $profile->starting_weight }}</span>
                                <span class="apcc-ptile-lbl">وزن شروع</span>
                            </div>
                        @endif
                        @if($latestWeightEntry && $firstEntry && (float) $latestWeightEntry->weight_kg != (float) $firstEntry->weight_kg)
                            @php $wDiff = (float) $latestWeightEntry->weight_kg - (float) $firstEntry->weight_kg; @endphp
                            <div class="apcc-ptile {{ $wDiff < 0 ? 'apcc-ptile--success' : 'apcc-ptile--warn' }}">
                                <span class="apcc-ptile-val">{{ $wDiff > 0 ? '+' : '' }}{{ $wDiff }}</span>
                                <span class="apcc-ptile-lbl">تغییر کل</span>
                            </div>
                        @elseif($weightDiff !== null)
                            <div class="apcc-ptile {{ $weightDiff < 0 ? 'apcc-ptile--success' : ($weightDiff > 0 ? 'apcc-ptile--warn' : '') }}">
                                <span class="apcc-ptile-val">{{ $weightDiff > 0 ? '+' : '' }}{{ $weightDiff }}</span>
                                <span class="apcc-ptile-lbl">تغییر کیلو</span>
                            </div>
                        @endif
                    </div>

                    @if(count($chartWeights) >= 2)
                        @php
                            $chartW = 600; $chartH = 180;
                            $padT = 14; $padB = 30; $padL = 18; $padR = 18;
                            $innerW = $chartW - $padL - $padR;
                            $innerH = $chartH - $padT - $padB;
                            $wMin = (float) $range['min'];
                            $wSpan = (float) $range['span'];
                            $pts = [];
                            foreach ($chartWeights as $i => $w) {
                                $w = (float) $w;
                                $x = $padL + (count($chartWeights) > 1 ? ($i / (count($chartWeights) - 1)) * $innerW : $innerW / 2);
                                $y = $padT + (1 - (($w - $wMin) / $wSpan)) * $innerH;
                                $pts[] = ['x' => round($x, 1), 'y' => round($y, 1), 'w' => round($w, 1)];
                            }
                            $linePoints = implode(' ', array_map(fn ($p) => $p['x'] . ',' . $p['y'], $pts));
                            $areaPoints = $linePoints . ' ' . ($padL + $innerW) . ',' . $chartH . ' ' . $padL . ',' . $chartH;
                            $grid = [];
                            foreach ([0.25, 0.5, 0.75] as $g) {
                                $grid[] = ['y' => round($padT + (1 - $g) * $innerH, 1), 'val' => round($wMin + $g * $wSpan, 1)];
                            }
                            $showValueLabels = count($pts) <= 12;
                        @endphp
                        <div class="apcc-wchart">
                            <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" class="apcc-wchart-svg" role="img" aria-label="نمودار روند وزن بر اساس تاریخ">
                                <defs>
                                    <linearGradient id="apccWgrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#dc2626" stop-opacity="0.22"/>
                                        <stop offset="100%" stop-color="#dc2626" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                @foreach($grid as $gl)
                                    <line class="apcc-wchart-grid" x1="{{ $padL }}" y1="{{ $gl['y'] }}" x2="{{ $padL + $innerW }}" y2="{{ $gl['y'] }}"/>
                                    <text class="apcc-wchart-axis" x="{{ $padL + $innerW - 4 }}" y="{{ $gl['y'] - 4 }}" text-anchor="end">{{ $gl['val'] }}</text>
                                @endforeach
                                <polygon points="{{ $areaPoints }}" fill="url(#apccWgrad)"/>
                                <polyline class="apcc-wchart-line" points="{{ $linePoints }}"/>
                                @foreach($pts as $pt)
                                    <circle class="apcc-wchart-dot" cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="3.5"/>
                                    @if($showValueLabels)
                                        <text class="apcc-wchart-value" x="{{ $pt['x'] }}" y="{{ $pt['y'] - 8 }}" text-anchor="middle">{{ $pt['w'] }}</text>
                                    @endif
                                @endforeach
                                @if(count($chartLabels) > 0)
                                    <text class="apcc-wchart-xlabel" x="{{ $padL }}" y="{{ $chartH - 8 }}" text-anchor="start">{{ $chartLabels[0] }}</text>
                                    @if(count($chartLabels) > 1)
                                        <text class="apcc-wchart-xlabel" x="{{ $padL + $innerW }}" y="{{ $chartH - 8 }}" text-anchor="end">{{ $chartLabels[count($chartLabels) - 1] }}</text>
                                    @endif
                                @endif
                            </svg>
                        </div>
                    @else
                        <div class="apcc-wchart-empty">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            <p class="apcc-wchart-empty-title">هنوز داده‌ای ثبت نشده است</p>
                            <p class="apcc-wchart-empty-desc">وزن امروز خود را ثبت کنید تا نمودار پیشرفت شما ساخته شود.</p>
                        </div>
                    @endif

                    {{-- Quick Log Form --}}
                    <form method="POST" action="{{ route('member.weight.store') }}" class="apcc-wform" data-weight-form>
                        @csrf
                        <div class="apcc-wform-field">
                            <label for="wkg" class="apcc-wform-label">وزن (کیلوگرم)</label>
                            <input type="number" id="wkg" name="weight_kg" min="20" max="400" step="0.1" required placeholder="مثلاً 75" class="apcc-wform-input">
                        </div>
                        <div class="apcc-wform-field">
                            <label for="wdate" class="apcc-wform-label">تاریخ</label>
                            <input type="date" id="wdate" name="recorded_at" value="{{ now()->format('Y-m-d') }}" class="apcc-wform-input">
                        </div>
                        <button type="submit" class="apcc-btn apcc-btn--primary">ثبت وزن</button>
                    </form>
                </div>
            </div>
        </div>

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
    padding: 1.5rem clamp(0.75rem, 2vw, 2.5rem) 2.5rem;
    overflow: hidden;
    color: #e2e8f0;
    font-feature-settings: 'tnum';
}

/* Power Core shell: full width of the page container */
.apcc-shell {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1440px;
    margin-left: auto;
    margin-right: auto;
}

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

/* Section heading (used by package grid) */
.apcc-section-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 0.875rem;
}
.apcc-section-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 1rem; font-weight: 800; color: #e2e8f0;
}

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
.apcc-hero-badge--grant { background: rgba(139, 92, 246, 0.15); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.25); }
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
   B. QUICK ACCESS DOCK
   ================================================================ */
.apcc-nav-dock {
    display: grid; grid-template-columns: 1fr;
    gap: 0.5rem;
}
@media (min-width: 480px) { .apcc-nav-dock { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .apcc-nav-dock { grid-template-columns: repeat(4, 1fr); } }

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
   C. CURRENT PROGRAM / MEMBERSHIP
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
   D. YOUR PROGRAMS — accessible Package grid
   ================================================================ */
.apcc-pkg-grid {
    display: grid; gap: 0.875rem;
    grid-template-columns: 1fr;
}
@media (min-width: 640px) { .apcc-pkg-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .apcc-pkg-grid { grid-template-columns: repeat(3, 1fr); } }

.apcc-pkg-card {
    position: relative;
    display: flex; flex-direction: column;
    padding: 1.125rem;
    background: rgba(11, 15, 24, 0.64);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 1rem;
    overflow: hidden;
    -webkit-backdrop-filter: blur(18px) saturate(125%);
    backdrop-filter: blur(18px) saturate(125%);
    transition: all 180ms ease;
}
.apcc-pkg-card:hover { border-color: rgba(255, 255, 255, 0.14); transform: translateY(-2px); }
.apcc-pkg-card--open { border-color: rgba(34, 197, 94, 0.2); }
.apcc-pkg-card--open:hover { border-color: rgba(34, 197, 94, 0.35); }
.apcc-pkg-card--completed { border-color: rgba(34, 197, 94, 0.28); }
.apcc-pkg-card--completed:hover { border-color: rgba(34, 197, 94, 0.4); }

.apcc-pkg-card-content {
    display: flex; flex-direction: column; gap: 0.75rem;
    transition: opacity 220ms ease, filter 220ms ease;
}
.apcc-pkg-card--completed .apcc-pkg-card-content {
    opacity: 0.55;
    filter: blur(1.5px) saturate(0.9);
}

.apcc-pkg-card-cover { position: relative; border-radius: 0.75rem; overflow: hidden; margin: -0.125rem 0 0.125rem; }
.apcc-pkg-card-cover-img { display: block; width: 100%; height: 128px; object-fit: cover; }
.apcc-pkg-card-cover-fallback {
    width: 100%; height: 128px;
    background: rgba(220, 38, 38, 0.08);
    color: #f87171;
    display: flex; align-items: center; justify-content: center;
}
.apcc-pkg-card-badges {
    position: absolute; top: 0.5rem; right: 0.5rem;
    display: flex; flex-direction: column; align-items: flex-end; gap: 0.25rem;
}
.apcc-pkg-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 2px 10px; border-radius: 9999px;
    font-size: 0.65rem; font-weight: 700; white-space: nowrap;
    background: rgba(11, 15, 24, 0.72);
    backdrop-filter: blur(8px);
}
.apcc-pkg-badge--active { background: rgba(34, 197, 94, 0.16); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.25); }
.apcc-pkg-badge--grant { background: rgba(139, 92, 246, 0.16); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.25); }
.apcc-pkg-badge--done { background: rgba(34, 197, 94, 0.16); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.25); }

.apcc-pkg-card-name { font-size: 1rem; font-weight: 800; color: #f1f5f9; }
.apcc-pkg-card-desc {
    font-size: 0.75rem; color: #94a3b8; line-height: 1.6;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.apcc-pkg-card-meta { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.apcc-pkg-card-meta-item { font-size: 0.7rem; color: #64748b; font-weight: 500; }
.apcc-pkg-card-progress { margin-top: auto; }
.apcc-pkg-card-progress-head {
    display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.375rem;
}
.apcc-pkg-card-progress-text { font-size: 0.7rem; color: #94a3b8; font-weight: 500; }
.apcc-pkg-card-progress-pct { font-size: 0.75rem; font-weight: 700; color: #22c55e; font-variant-numeric: tabular-nums; }
.apcc-pkg-card-actions { display: flex; }
.apcc-pkg-card-btn { width: 100%; }

/* ── Completed Package overlay ────────────────────── */
.apcc-pkg-completed-label {
    position: absolute; z-index: 3; top: 0.5rem; right: 0.5rem;
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px; border-radius: 9999px;
    background: rgba(10, 16, 13, 0.85);
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #22c55e;
    font-size: 0.65rem; font-weight: 700; white-space: nowrap;
    pointer-events: none;
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
}
.apcc-pkg-complete {
    position: absolute; inset: 0; z-index: 2; border-radius: 1rem;
    display: flex; align-items: center; justify-content: center;
    background: rgba(7, 9, 13, 0.3);
    pointer-events: none;
    opacity: 1;
    transition: opacity 220ms ease, background-color 220ms ease;
}
.apcc-pkg-complete-halo {
    position: absolute; width: 104px; height: 104px; border-radius: 50%;
    background: radial-gradient(circle, rgba(34, 197, 94, 0.30) 0%, rgba(34, 197, 94, 0.05) 55%, transparent 72%);
    filter: blur(14px);
}
.apcc-pkg-complete-mark {
    position: relative; width: 68px; height: 68px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: rgba(10, 16, 13, 0.92);
    border: 2px solid rgba(34, 197, 94, 0.8);
    color: #22c55e;
    box-shadow: 0 0 28px rgba(34, 197, 94, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.06);
    transform: scale(1);
    transition: transform 220ms ease;
}
.apcc-pkg-card:hover .apcc-pkg-complete,
.apcc-pkg-card:focus-within .apcc-pkg-complete {
    opacity: 0;
    background-color: transparent;
}
.apcc-pkg-card:hover .apcc-pkg-complete-mark,
.apcc-pkg-card:focus-within .apcc-pkg-complete-mark {
    transform: scale(1.04);
}
.apcc-pkg-card:hover .apcc-pkg-card-content,
.apcc-pkg-card:focus-within .apcc-pkg-card-content {
    opacity: 1;
    filter: none;
}

/* ── Your Programs empty state ────────────────────── */
.apcc-pkg-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 0.625rem; text-align: center;
    padding: 2.5rem 1.5rem;
    background: rgba(11, 15, 24, 0.6);
    border: 1px dashed rgba(255, 255, 255, 0.12);
    border-radius: 1rem;
}
.apcc-pkg-empty-icon {
    width: 56px; height: 56px; border-radius: 1rem;
    background: rgba(220, 38, 38, 0.1); color: #f87171;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 0.25rem;
}
.apcc-pkg-empty-title { font-size: 1rem; font-weight: 800; color: #f1f5f9; }
.apcc-pkg-empty-desc { font-size: 0.8rem; color: #94a3b8; line-height: 1.7; max-width: 360px; }
.apcc-pkg-empty .apcc-btn { margin-top: 0.5rem; }

/* ================================================================
   E. PROFILE COMPLETION REMINDER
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
   F. BENTO GRID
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
.apcc-bento-card--wide { grid-column: 1 / -1; }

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
.apcc-bento-link--muted { color: #64748b; }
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

/* Weight Chart */
.apcc-wsum {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.625rem;
    margin-bottom: 1rem;
}
@media (min-width: 640px) { .apcc-wsum { grid-template-columns: repeat(4, 1fr); } }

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

.apcc-wchart {
    padding: 0.5rem 0.25rem 0;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 0.875rem;
    background: rgba(255, 255, 255, 0.02);
}
.apcc-wchart-svg { display: block; width: 100%; height: auto; }
.apcc-wchart-grid { stroke: rgba(255, 255, 255, 0.07); stroke-width: 1; }
.apcc-wchart-line { fill: none; stroke: #f87171; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
.apcc-wchart-dot { fill: #dc2626; stroke: rgba(255, 255, 255, 0.4); stroke-width: 1.5; }
.apcc-wchart-value { font-size: 10px; font-weight: 700; fill: #e2e8f0; }
.apcc-wchart-axis { font-size: 9px; fill: #64748b; }
.apcc-wchart-xlabel { font-size: 10px; font-weight: 600; fill: #94a3b8; }

@media (max-width: 480px) {
    .apcc-wchart-value { display: none; }
    .apcc-wchart-xlabel { font-size: 9px; }
}

.apcc-wchart-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.375rem;
    padding: 1.75rem 1rem; text-align: center;
    border: 1px dashed rgba(255, 255, 255, 0.1); border-radius: 0.875rem;
    color: #64748b;
}
.apcc-wchart-empty-title { font-size: 0.85rem; font-weight: 700; color: #cbd5e1; }
.apcc-wchart-empty-desc { font-size: 0.75rem; color: #64748b; }

.apcc-wform {
    display: flex; flex-direction: column; gap: 0.625rem;
    margin-top: 1rem;
}
@media (min-width: 640px) { .apcc-wform { flex-direction: row; align-items: flex-end; } }
.apcc-wform-field { flex: 1; min-width: 0; }
.apcc-wform-label {
    display: block; font-size: 0.7rem; font-weight: 600; color: #94a3b8; margin-bottom: 0.25rem;
}
.apcc-wform-input {
    width: 100%; padding: 0.5rem 0.75rem;
    font-size: 0.85rem; color: #f0f2f5;
    background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 0.75rem; transition: border-color 160ms ease;
}
.apcc-wform-input:focus {
    outline: none; border-color: rgba(220, 38, 38, 0.5);
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
}
.apcc-wform-input[type="date"] { direction: ltr; text-align: right; }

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
.apcc-video-item:focus-visible, .apcc-hero-actions a:focus-visible, .apcc-wform-input:focus-visible {
    outline: 2px solid #dc2626;
    outline-offset: 2px;
}

/* ================================================================
   GLASS HIERARCHY (Power Core)
   Tier 1 hero / Tier 2 program / Tier 3 bento+nav.
   Declared here (after card rules) so it wins the cascade.
   Opaque dark fallback when backdrop-filter is unsupported.
   ================================================================ */
.apcc-hero,
.apcc-program-card,
.apcc-discovery-card,
.apcc-bento-card,
.apcc-nav-item,
.apcc-pkg-card {
    background: rgba(11, 15, 24, 0.72);
    -webkit-backdrop-filter: blur(24px) saturate(125%);
    backdrop-filter: blur(24px) saturate(125%);
    border: 1px solid rgba(255, 255, 255, 0.09);
    box-shadow:
        0 20px 50px rgba(0, 0, 0, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.05);
}

.apcc-program-card,
.apcc-discovery-card {
    background: rgba(11, 15, 24, 0.68);
    -webkit-backdrop-filter: blur(20px) saturate(125%);
    backdrop-filter: blur(20px) saturate(125%);
}

.apcc-bento-card,
.apcc-nav-item,
.apcc-pkg-card {
    background: rgba(11, 15, 24, 0.64);
    -webkit-backdrop-filter: blur(18px) saturate(125%);
    backdrop-filter: blur(18px) saturate(125%);
    box-shadow:
        0 12px 32px rgba(0, 0, 0, 0.35),
        inset 0 1px 0 rgba(255, 255, 255, 0.05);
}

@supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
    .apcc-hero,
    .apcc-program-card,
    .apcc-discovery-card,
    .apcc-bento-card,
    .apcc-nav-item,
    .apcc-pkg-card {
        background: rgba(11, 15, 24, 0.97);
        -webkit-backdrop-filter: none;
        backdrop-filter: none;
    }
}

/* ================================================================
   REDUCED MOTION
   ================================================================ */
@media (prefers-reduced-motion: reduce) {
    .apcc-btn, .apcc-nav-item, .apcc-action-banner, .apcc-video-item,
    .apcc-bento-card, .apcc-hero-avatar-ring, .apcc-nav-arrow,
    .apcc-progress-fill, .apcc-hero-badge-dot, .apcc-pkg-card,
    .apcc-pkg-card-content, .apcc-pkg-complete, .apcc-pkg-complete-mark,
    .apcc-pkg-completed-label {
        transition: none !important;
        animation: none !important;
        transform: none !important;
    }
    .apcc-pkg-card--completed .apcc-pkg-card-content {
        opacity: 1;
        filter: none;
    }
    .apcc-pkg-complete {
        opacity: 0;
        background-color: transparent;
    }
}

/* ================================================================
   TOUCH DEVICES (no hover)
   Keep the completed check visible but smaller, and keep the
   title + primary action readable without hover.
   ================================================================ */
@media (hover: none) {
    .apcc-pkg-card--completed .apcc-pkg-card-content {
        opacity: 0.85;
        filter: none;
    }
    .apcc-pkg-complete {
        background: rgba(7, 9, 13, 0.15);
    }
    .apcc-pkg-complete-halo {
        width: 80px; height: 80px;
    }
    .apcc-pkg-complete-mark {
        width: 52px; height: 52px;
    }
}
</style>
@endpush
