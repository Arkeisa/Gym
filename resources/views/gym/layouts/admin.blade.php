<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'داشبورد مدیریت') - سیستم مدیریت باشگاه</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="/fonts/Vazirmatn-Regular.woff2">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        :root {
            --admin-navbar-height: 64px;
            --admin-sidebar-width: 256px;
            --admin-sidebar-collapsed-width: 72px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="font-vazir bg-gray-950 text-gray-100 antialiased min-h-screen">

    {{-- Top Navbar (full width, above everything) --}}
    <header class="fixed top-0 inset-x-0 z-50 bg-gray-900 border-b border-gray-800 h-16 flex items-center justify-between px-4 lg:px-6" style="height: var(--admin-navbar-height);">
        <div class="flex items-center gap-3">
            {{-- Mobile Menu Toggle --}}
            <button @click="mobileSidebar = !mobileSidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            {{-- Desktop Sidebar Toggle --}}
            <button @click="toggleSidebar()" class="hidden lg:flex p-2 rounded-lg hover:bg-gray-700 transition-colors" aria-label="باز/بسته کردن سایدبار" :aria-expanded="sidebarOpen">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" :class="sidebarOpen ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                </svg>
            </button>
            <h1 class="text-lg font-bold text-white">@yield('header', 'پنل مدیریت')</h1>
        </div>

        <div class="flex items-center gap-4" x-data="adminNotifications()" x-init="init()">
            {{-- Notifications --}}
            <div class="relative" @click.outside="open = false">
                <button @click="open = !open; if (open && unreadCount > 0) fetchNotifications();" class="relative p-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span x-show="unreadCount > 0" x-cloak class="absolute -top-0.5 -left-0.5 inline-flex items-center justify-center w-4 h-4 rounded-full bg-red-500 text-white text-[10px] font-bold" x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
                </button>
                <div x-show="open" x-cloak x-transition class="absolute left-0 mt-2 w-80 bg-gray-800 rounded-xl shadow-xl border border-gray-700 py-2 z-50 max-h-96 overflow-y-auto">
                    <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                        <span class="text-sm font-bold text-white">اعلانات</span>
                        <button @click="markAllRead()" x-show="unreadCount > 0" class="text-xs text-red-400 hover:text-red-300 font-medium">خواندن همه</button>
                    </div>
                    <template x-if="notifications.length === 0">
                        <div class="px-4 py-6 text-center text-sm text-gray-400">اعلانی وجود ندارد.</div>
                    </template>
                    <template x-for="n in notifications" :key="n.id">
                        <a :href="n.data.url || '#'" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-700 transition-colors" :class="n.read_at ? 'opacity-60' : ''">
                            <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0" :class="n.read_at ? 'bg-gray-500' : 'bg-red-500'"></div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-white truncate" x-text="n.data.title || 'اعلان جدید'"></p>
                                <p class="text-xs text-gray-400 mt-0.5 line-clamp-2" x-text="n.data.message || ''"></p>
                                <p class="text-[11px] text-gray-500 mt-1" x-text="timeAgo(n.created_at)"></p>
                            </div>
                        </a>
                    </template>
                    <div class="border-t border-gray-700 mt-1">
                        <a href="{{ route('admin.notifications.index') }}" class="block px-4 py-2.5 text-center text-xs font-medium text-red-400 hover:bg-gray-700">مشاهده همه اعلانات</a>
                    </div>
                </div>
            </div>

            {{-- Admin Profile --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-gray-700 transition-colors">
                    @if(auth()->user()->profile && auth()->user()->profile->profile_photo_path)
                        <img src="{{ asset('uploads/' . auth()->user()->profile->profile_photo_path) }}" class="w-8 h-8 rounded-full object-cover" alt="">
                    @else
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-red-400 to-red-500 flex items-center justify-center text-white text-xs font-bold">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </span>
                    @endif
                    <span class="hidden sm:block text-sm font-medium text-gray-300">{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open" x-cloak x-transition @click.outside="open = false" class="absolute left-0 mt-2 w-48 bg-gray-800 rounded-xl shadow-xl border border-gray-700 py-2 z-50">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 transition-colors">داشبورد اصلی</a>
                    <a href="{{ route('member.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 transition-colors">پروفایل</a>
                    <hr class="my-1 border-gray-700">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">خروج</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div x-data="adminSidebar()" x-init="init()" class="flex" style="padding-top: var(--admin-navbar-height);">

        {{-- Sidebar Overlay (Mobile) --}}
        <div x-show="mobileSidebar" x-cloak x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="mobileSidebar = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside x-ref="sidebar"
               @mouseenter="expanded = true" @mouseleave="expanded = false"
               :class="[
                   mobileSidebar ? 'translate-x-0' : 'translate-x-full lg:translate-x-0',
                   expanded ? 'sidebar-expanded' : 'sidebar-collapsed',
                   mobileSidebar ? 'mobile-open' : ''
               ]"
               class="admin-sidebar fixed top-0 right-0 z-50 h-screen bg-gray-900 text-gray-100 overflow-y-auto overflow-x-hidden border-l border-gray-800"
               style="top: var(--admin-navbar-height); height: calc(100vh - var(--admin-navbar-height)); transition: width 0.2s ease;">

            {{-- Sidebar Navigation --}}
            <nav class="px-3 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">داشبورد</span>
                </a>

                <a href="{{ route('admin.packages.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.packages.*') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">پکیج‌ها</span>
                </a>

                <a href="{{ route('admin.videos.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.videos.*') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">ویدیوها</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">دسته‌بندی‌ها</span>
                </a>

                <a href="{{ route('admin.discounts.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.discounts.*') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">کدهای تخفیف</span>
                </a>

                <a href="{{ route('admin.subscriptions.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.subscriptions.*') || request()->routeIs('admin.manualAccess.*') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">کاربران و دسترسی‌ها</span>
                </a>

                <a href="{{ route('admin.theme.show') }}"
                </a>

                <a href="{{ route('admin.reports.revenue') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-red-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">گزارشات</span>
                </a>
            </nav>

            {{-- Sidebar Footer --}}
            <div class="sticky bottom-0 inset-x-0 px-3 py-4 border-t border-gray-800 space-y-1 bg-gray-900">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-colors">
                    <svg class="w-5 h-5 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span x-show="expanded" x-cloak class="whitespace-nowrap">بازگشت به خانه</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:bg-red-500/10 hover:text-red-400 transition-colors">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span x-show="expanded" x-cloak class="whitespace-nowrap">خروج</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Page Content --}}
        <main class="flex-1 min-w-0 transition-all duration-200"
              :style="window.innerWidth >= 1024 ? 'margin-right: ' + (expanded ? 'var(--admin-sidebar-width)' : 'var(--admin-sidebar-collapsed-width)') : '0'">
            <div class="p-4 lg:p-6">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Unified Toast Component --}}
    <x-toast />

    <script defer src="{{ mix('js/app.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof processFlashMessages === 'function') processFlashMessages();
        });

        function adminSidebar() {
            return {
                expanded: false,
                mobileSidebar: false,
                init() {
                    if (window.innerWidth >= 1024) {
                        this.expanded = false;
                    }
                },
                toggleSidebar() {
                    this.expanded = !this.expanded;
                }
            };
        }

        function adminNotifications() {
            return {
                open: false,
                unreadCount: 0,
                notifications: [],
                init() {
                    this.fetchCount();
                    setInterval(() => this.fetchCount(), 60000);
                },
                fetchCount() {
                    fetch('{{ route("admin.notifications.unreadCount") }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(r => r.json()).then(d => { this.unreadCount = d.count || 0; }).catch(() => {});
                },
                fetchNotifications() {
                    fetch('{{ route("admin.notifications.index") }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(r => r.json()).then(d => {
                        this.notifications = d.data || [];
                    }).catch(() => {});
                },
                markAllRead() {
                    fetch('{{ route("admin.notifications.markAllRead") }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(r => r.json()).then(() => {
                        this.unreadCount = 0;
                        this.notifications.forEach(n => n.read_at = new Date().toISOString());
                    }).catch(() => {});
                },
                timeAgo(dateStr) {
                    if (!dateStr) return '';
                    const diff = (Date.now() - new Date(dateStr).getTime()) / 1000;
                    if (diff < 60) return 'همین الان';
                    if (diff < 3600) return Math.floor(diff / 60) + ' دقیقه پیش';
                    if (diff < 86400) return Math.floor(diff / 3600) + ' ساعت پیش';
                    return Math.floor(diff / 86400) + ' روز پیش';
                }
            };
        }
    </script>
    @stack('scripts')
</body>
</html>
