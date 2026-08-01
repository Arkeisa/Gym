<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="/fonts/Vazirmatn-Regular.woff2">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        [x-cloak] { display: none !important; }
        html, body { background: #111214; color: #f3f4f6; }
        a { color: #f3f4f6; text-decoration: none; }
        button { color: inherit; background: transparent; border: none; padding: 0; margin: 0; font: inherit; cursor: pointer; }
        input, textarea, select { background: #1f1f1f; color: #f3f4f6; border-color: #2a2a2a; }
        img { border: 0; }
    </style>
    @stack('styles')
</head>
<body class="font-vazir bg-[#111214] text-gray-100 antialiased min-h-screen">

    <header>
        {{-- Public navbar --}}
        <nav class="bg-gray-950/90 backdrop-blur-md border-b border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-600/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">باشگاه قدرت</span>
                    </a>
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('member.dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition">داشبورد</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition">ورود</a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-all shadow-lg shadow-red-600/25">ثبت‌نام</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4"><div class="rounded-xl bg-emerald-500/10 border border-emerald-500/20 p-4 text-emerald-400 text-sm">{{ session('success') }}</div></div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4"><div class="rounded-xl bg-red-500/10 border border-red-500/20 p-4 text-red-400 text-sm">{{ session('error') }}</div></div>
    @endif

    <main class="min-h-screen">
        @yield('content')
    </main>

    <script defer src="{{ mix('js/app.js') }}"></script>
    @stack('scripts')

</body>
</html>
