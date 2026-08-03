<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a0a0a">
    @yield('meta')
    <title>@yield('title', 'باشگاه ورزشی')</title>
    <x-favicon-links />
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
                {{-- Brand --}}
                <x-brand-mark :entry="true" priority />

                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center gap-1 gym-header-anim gym-header-anim--2">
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
                <div class="hidden lg:flex items-center gap-3 gym-header-anim gym-header-anim--3">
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
                <button @click="toggleMobileMenu()" x-ref="menuToggle" :class="mobileOpen ? 'is-open' : ''" class="gym-hamburger lg:hidden gym-header-anim gym-header-anim--3" :aria-expanded="mobileOpen ? 'true' : 'false'" aria-controls="mobile-menu" aria-label="منوی موبایل">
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
                        <x-brand-mark size="36" />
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
    @hasSection('footer')
        @yield('footer')
    @else
        <x-public.footer />
    @endif

    <script defer src="{{ mix('js/app.js') }}"></script>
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
