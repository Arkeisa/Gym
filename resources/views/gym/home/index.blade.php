@extends('gym.layouts.app')

@section('title', 'خانه - باشگاه قدرت')

@section('meta')
    <meta name="description" content="باشگاه آنلاین قدرت - بهترین برنامه‌های تمرینی و تغذیه با مربی حرفه‌ای">
    <meta property="og:title" content="باشگاه قدرت">
    <meta property="og:description" content="بهترین برنامه‌های تمرینی و تغذیه با مربی حرفه‌ای">
    <meta property="og:type" content="website">
@endsection

@push('styles')
<style>
    main:has(.gym-homepage) + footer {
        background-color: rgba(3, 7, 18, 0.55) !important;
        backdrop-filter: blur(8px);
    }
</style>
@endpush

@section('content')

<div class="gym-homepage" data-homepage-root>
    <x-public.threads-background
        color="1,1,1"
        :amplitude="1"
        :distance="0"
        :enable-mouse-interaction="false"
        class="gym-homepage__threads"
    />
    <div class="gym-homepage__overlay" aria-hidden="true"></div>
    <div class="gym-homepage__content">

<section data-hero-motion class="relative flex items-center overflow-hidden" style="min-height: max(620px, 82vh); max-height: 900px; isolation: isolate;">
    <div class="absolute inset-0 bg-gradient-to-bl from-[#0b0d10]/30 via-[#111318]/20 to-red-950/10 z-[1]"></div>
    <div class="absolute top-20 left-20 w-96 h-96 bg-red-600/10 rounded-full blur-[120px] z-[1]"></div>
    <div class="absolute bottom-20 right-20 w-80 h-80 bg-red-500/10 rounded-full blur-[120px] z-[1]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-600/5 rounded-full blur-[150px] z-[1]"></div>
    <div class="absolute inset-0 opacity-[0.03] z-[1]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23dc2626&quot; fill-opacity=&quot;0.4&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-black/10 to-transparent pointer-events-none z-[2]"></div>
    <div class="relative gym-public-shell py-16 sm:py-20 lg:py-32 w-full z-[3]">
        <div class="max-w-3xl">
            <span data-hero-motion-item="badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                شروع کنید به تغییر زندگیتان
            </span>
            <h1 data-hero-motion-item="heading" class="text-4xl sm:text-5xl lg:text-7xl font-black leading-tight mb-6" style="color: #f0f2f5;">
                بدنت رو <span style="color: #dc2626;">قوی</span> کن،
                <br>زندگیت رو <span style="color: #dc2626;">تغییر</span> بده
            </h1>
            <p data-hero-motion-item="description" class="text-lg sm:text-xl leading-relaxed mb-10 max-w-xl" style="color: #8b8fa3;">
                با بهترین برنامه‌های تمرینی و تغذیه‌ای، زیر نظر مربی مجرب، به اهداف تناسب اندام‌تون برسید.
            </p>
            <div data-hero-motion-item="actions" class="flex flex-wrap items-center gap-4">
                <a data-hero-cta-primary href="{{ route('packages.index') }}" class="group inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-red-600 text-white font-bold text-lg hover:bg-red-700 transition-all duration-300 shadow-lg shadow-red-600/25 hover:shadow-red-600/40 hover:-translate-y-0.5">
                    مشاهده پکیج‌ها
                    <svg width="20" height="20" class="w-5 h-5 rotate-180 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a data-hero-cta-secondary href="{{ route('videos.index') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-white/5 border border-white/10 text-white font-bold text-lg hover:bg-white/10 transition-all duration-300 hover:-translate-y-0.5">
                    <svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    ویدیوهای رایگان
                </a>
            </div>
        </div>
    </div>
    <div data-hero-motion-item="supporting" class="absolute bottom-0 left-0 right-0 z-20" style="background: rgba(17,19,24,0.8); backdrop-filter: blur(12px); border-top: 1px solid rgba(255,255,255,0.06);">
        <div class="gym-public-shell">
            <div class="grid grid-cols-3 divide-x divide-white/5">
                <div class="flex items-center gap-4 px-6 py-6">
                    <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-white">{{ number_format($stats['members_count'] ?? 1250) }}+</div>
                        <div class="text-sm" style="color: #8b8fa3;">عضو فعال</div>
                    </div>
                </div>
                <div class="flex items-center gap-4 px-6 py-6">
                    <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-white">{{ number_format($stats['videos_count'] ?? 350) }}+</div>
                        <div class="text-sm" style="color: #8b8fa3;">ویدیوی آموزشی</div>
                    </div>
                </div>
                <div class="flex items-center gap-4 px-6 py-6">
                    <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-white">{{ number_format($stats['packages_count'] ?? 15) }}+</div>
                        <div class="text-sm" style="color: #8b8fa3;">پکیج تمرینی</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section data-scroll-reveal-section class="relative py-20" style="background-color: rgba(11,13,16,0.45);">
    <div class="absolute top-0 right-0 w-96 h-96 bg-red-600/10 rounded-full blur-[120px]"></div>
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div data-scroll-reveal="heading" class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-2">پکیج‌های ویژه</h2>
            <p data-scroll-reveal="description" class="text-gray-400 max-w-2xl mx-auto">بهترین برنامه‌های تمرینی و تغذیه‌ای رو انتخاب کنید و به اهدافتون برسید.</p>
        </div>
        <div data-scroll-reveal-group data-scroll-reveal="items" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 2xl:grid-cols-6 gap-4">
            @forelse($featuredPackages as $package)
                <div data-scroll-reveal-item onclick="window.location='{{ route('packages.show', $package->slug) }}'" class="group rounded-xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-red-500/5 cursor-pointer relative" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);" onmouseenter="this.style.borderColor='rgba(220,38,38,0.3)'" onmouseleave="this.style.borderColor='rgba(255,255,255,0.06)'">
                    <div class="absolute top-2 right-2 z-10 px-2 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-bold shadow-lg shadow-red-600/30">
                        ویژه
                    </div>
                    <div class="aspect-[16/10] overflow-hidden" style="background: #1a1d24;">
                        <img src="{{ $package->thumbnail_url ?? '/images/package-placeholder.svg' }}" alt="{{ $package->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div class="p-3.5">
                        <h3 class="text-sm font-bold text-white mb-1 group-hover:text-red-400 transition-colors truncate">{{ $package->name }}</h3>
                        <p class="text-[11px] mb-2 line-clamp-1" style="color: #8b8fa3;">{{ $package->short_description_or_fallback }}</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-sm font-black text-red-400">{{ formatTomanPlain($package->price) }}</span>
                                <span class="text-[10px] mr-0.5" style="color: #8b8fa3;">تومان</span>
                            </div>
                            @auth
                                @if(in_array($package->id, $accessiblePackageIds ?? []))
                                    <a href="{{ route('packages.show', $package->slug) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[10px] font-medium hover:bg-emerald-700 transition-colors">
                                        شروع تمرین
                                    </a>
                                @elseif(in_array($package->id, $cartPackageIds ?? []))
                                    <a href="{{ route('member.cart.index') }}" onclick="event.stopPropagation()" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-yellow-600 text-white text-[10px] font-medium hover:bg-yellow-700 transition-colors">
                                        در سبد خرید
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('member.cart.add', ['package' => $package->id]) }}" class="inline add-to-cart-form">
                                        @csrf
                                        <button type="submit" onclick="event.stopPropagation();" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-600 text-white text-[10px] font-medium hover:bg-red-700 transition-colors add-to-cart-btn" data-cart-url="{{ route('member.cart.add', ['package' => $package->id]) }}" data-package-id="{{ $package->id }}">
                                            خرید
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('packages.show', $package->slug) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-600 text-white text-[10px] font-medium hover:bg-red-700 transition-colors">
                                    خرید
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center mx-auto mb-3" style="background: #181b22;">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p style="color: #8b8fa3;">هنوز پکیجی اضافه نشده است.</p>
                </div>
            @endforelse
        </div>
        <div data-scroll-reveal="cta" class="text-center mt-10">
            <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm font-bold hover:bg-white/10 transition-all">
                مشاهده همه پکیج‌ها
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

