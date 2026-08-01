<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0d10">
    @yield('meta')
    <title>@yield('title', 'پنل کاربری') - باشگاه قدرت</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="/fonts/Vazirmatn-Regular.woff2">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>[x-cloak]{display:none!important}
    .badge-pulse{animation:badge-pulse 2s ease-in-out infinite}@keyframes badge-pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}@media(prefers-reduced-motion:reduce){.badge-pulse{animation:none}}</style>
    @stack('styles')
</head>
<body class="font-vazir bg-[var(--gp-canvas)] text-gray-100 antialiased">

<div x-data="{ mobileNav: false }" class="min-h-screen flex flex-col">

    {{-- Top Navigation --}}
    <nav class="sticky top-0 z-50 bg-[var(--gp-surface)]/80 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-600/30">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-white hidden sm:block">باشگاه قدرت</span>
                    </a>
                </div>

                {{-- Desktop Nav Links --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors text-gray-400 hover:text-white hover:bg-white/5">
                        بازگشت به خانه
                    </a>
                    <a href="{{ route('member.dashboard') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('member.dashboard') ? 'bg-red-600/15 text-red-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        داشبورد
                    </a>
                    <a href="{{ route('videos.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('videos.*') ? 'bg-red-600/15 text-red-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        ویدیوها
                    </a>
                    <a href="{{ route('packages.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('packages.*') ? 'bg-red-600/15 text-red-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        پکیج‌ها
                    </a>
                </div>

                {{-- Right Side: Cart + Admin link + Profile --}}
                <div class="flex items-center gap-3">
                    {{-- Cart Icon --}}
                    <a href="{{ route('member.cart.index') }}" class="relative p-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-gray-400 hover:text-white" aria-label="سبد خرید"
                       x-data="{ cartCount: 0 }"
                       x-init="fetch('{{ route('cart.count') }}').then(r=>r.json()).then(d=>{ cartCount = d.count || 0; }).catch(()=>{ cartCount = 0; })">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        <span x-show="cartCount > 0" x-cloak class="absolute -top-1 -left-1 w-5 h-5 rounded-full bg-red-500 text-[10px] font-bold flex items-center justify-center badge-pulse" x-text="cartCount" aria-live="polite"></span>
                    </a>

                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-purple-400 bg-purple-500/15 rounded-lg hover:bg-purple-500/25 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            پنل مدیریت
                        </a>
                    @endif

                    @auth
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 px-3 py-1.5 rounded-xl hover:bg-white/5 transition-colors">
                            @if(auth()->user()->profile_photo_url)
                                <img src="{{ auth()->user()->profile_photo_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                            @else
                                <span class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </span>
                            @endif
                            <span class="hidden sm:block text-sm font-medium text-gray-300">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak x-transition @click.outside="open = false" class="absolute left-0 mt-2 w-52 bg-[var(--gp-surface-raised)] rounded-xl shadow-xl border border-white/10 py-2 z-50">
                            <div class="px-4 py-2 border-b border-white/10">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->full_name }}</p>
                                <p class="text-xs text-gray-500" dir="ltr">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('member.dashboard') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-colors">داشبورد</a>
                            <a href="{{ route('member.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-colors">پروفایل</a>
                            <hr class="my-1 border-white/10">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">خروج</button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium text-white bg-red-600 hover:bg-red-700 transition-colors shadow-lg shadow-red-600/25">
                        ورود
                    </a>
                    @endauth

                    {{-- Mobile Menu Toggle --}}
                    <button @click="mobileNav = !mobileNav" class="md:hidden p-2 rounded-lg hover:bg-white/5 transition-colors text-gray-400 hover:text-white">
                        <svg x-show="!mobileNav" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileNav" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Nav --}}
        <div x-show="mobileNav" x-cloak x-transition class="md:hidden border-t border-white/5 bg-[var(--gp-surface)]">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition-colors">بازگشت به خانه</a>
                <a href="{{ route('member.dashboard') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition-colors">داشبورد</a>
                <a href="{{ route('videos.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition-colors">ویدیوها</a>
                <a href="{{ route('packages.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition-colors">پکیج‌ها</a>
                <a href="{{ route('member.profile.edit') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition-colors">پروفایل</a>
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-purple-400 hover:bg-purple-500/10 transition-colors">پنل مدیریت</a>
                @endif
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[var(--gp-surface)] border-t border-white/5 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-white">باشگاه قدرت</span>
                </div>
                <p class="text-xs text-gray-500">
                    © {{ date('Y') }} باشگاه قدرت. تمامی حقوق محفوظ است.
                </p>
            </div>
        </div>
    </footer>
</div>

{{-- Unified Toast Component --}}
<x-toast />

<script defer src="{{ mix('js/app.js') }}"></script>
<script>document.addEventListener('DOMContentLoaded', function() { if (typeof processFlashMessages === 'function') processFlashMessages(); });</script>
@stack('scripts')

<style>
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
</body>
</html>
