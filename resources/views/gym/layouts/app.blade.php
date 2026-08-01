<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a0a0a">
    @yield('meta')
    <title>@yield('title', 'باشگاه ورزشی')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="/fonts/Vazirmatn-Regular.woff2">
    <script>document.documentElement.classList.add('js-enabled');</script>
    <noscript><style>.js-enabled [data-hero-motion-item] { opacity: 1 !important; }</style></noscript>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        [x-cloak] { display: none !important; }
        @media (prefers-reduced-motion: reduce) {
            [data-hero-motion-item] { opacity: 1 !important; transform: none !important; filter: none !important; }
        }
        html, body { background: #111214; color: #f3f4f6; }
        a { color: #f3f4f6; text-decoration: none; }
        button { color: inherit; background: transparent; border: none; padding: 0; margin: 0; font: inherit; cursor: pointer; }
        input, textarea, select { background: #1f1f1f; color: #f3f4f6; border-color: #2a2a2a; }
        img { border: 0; }
        .badge-pulse{animation:badge-pulse 2s ease-in-out infinite}@keyframes badge-pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}@media(prefers-reduced-motion:reduce){.badge-pulse{animation:none}}
    </style>
    @stack('styles')
</head>
<body class="font-vazir bg-[#111214] text-gray-100 antialiased">

{{-- Navigation --}}
    <nav x-data="publicHeader()" x-init="init()" @keydown.escape.window="closeMobileMenu()"
         :class="scrolled ? 'is-scrolled' : ''"
         class="site-header fixed top-0 inset-x-0 z-50">
        <div class="gym-public-shell">
            <div class="flex items-center justify-between h-16 lg:h-20">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="logo-box w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-600/30 transition-all duration-300">
                        <svg class="logo-icon w-6 h-6 text-white" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="logo-text text-xl font-bold text-white transition-all duration-300">
                        باشگاه قدرت
                    </span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-white/10 text-white is-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                          خانه
                      </a>
                      <a href="{{ route('packages.index') }}"
                        class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('packages.*') ? 'bg-white/10 text-white is-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                          پکیج‌ها
                      </a>
                      <a href="{{ route('videos.index') }}"
                        class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('videos.*') ? 'bg-white/10 text-white is-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                          ویدیوها
                      </a>
                      <a href="{{ route('about') }}"
                        class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('about') ? 'bg-white/10 text-white is-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                          درباره ما
                      </a>
</div>

                {{-- Desktop Auth Buttons --}}
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        @if(!auth()->user()?->isAdmin())
                        <a href="{{ route('member.cart.index') }}" class="relative p-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-gray-400 hover:text-white" aria-label="سبد خرید">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            <span x-show="cartCount > 0" x-cloak class="absolute -top-1 -left-1 w-5 h-5 rounded-full bg-red-500 text-[10px] font-bold flex items-center justify-center badge-pulse" x-text="cartCount" aria-live="polite"></span>
                        </a>
                        @endif
                        @if(auth()->user()?->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-4 py-2 text-sm font-medium text-gray-400 hover:text-white transition-colors">
                                 پنل مدیریت
                             </a>
                        @endif
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-all shadow-lg shadow-red-600/25">
                                @if(auth()->user()->profile_photo_url)
                                    <img src="{{ auth()->user()->profile_photo_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                                @else
                                    <span class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-xs font-bold">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                @endif
                                {{ auth()->user()->name }}
                                <svg width="16" height="16" class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" @click.outside="open = false" class="absolute left-0 mt-2 w-48 bg-gray-900 rounded-xl shadow-xl border border-white/10 py-2 z-50">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors">داشبورد</a>
                                <a href="{{ route('member.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors">پروفایل</a>
                                <hr class="my-1 border-white/10">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">خروج</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">
                            ورود
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-all shadow-lg shadow-red-600/25">
                            ثبت‌نام
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="toggleMobileMenu()" x-ref="menuToggle" :class="mobileOpen ? 'is-open' : ''" class="gym-hamburger lg:hidden" :aria-expanded="mobileOpen ? 'true' : 'false'" aria-controls="mobile-menu" aria-label="منوی موبایل">
                    <span class="gym-hamburger__bar gym-hamburger__bar--top"></span>
                    <span class="gym-hamburger__bar gym-hamburger__bar--mid"></span>
                    <span class="gym-hamburger__bar gym-hamburger__bar--bottom"></span>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer (teleported to body) --}}
        <template x-teleport="body">
            <div class="gym-mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="منوی موبایل">
                <div class="gym-mobile-menu__backdrop" @click="closeMobileMenu()" aria-hidden="true"
                     x-show="mobileOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"></div>
                <aside class="gym-mobile-menu__panel" aria-label="فهرست"
                     x-show="mobileOpen"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-x-full"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-full">
                    <div class="gym-mobile-menu__head">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-red-600 flex items-center justify-center shadow-lg shadow-red-600/30" style="clip-path: polygon(6px 0, 100% 0, 100% calc(100% - 6px), calc(100% - 6px) 100%, 0 100%, 0 6px);">
                                <svg class="w-5 h-5 text-white" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-white">باشگاه قدرت</span>
                        </div>
                        <button type="button" x-ref="menuClose" @click="closeMobileMenu()" class="gym-mobile-menu__close" aria-label="بستن منو">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    @auth
                        <div class="gym-mobile-menu__account">
                            <div class="flex items-center gap-3">
                                @if(auth()->user()->profile_photo_url)
                                    <img src="{{ auth()->user()->profile_photo_url }}" class="w-11 h-11 rounded-full object-cover" alt="">
                                @else
                                    <div class="w-11 h-11 rounded-full bg-red-600/20 border border-red-500/40 flex items-center justify-center text-base font-black text-red-400">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email ?? '' }}</div>
                                </div>
                            </div>
                            <div class="gym-mobile-menu__account-actions">
                                <a href="{{ route('dashboard') }}">داشبورد</a>
                                <a href="{{ route('member.profile.edit') }}">پروفایل</a>
                            </div>
                        </div>
                    @else
                        <div class="gym-mobile-menu__account">
                            <div class="text-sm font-bold text-white mb-1">عضو باشگاه قدرت شوید</div>
                            <div class="text-xs" style="color: #8b8fa3;">با ثبت‌نام رایگان به برنامه‌ها دسترسی پیدا کنید.</div>
                            <div class="gym-mobile-menu__account-actions">
                                <a href="{{ route('register') }}">ثبت‌نام</a>
                                <a href="{{ route('login') }}">ورود</a>
                            </div>
                        </div>
                    @endauth

                    <nav class="gym-mobile-menu__nav">
                        <a href="{{ route('home') }}" class="gym-mobile-menu__link {{ request()->routeIs('home') ? 'is-active' : '' }}">خانه</a>
                        <a href="{{ route('packages.index') }}" class="gym-mobile-menu__link {{ request()->routeIs('packages.*') ? 'is-active' : '' }}">پکیج‌ها</a>
                        <a href="{{ route('videos.index') }}" class="gym-mobile-menu__link {{ request()->routeIs('videos.*') ? 'is-active' : '' }}">ویدیوها</a>
                        <a href="{{ route('about') }}" class="gym-mobile-menu__link {{ request()->routeIs('about') ? 'is-active' : '' }}">درباره ما</a>
                    </nav>

                    @auth
                        @if(auth()->user()?->isAdmin())
                            <div class="gym-mobile-menu__manage">
                                <a href="{{ route('admin.dashboard') }}" class="gym-mobile-menu__manage-link">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    پنل مدیریت
                                </a>
                            </div>
                        @endif
                    @endauth

                    <div class="gym-mobile-menu__foot">
                        @auth
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="gym-mobile-menu__logout">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    خروج از حساب
                                </button>
                            </form>
                        @else
                            <a href="{{ route('register') }}" class="gym-btn gym-btn--sm w-full">ثبت‌نام رایگان</a>
                            <a href="{{ route('login') }}" class="gym-btn gym-btn--ghost gym-btn--sm w-full mt-2">ورود</a>
                        @endauth
                    </div>
                </aside>
            </div>
        </template>
    </nav>

    {{-- Unified Toast Component --}}
    <x-toast />

    {{-- Main Content --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-950 text-gray-300 mt-20 border-t border-white/5">
        <div class="gym-public-shell py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                {{-- Brand --}}
                <div class="lg:col-span-1">
<div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-600/30">
                            <svg width="24" height="24" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">باشگاه قدرت</span>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-400">
                        باشگاه آنلاین قدرت با بهترین مربیان و برنامه‌های تمرینی حرفه‌ای، شما را به اهداف تناسب اندام‌تان می‌رساند.
                    </p>
                    <div class="flex items-center gap-3 mt-5">
                        <a href="#" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-red-600 flex items-center justify-center transition-colors border border-white/10">
                            <svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-red-600 flex items-center justify-center transition-colors border border-white/10">
                            <svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-red-600 flex items-center justify-center transition-colors border border-white/10">
                            <svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-red-600 flex items-center justify-center transition-colors border border-white/10">
                            <svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="text-white font-bold text-sm mb-5">دسترسی سریع</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">خانه</a></li>
                        <li><a href="{{ route('packages.index') }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">پکیج‌ها</a></li>
                        <li><a href="{{ route('videos.index') }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">ویدیوها</a></li>
                        <li><a href="{{ route('about') }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">درباره ما</a></li>
                    </ul>
                </div>

                {{-- Legal --}}
                <div>
                    <h3 class="text-white font-bold text-sm mb-5">قانونی</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ '#terms' }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">قوانین و مقررات</a></li>
                        <li><a href="{{ '#laws' }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">حریم خصوصی</a></li>
                        <li><a href="{{ '#contact' }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors">تماس با ما</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="text-white font-bold text-sm mb-5">تماس با ما</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-sm text-gray-400">
                            <svg width="20" height="20" class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>۰۲۱-۱۲۳۴۵۶۷۸</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-400">
                            <svg width="20" height="20" class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>info@powergym.ir</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-400">
                            <svg width="20" height="20" class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>تهران، خیابان ولیعصر، پلاک ۱۲۳</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="border-t border-white/5">
            <div class="gym-public-shell py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500">
                    © {{ date('Y') }} باشگاه قدرت. تمامی حقوق محفوظ است.
                </p>
                <p class="text-xs text-gray-600">
                    طراحی و توسعه با <span class="text-red-500">&#9829;</span> برای علاقه‌مندان به ورزش
                </p>
            </div>
        </div>
    </footer>

    <script defer src="{{ mix('js/app.js') }}"></script>
    <script defer src="{{ mix('js/homepage.js') }}"></script>
    <script>document.addEventListener('DOMContentLoaded', function() { if (typeof processFlashMessages === 'function') processFlashMessages(); });</script>

    <script>
        function publicHeader() {
            return {
                scrolled: false,
                mobileOpen: false,
                cartCount: 0,
                init() {
                    this.handleScroll = () => {
                        this.scrolled = window.scrollY > 24;
                    };
                    window.addEventListener('scroll', this.handleScroll, { passive: true });
                    this.fetchCartCount();
                },
                toggleMobileMenu() {
                    this.mobileOpen = !this.mobileOpen;
                    if (this.mobileOpen) {
                        document.body.style.overflow = 'hidden';
                        this.$nextTick(() => {
                            if (this.$refs.menuClose) this.$refs.menuClose.focus();
                        });
                    } else {
                        document.body.style.overflow = '';
                        if (this.$refs.menuToggle) this.$refs.menuToggle.focus();
                    }
                },
                closeMobileMenu() {
                    this.mobileOpen = false;
                    document.body.style.overflow = '';
                    if (this.$refs.menuToggle) this.$refs.menuToggle.focus();
                },
                async fetchCartCount() {
                    try {
                        const response = await fetch('{{ route("cart.count") }}');
                        const data = await response.json();
                        this.cartCount = data.count || 0;
                    } catch (e) {
                        this.cartCount = 0;
                    }
                },
                destroy() {
                    window.removeEventListener('scroll', this.handleScroll);
                }
            };
        }
    </script>
    @stack('scripts')
</body>
</html>
