@extends('layouts.member')

@section('title', 'برنامه ' . $package->name)

@section('content')
<div class="mws-page" data-member-package-workspace>

    {{-- Breadcrumb --}}
    <nav class="mws-crumb" aria-label="Breadcrumb">
        <a href="{{ route('member.dashboard') }}">داشبورد</a>
        <span class="mws-crumb-sep">/</span>
        <span class="mws-crumb-current">{{ $package->name }}</span>
    </nav>

    {{-- Header Card --}}
    <section class="mws-header" data-pc-card>
        <div class="mws-header-accent" aria-hidden="true"></div>
        <div class="mws-header-inner">
            <div class="mws-header-main">
                <div class="mws-header-icon" aria-hidden="true">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="mws-header-info">
                    <div class="mws-header-meta">
                        @if($package->level_label)
                            <span class="mws-chip">{{ $package->level_label }}</span>
                        @endif
                        @if($package->formatted_duration)
                            <span class="mws-chip">{{ $package->formatted_duration }}</span>
                        @endif
                        @if($hasAccess)
                            <span class="mws-badge mws-badge--active">
                                {{ $accessSource === 'subscription' ? 'عضویت فعال' : 'دسترسی ویژه فعال' }}
                            </span>
                        @else
                            <span class="mws-badge mws-badge--inactive">
                                {{ $package->price > 0 ? 'بدون دسترسی' : 'رایگان' }}
                            </span>
                        @endif
                    </div>
                    <h1 class="mws-header-title">{{ $package->name }}</h1>
                    @if($package->short_description)
                        <p class="mws-header-desc">{{ $package->short_description }}</p>
                    @endif
                    @if($package->description)
                        <p class="mws-header-desc mws-header-desc--muted">{{ $package->description }}</p>
                    @endif
                </div>
            </div>

            <div class="mws-header-side">
                <div class="mws-header-stat">
                    <span class="mws-header-stat-val">{{ $packageProgress['percent'] }}%</span>
                    <span class="mws-header-stat-lbl">پیشرفت برنامه</span>
                </div>
                <div class="mws-header-progress">
                    <div class="mws-progress"><div class="mws-progress-fill" style="width: {{ $packageProgress['percent'] }}%"></div></div>
                </div>
                <div class="mws-header-meta-row">
                    <span class="mws-header-meta-item">{{ $packageProgress['completed'] }} / {{ $packageProgress['total'] }} ویدیو</span>
                    @if($accessEndsAt)
                        <span class="mws-header-meta-item">تا {{ \Morilog\Jalali\Jalalian::fromCarbon($accessEndsAt)->format('Y/m/d') }}</span>
                    @endif
                </div>
                @if($hasAccess && $package->price > 0)
                    <a href="{{ route('member.orders.index') }}" class="mws-btn mws-btn--ghost">تاریخچه سفارش‌ها</a>
                @endif
            </div>

            <div class="mws-header-actions">
                @if($hasAccess && $firstUnwatched)
                    <a href="{{ route('videos.show', $firstUnwatched->slug) }}" class="mws-btn mws-btn--primary mws-btn--lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        ادامه تمرین
                    </a>
                @elseif($hasAccess && $package->videos->count())
                    <a href="{{ route('videos.show', $package->videos->first()->slug) }}" class="mws-btn mws-btn--primary mws-btn--lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        تماشای برنامه
                    </a>
                @else
                    <a href="{{ route('packages.show', $package->slug) }}" class="mws-btn mws-btn--primary mws-btn--lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        خرید پکیج
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Episodes / Lessons --}}
    <section class="mws-episodes" aria-label="درس‌های برنامه">
        <div class="mws-episodes-head">
            <h2 class="mws-episodes-title">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                درس‌ها
            </h2>
            <span class="mws-episodes-count">{{ $package->videos->count() }} ویدیو</span>
        </div>

        @if($package->videos->count())
            <ol class="mws-episode-list">
                @foreach($package->videos as $video)
                    @php $va = $videoAccess[$video->id]; @endphp
                    <li class="mws-episode {{ $va['canWatch'] ? '' : 'mws-episode--locked' }}{{ $va['completed'] ? ' mws-episode--completed' : '' }}" data-video-id="{{ $video->id }}">
                        <div class="mws-episode-thumb">
                            @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy" width="200" height="112">
                            @else
                                <div class="mws-episode-thumb-ph">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            @endif
                            @if($video->formatted_duration)
                                <span class="mws-episode-duration">{{ $video->formatted_duration }}</span>
                            @endif
                            @unless($va['canWatch'])
                                <span class="mws-episode-lock" aria-label="قفل">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </span>
                            @endunless
                            @if($va['completed'])
                                <div class="mws-episode-complete" aria-hidden="true">
                                    <span class="mws-episode-complete-halo"></span>
                                    <span class="mws-episode-complete-mark">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="mws-episode-main">
                            <div class="mws-episode-head">
                                <span class="mws-episode-num">#{{ $video->pivot->episode_number ?? $loop->iteration }}</span>
                                <h3 class="mws-episode-title">{{ $video->title }}</h3>
                                @if($va['completed'])
                                    <span class="mws-badge mws-badge--done">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        تکمیل شده
                                    </span>
                                @endif
                            </div>
                            @if($video->short_description)
                                <p class="mws-episode-desc">{{ $video->short_description }}</p>
                            @endif
                            @if($va['canWatch'] && $va['progress'] > 0)
                                <div class="mws-episode-progress">
                                    <div class="mws-progress mws-progress--sm">
                                        <div class="mws-progress-fill" style="width: {{ $va['progress'] }}%"></div>
                                    </div>
                                    <span class="mws-episode-progress-text">{{ $va['progress'] }}%</span>
                                </div>
                            @endif
                        </div>

                        <div class="mws-episode-actions">
                            @if($va['canWatch'])
                                <a href="{{ route('videos.show', $video->slug) }}" class="mws-btn mws-btn--primary mws-btn--sm">
                                    {{ $va['progress'] > 0 ? 'ادامه' : 'پخش' }}
                                </a>
                            @else
                                <a href="{{ route('packages.show', $package->slug) }}" class="mws-btn mws-btn--ghost mws-btn--sm">خرید پکیج</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @else
            <div class="mws-empty">
                <p>ویدیویی برای این برنامه منتشر نشده است.</p>
            </div>
        @endif
    </section>