<section data-scroll-reveal-section class="relative py-24" style="background-color: rgba(17,19,24,0.45);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span data-scroll-reveal="badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                آموزشی
            </span>
            <h2 data-scroll-reveal="heading" class="text-3xl sm:text-4xl font-black text-white mb-4">ویدیوهای محبوب</h2>
            <p data-scroll-reveal="description" class="text-gray-400 max-w-2xl mx-auto">از ویدیوهای رایگان ما دیدن کنید و با تکنیک‌های درست تمرین آشنا بشید.</p>
        </div>
        <div data-scroll-reveal-group data-scroll-reveal="items" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($popularVideos as $video)
                @php
                    $cv = $popularVideoAccess[$video->id] ?? [];
                    $saleType = $cv['saleType'] ?? null;
                    $isAccessible = $cv['isAccessible'] ?? false;
                    $videoUrl = route('videos.show', $video->slug);
                    $isFree = $saleType === 'free';
                    $isStandalonePaid = $saleType === 'standalone_paid';
                    $isPackageVideo = $saleType === 'package_video';
                @endphp
                <a data-scroll-reveal-item href="{{ $videoUrl }}" class="group rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                    <div class="aspect-video relative overflow-hidden" style="background: #1a1d24;">
                        <img src="{{ $video->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $video->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                            <div class="w-14 h-14 rounded-full bg-red-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 scale-75 group-hover:scale-100 transition-all duration-300 shadow-xl shadow-red-600/30">
                                <svg class="w-6 h-6 text-white mr-[-2px]" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                        <span class="absolute bottom-2 left-2 px-2.5 py-1 rounded-lg bg-black/75 text-white text-xs font-medium backdrop-blur-sm">
                            {{ $video->formatted_duration ?? '۱۲:۳۰' }}
                        </span>
                        @if($video->difficulty)
                            <span class="absolute top-2 left-2 px-2.5 py-1 rounded-lg text-xs font-bold
                                {{ $video->difficulty === 'beginner' ? 'bg-emerald-500 text-white' : ($video->difficulty === 'intermediate' ? 'bg-yellow-500 text-white' : 'bg-red-500 text-white') }}">
                                {{ $video->difficulty === 'beginner' ? 'مبتدی' : ($video->difficulty === 'intermediate' ? 'متوسط' : 'پیشرفته') }}
                            </span>
                        @endif
                        @if($isFree)
                            <span class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-emerald-500/90 backdrop-blur-sm text-white text-xs font-bold shadow-sm flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                رایگان
                            </span>
                        @elseif(!$isAccessible)
                            @if($isStandalonePaid)
                                <span class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-black/75 text-white text-xs font-medium backdrop-blur-sm flex items-center gap-1 border border-white/10">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    قفل شده
                                </span>
                            @elseif($isPackageVideo)
                                <span class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-amber-500/20 text-amber-400 text-xs font-bold backdrop-blur-sm flex items-center gap-1 border border-amber-500/30">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    داخل پکیج
                                </span>
                            @else
                                <span class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-black/75 text-white text-xs font-medium backdrop-blur-sm flex items-center gap-1 border border-white/10">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    قفل شده
                                </span>
                            @endif
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-white group-hover:text-red-400 transition-colors line-clamp-1">{{ $video->title }}</h3>
                        @if($isStandalonePaid && ($cv['formattedPriceFull'] ?? null))
                            <div class="mt-1.5">
                                <span class="text-sm font-bold text-red-400">{{ $cv['formattedPriceFull'] }}</span>
                            </div>
                        @endif
                        <p class="text-sm mt-1 line-clamp-1" style="color: #8b8fa3;">{{ $video->categories->first()->name ?? 'بدنسازی' }}</p>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: #181b22;">
                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p style="color: #8b8fa3;">هنوز ویدیویی اضافه نشده است.</p>
                </div>
            @endforelse
        </div>
        <div data-scroll-reveal="cta" class="text-center mt-14">
            <a href="{{ route('videos.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl bg-red-600 text-white font-bold hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:shadow-red-600/40">
                مشاهده همه ویدیوها
                <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

