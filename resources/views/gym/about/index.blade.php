@extends('gym.layouts.app')

@section('content')
<style>
    :root {
        --gp-canvas: #0b0d10;
        --gp-surface: #111318;
        --gp-surface-raised: #181b22;
        --gp-border: rgba(255,255,255,0.06);
        --gp-text: #f0f2f5;
    }
</style>

<div class="gym-public-page">
    <x-public.ambient />
    <div class="gym-public-page__content">

<div class="min-h-screen bg-transparent">

    {{-- Hero Banner --}}
    <section class="relative overflow-hidden py-24 sm:py-32">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b0d10]/65 via-[#111318]/45 to-[#0b0d10]/65"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-600/10 rounded-full blur-[150px] pointer-events-none"></div>
        <div class="absolute -top-32 -right-32 w-80 h-80 bg-red-500/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-red-700/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
            <span class="inline-block mb-6 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-red-400 bg-red-500/10 border border-red-500/20 rounded-full">باشگاه قدرت</span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight">
                درباره <span class="text-red-500">ما</span>
            </h1>
            <p class="mt-6 text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">
                داستان ما، داستان تلاش، استقامت و رسیدن به اوج است.
            </p>
            <div class="mt-8 mx-auto w-24 h-1 rounded-full bg-gradient-to-r from-red-600 to-red-400"></div>
        </div>
    </section>

    {{-- Owner Profile --}}
    <section class="relative max-w-5xl mx-auto px-4 -mt-4 pb-16">
        <div class="relative bg-[#181b22] border border-white/5 rounded-2xl overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-red-600/8 rounded-full blur-[80px] pointer-events-none"></div>

            <div class="p-8 sm:p-10">
                <div class="flex items-center gap-3 mb-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold tracking-wider uppercase text-red-400 bg-red-500/10 border border-red-500/20 rounded-full">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                        مدیر باشگاه
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row items-start gap-6">
                    <div class="flex-shrink-0 w-20 h-20 rounded-2xl bg-gradient-to-br from-red-500/20 to-red-700/20 border border-red-500/10 flex items-center justify-center">
                        <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $owner->name ?? 'باشگاه قدرت' }}</h2>
                        @if($owner->bio ?? '')
                            <p class="mt-4 text-gray-400 leading-relaxed text-base">{{ $owner->bio }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Page Content --}}
    @if($page->content ?? '')
    <section class="relative max-w-5xl mx-auto px-4 pb-16">
        <div class="relative bg-[#181b22] border border-white/5 rounded-2xl overflow-hidden">
            <div class="absolute -top-20 -left-20 w-60 h-60 bg-red-600/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="p-8 sm:p-10">
                <div class="flex items-center gap-3 mb-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold tracking-wider uppercase text-red-400 bg-red-500/10 border border-red-500/20 rounded-full">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                        معرفی باشگاه
                    </span>
                </div>

                <div class="prose prose-invert prose-lg max-w-none text-gray-300 leading-relaxed prose-headings:text-white prose-headings:font-bold prose-strong:text-white prose-a:text-red-400 prose-a:no-underline hover:prose-a:underline prose-img:rounded-xl prose-img:border prose-img:border-white/5">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Section --}}
    <section class="relative max-w-5xl mx-auto px-4 pb-24">
        <div class="relative bg-gradient-to-br from-red-600/10 via-[#181b22] to-[#181b22] border border-white/5 rounded-2xl overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-red-600/10 rounded-full blur-[150px] pointer-events-none"></div>

            <div class="relative z-10 p-10 sm:p-14 text-center">
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-4">
                    آماده‌ای <span class="text-red-500">شروع کنی؟</span>
                </h3>
                <p class="text-gray-400 mb-8 max-w-lg mx-auto">
                    همین الان ثبت‌نام کن و اولین قدم رو به سمت تغییر بردار.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-3.5 text-sm font-bold tracking-wide text-white bg-red-600 hover:bg-red-500 rounded-xl transition-all duration-300 shadow-lg shadow-red-600/20 hover:shadow-red-500/30 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        ثبت‌نام
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-3.5 text-sm font-bold tracking-wide text-gray-300 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 rounded-xl transition-all duration-300 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        ورود
                    </a>
                </div>
            </div>
        </div>
    </section>

    </div>
</div>
</div>
@endsection