</div>
@endsection

@push('styles')
<style>
/* ================================================================
   MEMBER PACKAGE WORKSPACE
   Dark premium surfaces matching the Athlete Command Center.
   ================================================================ */
.mws-page {
    position: relative;
    max-width: 960px;
    margin: 0 auto;
    color: #e2e8f0;
}

.mws-crumb {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.8rem; color: #64748b; margin-bottom: 1.25rem;
}
.mws-crumb a { color: #94a3b8; text-decoration: none; transition: color 160ms ease; }
.mws-crumb a:hover { color: #f87171; }
.mws-crumb-sep { color: #475569; }
.mws-crumb-current { color: #e2e8f0; font-weight: 600; }

.mws-header {
    position: relative;
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.10) 0%, rgba(11, 15, 24, 0.9) 45%);
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 1.25rem;
    overflow: hidden;
    margin-bottom: 1.5rem;
    -webkit-backdrop-filter: blur(20px) saturate(125%);
    backdrop-filter: blur(20px) saturate(125%);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.05);
}
.mws-header-accent { height: 3px; background: linear-gradient(90deg, #dc2626, #7c3aed, #dc2626); }
.mws-header-inner { padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; }
@media (min-width: 768px) {
    .mws-header-inner { padding: 2rem; display: grid; grid-template-columns: 1fr auto; align-items: start; gap: 1.5rem 2rem; }
}

.mws-header-main { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; }
.mws-header-icon {
    width: 56px; height: 56px; border-radius: 1rem; flex-shrink: 0;
    background: rgba(220, 38, 38, 0.12); color: #f87171;
    display: flex; align-items: center; justify-content: center;
}
.mws-header-meta { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem; }
.mws-chip {
    display: inline-flex; align-items: center;
    padding: 3px 10px; border-radius: 9999px;
    font-size: 0.7rem; font-weight: 600; white-space: nowrap;
    background: rgba(255, 255, 255, 0.06); color: #94a3b8;
    border: 1px solid rgba(255, 255, 255, 0.1);
}
.mws-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 12px; border-radius: 9999px;
    font-size: 0.7rem; font-weight: 700; white-space: nowrap;
}
.mws-badge--active { background: rgba(34, 197, 94, 0.15); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.25); }
.mws-badge--inactive { background: rgba(255, 255, 255, 0.06); color: #94a3b8; border: 1px solid rgba(255, 255, 255, 0.1); }
.mws-badge--done { background: rgba(34, 197, 94, 0.12); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.2); }
.mws-badge--warn { background: rgba(234, 179, 8, 0.12); color: #fbbf24; border: 1px solid rgba(234, 179, 8, 0.25); }

.mws-header-title { font-size: 1.5rem; font-weight: 800; color: #f8fafc; line-height: 1.3; }
@media (min-width: 640px) { .mws-header-title { font-size: 1.75rem; } }
.mws-header-desc { font-size: 0.875rem; color: #94a3b8; margin-top: 0.5rem; line-height: 1.7; max-width: 560px; }
.mws-header-desc--muted { color: #64748b; font-size: 0.8rem; }

.mws-header-side { min-width: 0; }
.mws-header-stat { display: flex; align-items: baseline; gap: 0.5rem; }
.mws-header-stat-val { font-size: 1.75rem; font-weight: 800; color: #22c55e; font-variant-numeric: tabular-nums; }
.mws-header-stat-lbl { font-size: 0.75rem; color: #64748b; font-weight: 600; }
.mws-header-progress { margin-top: 0.5rem; }
.mws-header-meta-row { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.5rem; }
.mws-header-meta-item { font-size: 0.75rem; color: #94a3b8; }

.mws-header-actions { grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 0.75rem; }

.mws-episodes { margin-top: 0.25rem; }
.mws-episodes-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1rem;
}
.mws-episodes-title { display: flex; align-items: center; gap: 0.5rem; font-size: 1rem; font-weight: 800; color: #e2e8f0; }
.mws-episodes-count { font-size: 0.75rem; color: #64748b; font-weight: 600; }

.mws-episode-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 0.75rem; }
.mws-episode {
    display: flex; align-items: center; gap: 1rem;
    padding: 0.875rem;
    background: rgba(11, 15, 24, 0.64);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 1rem;
    -webkit-backdrop-filter: blur(16px) saturate(125%);
    backdrop-filter: blur(16px) saturate(125%);
    transition: border-color 180ms ease;
}
.mws-episode:hover { border-color: rgba(220, 38, 38, 0.25); }
.mws-episode--locked { opacity: 0.85; }

.mws-episode-thumb { position: relative; flex-shrink: 0; border-radius: 0.75rem; overflow: hidden; width: 96px; }
@media (min-width: 640px) { .mws-episode-thumb { width: 152px; } }
.mws-episode-thumb img { display: block; width: 100%; height: 64px; object-fit: cover; }
@media (min-width: 640px) { .mws-episode-thumb img { height: 88px; } }
.mws-episode-thumb-ph {
    width: 100%; height: 64px; background: rgba(255, 255, 255, 0.04);
    display: flex; align-items: center; justify-content: center; color: #475569;
}
@media (min-width: 640px) { .mws-episode-thumb-ph { height: 88px; } }
.mws-episode-duration {
    position: absolute; bottom: 4px; left: 4px;
    padding: 1px 7px; border-radius: 0.375rem;
    background: rgba(0, 0, 0, 0.75); color: #fff;
    font-size: 0.65rem; font-weight: 600;
}
.mws-episode-lock {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    background: rgba(0, 0, 0, 0.45); color: #fff;
}

/* ── Completed episode overlay (premium dimmed check) ── */
.mws-episode--completed .mws-episode-thumb img,
.mws-episode--completed .mws-episode-thumb-ph {
    filter: blur(1.5px) saturate(0.85);
    opacity: 0.65;
    transition: filter 220ms ease, opacity 220ms ease;
}
.mws-episode-complete {
    position: absolute; inset: 0; z-index: 2;
    display: flex; align-items: center; justify-content: center;
    background: rgba(7, 9, 13, 0.32);
    pointer-events: none;
    transition: opacity 220ms ease, background-color 220ms ease;
}
.mws-episode-complete-halo {
    position: absolute; width: 60px; height: 60px; border-radius: 50%;
    background: radial-gradient(circle, rgba(34, 197, 94, 0.28) 0%, rgba(34, 197, 94, 0.05) 55%, transparent 72%);
    filter: blur(10px);
}
.mws-episode-complete-mark {
    position: relative; width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: rgba(10, 16, 13, 0.92);
    border: 2px solid rgba(34, 197, 94, 0.8);
    color: #22c55e;
    box-shadow: 0 0 18px rgba(34, 197, 94, 0.2);
    transition: transform 220ms ease;
}
.mws-episode--completed:hover .mws-episode-complete,
.mws-episode--completed:focus-within .mws-episode-complete {
    opacity: 0;
    background-color: transparent;
}
.mws-episode--completed:hover .mws-episode-thumb img,
.mws-episode--completed:focus-within .mws-episode-thumb img,
.mws-episode--completed:hover .mws-episode-thumb-ph,
.mws-episode--completed:focus-within .mws-episode-thumb-ph {
    filter: none;
    opacity: 1;
}
.mws-episode--completed:hover .mws-episode-complete-mark,
.mws-episode--completed:focus-within .mws-episode-complete-mark {
    transform: scale(1.06);
}
@media (prefers-reduced-motion: reduce) {
    .mws-episode--completed .mws-episode-thumb img,
    .mws-episode--completed .mws-episode-thumb-ph,
    .mws-episode-complete,
    .mws-episode-complete-mark {
        transition: none !important;
        transform: none !important;
    }
    .mws-episode--completed .mws-episode-thumb img,
    .mws-episode--completed .mws-episode-thumb-ph { filter: none; opacity: 1; }
    .mws-episode-complete { opacity: 0; background-color: transparent; }
}
@media (hover: none) {
    .mws-episode--completed .mws-episode-thumb img,
    .mws-episode--completed .mws-episode-thumb-ph { opacity: 0.85; filter: none; }
    .mws-episode-complete { background: rgba(7, 9, 13, 0.15); }
    .mws-episode-complete-halo { width: 48px; height: 48px; }
    .mws-episode-complete-mark { width: 26px; height: 26px; }
}

.mws-episode-main { flex: 1; min-width: 0; }
.mws-episode-head { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
.mws-episode-num {
    font-size: 0.7rem; font-weight: 800; color: #f87171;
    background: rgba(220, 38, 38, 0.12); border-radius: 0.5rem;
    padding: 2px 7px; flex-shrink: 0;
}
.mws-episode-title {
    font-size: 0.875rem; font-weight: 700; color: #e2e8f0; line-height: 1.4;
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.mws-episode-desc {
    font-size: 0.75rem; color: #64748b; margin-top: 0.25rem; line-height: 1.6;
    display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;
}
.mws-episode-progress { display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; max-width: 260px; }
.mws-episode-progress-text { font-size: 0.65rem; color: #64748b; font-weight: 600; }

.mws-episode-actions { flex-shrink: 0; }

.mws-progress { width: 100%; height: 6px; background: rgba(255, 255, 255, 0.08); border-radius: 9999px; overflow: hidden; }
.mws-progress--sm { height: 4px; }
.mws-progress-fill { height: 100%; border-radius: 9999px; background: linear-gradient(90deg, #dc2626, #f87171); transition: width 600ms cubic-bezier(0.4, 0, 0.2, 1); }

.mws-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    font-weight: 700; border-radius: 0.875rem; cursor: pointer;
    white-space: nowrap; text-decoration: none;
    transition: all 160ms ease; border: none;
}
.mws-btn--sm { padding: 0.5rem 1rem; font-size: 0.8rem; border-radius: 0.75rem; }
.mws-btn--lg { padding: 0.75rem 1.75rem; font-size: 0.95rem; border-radius: 1rem; }
.mws-btn:not(.mws-btn--sm):not(.mws-btn--lg) { padding: 0.625rem 1.25rem; font-size: 0.85rem; }
.mws-btn--primary { color: #fff; background: linear-gradient(135deg, #dc2626, #991b1b); box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3); }
.mws-btn--primary:hover { box-shadow: 0 4px 20px rgba(220, 38, 38, 0.4); transform: translateY(-1px); }
.mws-btn--primary:active { transform: translateY(0) scale(0.98); }
.mws-btn--ghost { color: #94a3b8; background: transparent; border: 1px solid rgba(255, 255, 255, 0.1); }
.mws-btn--ghost:hover { color: #e2e8f0; background: rgba(255, 255, 255, 0.06); }

.mws-empty {
    padding: 2.5rem; text-align: center; color: #94a3b8; font-size: 0.875rem;
    border: 1px dashed rgba(255, 255, 255, 0.12); border-radius: 1rem;
    background: rgba(11, 15, 24, 0.5);
}

.mws-btn:focus-visible, .mws-crumb a:focus-visible {
    outline: 2px solid #dc2626; outline-offset: 2px;
}

@media (prefers-reduced-motion: reduce) {
    .mws-btn, .mws-episode, .mws-progress-fill { transition: none !important; transform: none !important; }
}
</style>
@endpush