<section data-scroll-reveal-section class="relative py-24" style="background-color: rgba(11,13,16,0.45);">
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-red-600/10 rounded-full blur-[120px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-16">
            <span data-scroll-reveal="badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                مزایای ما
            </span>
            <h2 data-scroll-reveal="heading" class="text-3xl sm:text-4xl font-black text-white mb-4">چرا باشگاه قدرت؟</h2>
            <p data-scroll-reveal="description" class="text-gray-400 max-w-2xl mx-auto">با امکانات ویژه و مربی مجرب، مسیر رسیدن به اهدافتون هموار میشه.</p>
        </div>
        <div data-scroll-reveal-group data-scroll-reveal="items" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div data-scroll-reveal-item class="p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">مربی با تجربه</h3>
                <p class="text-sm leading-relaxed" style="color: #8b8fa3;">مربی مجرب با مدارک بین‌المللی و سال‌ها سابقه حرفه‌ای در خدمت شماست.</p>
            </div>
            <div data-scroll-reveal-item class="p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">انعطاف‌پذیری زمانی</h3>
                <p class="text-sm leading-relaxed" style="color: #8b8fa3;">در هر ساعتی از شبانه‌روز که میخوای تمرین کن، برنامه‌ات آماده است.</p>
            </div>
            <div data-scroll-reveal-item class="p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">برنامه تغذیه</h3>
                <p class="text-sm leading-relaxed" style="color: #8b8fa3;">برنامه غذایی اختصاصی متناسب با اهداف و شرایط بدنی شما.</p>
            </div>
            <div data-scroll-reveal-item class="p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">پیگیری پیشرفت</h3>
                <p class="text-sm leading-relaxed" style="color: #8b8fa3;">رصد دقیق پیشرفت شما با نمودارها و گزارش‌های هفتگی و ماهانه.</p>
            </div>
            <div data-scroll-reveal-item class="p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">جامعه فعال</h3>
                <p class="text-sm leading-relaxed" style="color: #8b8fa3;">عضویت در جامعه‌ای پرانرژی از علاقه‌مندان تناسب اندام و تبادل تجربه.</p>
            </div>
            <div data-scroll-reveal-item class="p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">برنامه‌های معتبر</h3>
                <p class="text-sm leading-relaxed" style="color: #8b8fa3;">تمامی برنامه‌ها بر اساس استانداردهای بین‌المللی طراحی و ارائه میشن.</p>
            </div>
        </div>
    </div>
</section>

<section data-scroll-reveal-section class="relative py-24" style="background-color: rgba(17,19,24,0.45);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span data-scroll-reveal="badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    درباره ما
                </span>
                <h2 data-scroll-reveal="heading" class="text-3xl sm:text-4xl font-black text-white mb-6">باشگاه قدرت، خونه‌ی قهرمان‌ها</h2>
                <div data-scroll-reveal="description">
                    <p class="text-lg leading-relaxed mb-6" style="color: #8b8fa3;">
                        @if($ownerProfile && $ownerProfile->name)
                            {{ $ownerProfile->name }}
                        @else
                            مربی مجرب باشگاه قدرت
                        @endif
                        با هدف تغییر زندگی شما از طریق ورزش و تغذیه سالم فعالیت میکنه و با سال‌ها تجربه، اینجاییم تا مسیر رسیدن به بهترین نسخه خودتون رو هموار کنیم.
                    </p>
                    @if($ownerProfile && $ownerProfile->bio)
                        <p class="text-lg leading-relaxed mb-8" style="color: #8b8fa3;">{{ Str::limit($ownerProfile->bio, 200) }}</p>
                    @else
                        <p class="text-lg leading-relaxed mb-8" style="color: #8b8fa3;">با سال‌ها تجربه و هزاران موفقیت، اینجاییم تا مسیر رسیدن به بهترین نسخه خودتون رو هموار کنیم.</p>
                    @endif
                </div>
                <div data-scroll-reveal="cta">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-red-600 text-white font-bold hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:-translate-y-0.5">
                        بیشتر بخونید
                        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
            <div data-scroll-reveal="image" class="relative">
                <div class="rounded-3xl overflow-hidden" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                    @if($ownerProfile && $ownerProfile->photo_url)
                        <div class="aspect-[4/3]">
                            <img src="{{ $ownerProfile->photo_url }}" alt="{{ $ownerProfile->name ?? 'مربی' }}" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="aspect-[4/3] flex items-center justify-center">
                            <div class="text-center p-8">
                                <div class="w-20 h-20 rounded-2xl bg-red-500/10 flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-2">{{ $ownerProfile->name ?? 'مربی باشگاه' }}</h3>
                                <p class="text-sm" style="color: #8b8fa3;">بیش از ۱۰ سال تجربه حرفه‌ای</p>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-red-600/10 rounded-full blur-[80px]"></div>
            </div>
        </div>
    </div>
</section>

<section data-scroll-reveal-section class="relative py-24 overflow-hidden" style="background-color: rgba(11,13,16,0.45);">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23dc2626&quot; fill-opacity=&quot;0.4&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-600/10 rounded-full blur-[150px]"></div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div data-scroll-reveal-group class="p-12 sm:p-16 rounded-3xl" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
            <div class="w-20 h-20 rounded-2xl bg-red-500/10 flex items-center justify-center mx-auto mb-8">
                <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h2 data-scroll-reveal="heading" class="text-3xl sm:text-4xl font-black text-white mb-4">آماده‌ای شروع کنی؟</h2>
            @if($activeDiscount && $activeDiscount->isValid())
                <div data-scroll-reveal="description" class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-red-600/20 border border-red-500/30 text-red-400 text-sm font-bold mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    {{ $activeDiscount->percentage }}% تخفیف ویژه فعال است
                </div>
            @endif
            <p data-scroll-reveal="description" class="text-lg mb-10 leading-relaxed" style="color: #8b8fa3;">
                با ثبت‌نام رایگان، همین الان به دنیای تناسب اندام حرفه‌ای قدم بذار.
                <br>اولین قدم، شروع یک زندگی جدیده.
            </p>
            <div data-scroll-reveal="cta" class="flex flex-wrap items-center justify-center gap-4">
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-red-600 text-white font-bold text-lg hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:shadow-red-600/40 hover:-translate-y-0.5">
                        ثبت‌نام رایگان
                        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-white/5 border border-white/10 text-white font-bold text-lg hover:bg-white/10 transition-all">
                        مشاهده پکیج‌ها
                    </a>
                @else
                    @if(!empty($cartPackageIds) && count($cartPackageIds) > 0)
                        <a href="{{ route('member.cart.index') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-red-600 text-white font-bold text-lg hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:shadow-red-600/40 hover:-translate-y-0.5">
                            تکمیل خرید
                            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    @elseif(!empty($accessiblePackageIds) && count($accessiblePackageIds) > 0)
                        <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-red-600 text-white font-bold text-lg hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:shadow-red-600/40 hover:-translate-y-0.5">
                            شروع تمرین
                            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    @else
                        <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-red-600 text-white font-bold text-lg hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:shadow-red-600/40 hover:-translate-y-0.5">
                            مشاهده پکیج‌ها
                            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    @endif
                @endauth
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-white/5 border border-white/10 text-white font-bold text-lg hover:bg-white/10 transition-all">
                    درباره ما
                </a>
            </div>
        </div>
    </div>
</section>

<section data-scroll-reveal-section class="relative py-24" style="background-color: rgba(17,19,24,0.45);" x-data="{ open: null }">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span data-scroll-reveal="badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                سوالات متداول
            </span>
            <h2 data-scroll-reveal="heading" class="text-3xl sm:text-4xl font-black text-white mb-4">سوالات پرتکرار</h2>
            <p data-scroll-reveal="description" class="text-gray-400 max-w-2xl mx-auto">پاسخ سوالات رایج شما رو اینجا پیدا میکنید.</p>
        </div>
        <div data-scroll-reveal-group data-scroll-reveal="items" class="space-y-3">
            <div data-scroll-reveal-item class="rounded-2xl transition-all duration-300" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <button @click="open = open === 1 ? null : 1" @keydown.enter="open = open === 1 ? null : 1" @keydown.space.prevent="open = open === 1 ? null : 1" :aria-expanded="open === 1" aria-controls="faq-1" class="w-full flex items-center justify-between px-6 py-5 text-right">
                    <span class="font-bold text-white">آیا ثبت‌نام رایگان است؟</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="faq-1" x-show="open === 1" x-collapse x-cloak role="region">
                    <div class="px-6 pb-5 text-sm leading-relaxed" style="color: #8b8fa3;">
                        بله! ثبت‌نام در باشگاه قدرت کاملاً رایگانه و بدون نیاز به پرداخت هیچ هزینه‌ای میتونید عضو بشید و از محتوای رایگان استفاده کنید.
                    </div>
                </div>
            </div>
            <div data-scroll-reveal-item class="rounded-2xl transition-all duration-300" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <button @click="open = open === 2 ? null : 2" @keydown.enter="open = open === 2 ? null : 2" @keydown.space.prevent="open = open === 2 ? null : 2" :aria-expanded="open === 2" aria-controls="faq-2" class="w-full flex items-center justify-between px-6 py-5 text-right">
                    <span class="font-bold text-white">آیا امکان بازگشت وجه وجود داره؟</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="faq-2" x-show="open === 2" x-collapse x-cloak role="region">
                    <div class="px-6 pb-5 text-sm leading-relaxed" style="color: #8b8fa3;">
                        بله، در ۷ روز اول خرید هر پکیج امکان بازگشت وجه بدون قید و شرط وجود داره.
                    </div>
                </div>
            </div>
            <div data-scroll-reveal-item class="rounded-2xl transition-all duration-300" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <button @click="open = open === 3 ? null : 3" @keydown.enter="open = open === 3 ? null : 3" @keydown.space.prevent="open = open === 3 ? null : 3" :aria-expanded="open === 3" aria-controls="faq-3" class="w-full flex items-center justify-between px-6 py-5 text-right">
                    <span class="font-bold text-white">آیا به تجهیزات خاصی نیاز دارم؟</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="faq-3" x-show="open === 3" x-collapse x-cloak role="region">
                    <div class="px-6 pb-5 text-sm leading-relaxed" style="color: #8b8fa3;">
                        بیشتر برنامه‌های ما با حداقل تجهیزات قابل اجراست. در توضیحات هر پکیج لیست تجهیزات مورد نیاز ذکر شده.
                    </div>
                </div>
            </div>
            <div data-scroll-reveal-item class="rounded-2xl transition-all duration-300" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <button @click="open = open === 4 ? null : 4" @keydown.enter="open = open === 4 ? null : 4" @keydown.space.prevent="open = open === 4 ? null : 4" :aria-expanded="open === 4" aria-controls="faq-4" class="w-full flex items-center justify-between px-6 py-5 text-right">
                    <span class="font-bold text-white">آیا مربی مدارک معتبر داره؟</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="faq-4" x-show="open === 4" x-collapse x-cloak role="region">
                    <div class="px-6 pb-5 text-sm leading-relaxed" style="color: #8b8fa3;">
                        بله، مربی ما دارای مدارک بین‌المللی و سال‌ها تجربه حرفه‌ای در زمینه بدنسازی و تناسب اندام هستند.
                    </div>
                </div>
            </div>
            <div data-scroll-reveal-item class="rounded-2xl transition-all duration-300" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <button @click="open = open === 5 ? null : 5" @keydown.enter="open = open === 5 ? null : 5" @keydown.space.prevent="open = open === 5 ? null : 5" :aria-expanded="open === 5" aria-controls="faq-5" class="w-full flex items-center justify-between px-6 py-5 text-right">
                    <span class="font-bold text-white">چطور میتونم با مربی در ارتباط باشم؟</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="faq-5" x-show="open === 5" x-collapse x-cloak role="region">
                    <div class="px-6 pb-5 text-sm leading-relaxed" style="color: #8b8fa3;">
                        از طریق پنل کاربریتون میتونید سوالاتتون رو مستقیماً از مربی بپرسید و پاسخ بگیرید.
                    </div>
                </div>
            </div>
            <div data-scroll-reveal-item class="rounded-2xl transition-all duration-300" style="background: #181b22; border: 1px solid rgba(255,255,255,0.06);">
                <button @click="open = open === 6 ? null : 6" @keydown.enter="open = open === 6 ? null : 6" @keydown.space.prevent="open = open === 6 ? null : 6" :aria-expanded="open === 6" aria-controls="faq-6" class="w-full flex items-center justify-between px-6 py-5 text-right">
                    <span class="font-bold text-white">آیا برنامه‌ها قابل شخصی‌سازی هستن؟</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open === 6 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="faq-6" x-show="open === 6" x-collapse x-cloak role="region">
                    <div class="px-6 pb-5 text-sm leading-relaxed" style="color: #8b8fa3;">
                        بله، در پکیج‌های پیشرفته امکان شخصی‌سازی برنامه تمرینی و تغذیه متناسب با شرایط شما وجود داره.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var button = form.querySelector('.add-to-cart-btn');
            var originalText = button.innerHTML;
            var url = button.getAttribute('data-cart-url');
            button.disabled = true;
            button.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(function(response) {
                return response.json().then(function(data) {
                    if (!response.ok) throw data;
                    return data;
                });
            })
            .then(function(data) {
                if (typeof window.__dispatchToast === 'function') {
                    window.__dispatchToast({ type: 'success', message: data.message || 'پکیج به سبد خرید اضافه شد.' });
                } else {
                    var toastEl = document.createElement('div');
                    toastEl.setAttribute('data-notify', 'success');
                    toastEl.setAttribute('data-notify-message', data.message || 'پکیج به سبد خرید اضافه شد.');
                    toastEl.setAttribute('data-notify-timer', '3000');
                    toastEl.style.display = 'none';
                    document.body.appendChild(toastEl);
                }
                button.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> اضافه شد';
                button.className = button.className.replace('bg-red-600', 'bg-emerald-600').replace('hover:bg-red-700', 'hover:bg-emerald-700');
                setTimeout(function() { window.location.reload(); }, 1500);
            })
            .catch(function(error) {
                var msg = (error && error.message) ? error.message : 'خطا در افزودن به سبد خرید.';
                if (typeof window.__dispatchToast === 'function') {
                    window.__dispatchToast({ type: 'error', message: msg });
                } else {
                    var toastEl = document.createElement('div');
                    toastEl.setAttribute('data-notify', 'error');
                    toastEl.setAttribute('data-notify-message', msg);
                    toastEl.setAttribute('data-notify-timer', 'false');
                    toastEl.style.display = 'none';
                    document.body.appendChild(toastEl);
                }
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });
    });

</script>
@endpush
