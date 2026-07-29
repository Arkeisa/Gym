@extends('layouts.member')

@section('title', ($package->name ?? 'پکیج') . ' - باشگاه')

@section('content')

<section class="pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 mb-8 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-red-400 transition-colors">خانه</a>
            <svg class="w-4 h-4 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('packages.index') }}" class="text-gray-500 hover:text-red-400 transition-colors">پکیج‌ها</a>
            <svg class="w-4 h-4 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-white font-medium">{{ $package->name ?? 'پکیج' }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">

                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if($package->featured)
                            <span class="px-3 py-1.5 rounded-full bg-red-600/90 text-white text-xs font-bold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                ویژه
                            </span>
                        @endif
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black text-white mb-4">{{ $package->name ?? 'نام بسته' }}</h1>
                    @if($package->short_description)
                        <p class="text-gray-400 leading-relaxed text-lg">{{ $package->short_description }}</p>
                    @elseif($package->description)
                        <p class="text-gray-400 leading-relaxed text-lg">{{ Str::limit($package->description, 200) }}</p>
                    @endif
                </div>

                {{-- Quick Stats --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div class="text-center p-4 rounded-2xl bg-white/[0.03] border border-white/5">
                        <svg class="w-6 h-6 text-red-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="font-bold text-white">{{ $package->duration_days ? $package->duration_days . ' روز' : '---' }}</div>
                        <div class="text-xs text-gray-500 mt-1">مدت دوره</div>
                    </div>
                    <div class="text-center p-4 rounded-2xl bg-white/[0.03] border border-white/5">
                        <svg class="w-6 h-6 text-red-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <div class="font-bold text-white">{{ $package->videos_count ?? $package->videos()->count() }} ویدیو</div>
                        <div class="text-xs text-gray-500 mt-1">ویدیوهای آموزشی</div>
                    </div>
                    <div class="text-center p-4 rounded-2xl bg-white/[0.03] border border-white/5">
                        <svg class="w-6 h-6 text-emerald-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="font-bold text-white">{{ $package->subscriptions_count ?? $package->subscriptions()->count() }} عضو</div>
                        <div class="text-xs text-gray-500 mt-1">عضو فعال</div>
                    </div>
                </div>

                {{-- Description --}}
                @if($package->description)
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-8">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        توضیحات بسته
                    </h2>
                    <div class="prose prose-invert prose-gray max-w-none text-gray-400 leading-relaxed">
                        {!! $package->description !!}
                    </div>
                </div>
                @endif

                {{-- Benefits --}}
                @if($package->benefits && count($package->benefits) > 0)
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-8">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        مزایای بسته
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($package->benefits as $benefit)
                            <div class="flex items-center gap-3 p-4 rounded-xl bg-white/5 border border-white/5">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="text-sm font-medium text-gray-300">{{ $benefit }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Package Videos --}}
                @if($package->videos->isNotEmpty())
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-8">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        ویدیوهای این پکیج
                    </h2>
                    <div class="space-y-3">
                        @foreach($package->videos as $video)
                            @php
                                $access = $videoAccess[$video->id] ?? ['canWatch' => false, 'progress' => null];
                                $episode = $video->pivot?->episode_number;
                                $progress = $access['progress'];
                            @endphp
                            <div class="group flex items-center gap-4 p-4 rounded-xl bg-white/5 border border-white/5 transition-all @if($access['canWatch']) hover:border-red-500/30 cursor-pointer @else opacity-60 @endif"
                                @if($access['canWatch'])
                                    onclick="window.location='{{ route('member.videos.play', $video->slug ?? $video->id) }}'"
                                @elseif(auth()->guest())
                                    onclick="window.location='{{ route('login', ['redirect' => request()->url()]) }}'"
                                @endif>
                                {{-- Episode Number --}}
                                <div class="w-10 h-10 rounded-full bg-[#252830] border border-white/10 flex items-center justify-center flex-shrink-0">
                                    @if($episode)
                                        <span class="text-sm font-bold text-red-400">{{ $episode }}</span>
                                    @else
                                        <span class="text-xs font-medium text-gray-500">-</span>
                                    @endif
                                </div>
                                {{-- Thumbnail --}}
                                <div class="w-20 h-14 rounded-lg overflow-hidden bg-[#111318] flex-shrink-0 relative">
                                    <img src="{{ $video->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $video->title }}" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                                        @if($access['canWatch'])
                                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        @else
                                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                        @endif
                                    </div>
                                </div>
                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-medium text-white text-sm truncate">{{ $video->title }}</h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-xs text-gray-500">{{ $video->formatted_duration ?? 'مدت نامشخص' }}</span>
                                        @if($video->is_free_preview)
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 text-[10px] font-medium">رایگان</span>
                                        @endif
                                        @if(!$access['canWatch'] && auth()->check())
                                            <span class="px-2 py-0.5 rounded-full bg-red-500/15 text-red-400 text-[10px] font-medium">قفل</span>
                                        @endif
                                    </div>
                                    {{-- Progress Bar --}}
                                    @if($access['canWatch'] && $progress !== null && $progress < 100)
                                        <div class="mt-2 w-full h-1.5 rounded-full bg-[#252830] overflow-hidden">
                                            <div class="h-full rounded-full bg-red-500 transition-all duration-500" style="width: {{ min($progress, 100) }}%"></div>
                                        </div>
                                        <span class="text-[10px] text-gray-500 mt-0.5 block">{{ round($progress) }}% تکمیل</span>
                                    @elseif($access['canWatch'] && $progress !== null && $progress >= 100)
                                        <div class="mt-1 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-[10px] text-emerald-400 font-medium">تکمیل شده</span>
                                        </div>
                                    @endif
                                </div>
                                {{-- Action Icon --}}
                                @if($access['canWatch'])
                                    <svg class="w-5 h-5 text-gray-500 group-hover:text-red-400 transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                @elseif(auth()->guest())
                                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                @else
                                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-6">
                    {{-- Purchase Card --}}
                    <div class="bg-[#181b22] rounded-2xl border border-white/5 overflow-hidden">
                        <div class="p-8 text-center">
                            <div class="text-4xl font-black text-white mb-6">{{ number_format($package->price ?? 0) }} <span class="text-lg text-gray-500">تومان</span></div>

                            @auth
                                @if(auth()->user()->hasAccessToPackage($package->id))
                                    <div class="w-full py-4 rounded-2xl bg-emerald-500/15 text-emerald-400 font-bold text-lg flex items-center justify-center gap-2 border border-emerald-500/20">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        اشتراک فعال
                                    </div>
                                    <a href="{{ route('member.videos.play', $package->videos->first()?->slug ?? $package->videos->first()?->id) }}" class="block w-full py-4 rounded-2xl bg-red-600 text-white font-bold text-lg text-center hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 mt-3">
                                        شروع تمرین
                                    </a>
                                @else
                                    @php
                                        $cartService = app(\App\Services\CartService::class);
                                        $inCart = $cartService->hasItem($package->id);
                                    @endphp
                                    @if($inCart)
                                        <a href="{{ route('member.cart.index') }}" class="block w-full py-4 rounded-2xl bg-orange-600 text-white font-bold text-lg text-center hover:bg-orange-500 transition-all shadow-lg shadow-orange-600/25 mt-3">
                                            مشاهده سبد خرید
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('member.cart.add', $package) }}" class="mt-3">
                                            @csrf
                                            <button type="submit" class="w-full py-4 rounded-2xl bg-red-600 text-white font-bold text-lg text-center hover:bg-red-700 transition-all shadow-lg shadow-red-600/25 hover:shadow-red-600/40">
                                                افزودن به سبد خرید
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login', ['redirect' => request()->url()]) }}" class="block w-full py-4 rounded-2xl bg-red-600 text-white font-bold text-lg text-center hover:bg-red-700 transition-all shadow-lg shadow-red-600/25">
                                    ورود برای خرید
                                </a>
                            @endauth

                            <p class="text-xs text-gray-500 mt-4">امکان بازگشت وجه تا ۷ روز پس از خرید</p>
                        </div>

                        <div class="border-t border-white/5 p-6 space-y-4">
                            <h3 class="font-bold text-white text-sm">چه چیزی دریافت می‌کنید:</h3>
                            @foreach($package->benefits ?? ['دسترسی کامل به تمام ویدیوها', 'برنامه تمرینی اختصاصی', 'پشتیبانی مربی', 'گواهی پایان دوره'] as $item)
                                <div class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    {{ $item }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Share --}}
                    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
                        <h3 class="font-bold text-white mb-4">اشتراک‌گذاری</h3>
                        <div class="flex items-center gap-3">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('packages.show', $package->slug)) }}" target="_blank" class="w-10 h-10 rounded-xl bg-blue-400 text-white flex items-center justify-center hover:bg-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($package->name . ' - ' . route('packages.show', $package->slug)) }}" target="_blank" class="w-10 h-10 rounded-xl bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
