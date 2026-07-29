@extends('layouts.member')

@section('title', 'بسته‌ها - باشگاه قدرت')

@section('meta')
    <meta name="description" content="لیست بسته‌های آموزشی و اشتراک باشگاه قدرت - بهترین برنامه‌ها برای رسیدن به اهداف ورزشی">
@endsection

@section('content')

{{-- Page Header --}}
<section class="pt-28 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="gp-section-label mb-4 inline-flex items-center gap-1.5">بسته‌های آموزشی</span>
            <h1 class="text-3xl sm:text-4xl font-black text-white mb-4">بسته‌های آموزشی</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">بسته‌های حرفه‌ای آموزشی و اشتراک باشگاه قدرت را بررسی کنید و بهترین گزینه را برای رسیدن به اهدافتان انتخاب کنید.</p>
        </div>

        {{-- Breadcrumb --}}
        <nav class="flex items-center justify-center gap-2 mt-6 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-red-400 transition-colors">خانه</a>
            <svg class="w-4 h-4 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-white font-medium">بسته‌ها</span>
        </nav>
    </div>
</section>

{{-- Filter Tabs --}}
<section class="py-6 border-b border-white/5 sticky top-16 lg:top-20 z-30 bg-[var(--gp-canvas)]/80 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div x-data="{ activeFilter: '{{ request('filter', 'all') }}' }" class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide">
            <button @click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-red-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10'" class="px-5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all">
                همه بسته‌ها
            </button>
            <button @click="activeFilter = 'strength'" :class="activeFilter === 'strength' ? 'bg-red-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10'" class="px-5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all">
                قدرتی
            </button>
            <button @click="activeFilter = 'fat-loss'" :class="activeFilter === 'fat-loss' ? 'bg-red-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10'" class="px-5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all">
                چربی‌سوزی
            </button>
            <button @click="activeFilter = 'bulk'" :class="activeFilter === 'bulk' ? 'bg-red-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10'" class="px-5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all">
                حجمی
            </button>
            <button @click="activeFilter = 'home'" :class="activeFilter === 'home' ? 'bg-red-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10'" class="px-5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all">
                خانگی
            </button>
        </div>
    </div>
</section>

{{-- Packages Grid --}}
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
            @forelse($packages ?? [] as $package)
                @php
                    $allBenefits = collect($package->benefits ?? [])
                        ->filter(fn ($b) => is_string($b) && trim($b) !== '')
                        ->values();
                    $visibleBenefits = $allBenefits->take(3);
                    $remainingCount = max($allBenefits->count() - 3, 0);
                @endphp
                <article class="group relative bg-[#181b22] rounded-2xl border border-white/5 overflow-hidden hover:border-red-500/30 transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                    <a href="{{ route('packages.show', $package->slug ?? $package->id) }}" class="absolute inset-0 z-10" aria-label="مشاهده جزئیات {{ $package->name }}"></a>

                    {{-- Featured Badge --}}
                    @if($package->is_featured)
                        <div class="absolute top-3 right-3 z-20 px-2.5 py-1 rounded-full bg-red-600/90 text-white text-[11px] font-bold flex items-center gap-1 shadow-lg shadow-red-600/30">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            ویژه
                        </div>
                    @endif

                    {{-- Thumbnail --}}
                    <div class="aspect-[16/10] overflow-hidden bg-[#111318] relative z-0">
                        <img src="{{ $package->thumbnail_url ?? '/images/package-placeholder.svg' }}" alt="{{ $package->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>

                    {{-- Content --}}
                    <div class="p-5 flex flex-col flex-1 relative z-0">
                        <div class="flex items-center gap-2 mb-2.5">
                            <span class="px-2 py-1 rounded-lg bg-red-600/15 text-red-400 text-[11px] font-medium leading-none">
                                سطح {{ $package->level ?? 1 }}
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-white leading-snug line-clamp-2 group-hover:text-red-400 transition-colors">{{ $package->name }}</h3>

                        <p class="text-xs text-gray-400 mt-1.5 line-clamp-3 leading-relaxed">{{ $package->short_description ?? $package->description }}</p>

                        {{-- Benefits --}}
                        <div class="mt-3 space-y-1.5 min-h-[4.5rem]">
                            @forelse($visibleBenefits as $benefit)
                                <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                    <svg class="w-3.5 h-3.5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="line-clamp-1">{{ $benefit }}</span>
                                </div>
                            @empty
                                <div class="flex items-center gap-1.5 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    <span>مزیتی ثبت نشده است</span>
                                </div>
                            @endforelse

                            @if($remainingCount > 0)
                                <a href="{{ route('packages.show', $package->slug ?? $package->id) }}" class="inline-flex items-center gap-1 text-xs text-red-400 hover:text-red-300 transition-colors mt-1" aria-label="مشاهده تمام مزایای پکیج {{ $package->name }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    {{ $remainingCount }} مورد دیگر
                                </a>
                            @endif
                        </div>

                        {{-- Footer --}}
                        <div class="mt-auto pt-4">
                            {{-- Meta --}}
                            <div class="flex items-center gap-3 text-xs text-gray-500 mb-3">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $package->duration_days ? $package->duration_days . ' روز' : '---' }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    {{ $package->videos_count ?? $package->videos()->count() }} ویدیو
                                </span>
                            </div>

                            {{-- Price & CTA --}}
                            <div class="flex items-center justify-between pt-3 border-t border-white/5">
                                <div>
                                    <span class="text-lg font-black text-red-400">{{ number_format($package->price ?? 0) }}</span>
                                    <span class="text-[10px] text-gray-500 mr-0.5">تومان</span>
                                </div>
                                <a href="{{ route('packages.show', $package->slug ?? $package->id) }}" class="relative z-20 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-medium hover:bg-red-700 transition-all" onclick="event.stopPropagation();">
                                    مشاهده جزئیات
                                    <svg class="w-3.5 h-3.5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                {{-- Empty State --}}
                <div class="col-span-full text-center py-20">
                    <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">هنوز بسته‌ای ثبت نشده</h3>
                    <p class="text-gray-500">در حال حاضر بسته آموزشی فعالی وجود ندارد. به زودی بسته‌های جدید اضافه می‌شود.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if(isset($packages) && $packages->hasPages())
            <div class="mt-12">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</section>

@endsection
