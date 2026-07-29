@props(['icon' => 'login', 'title' => '', 'subtitle' => ''])

@php
    $icons = [
        'login' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>',
        'register' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>',
        'forgot' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>',
        'reset' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>',
    ];
    $iconPath = $icons[$icon] ?? $icons['login'];
@endphp

<div class="text-center mb-8">
    <div class="w-16 h-16 bg-gradient-to-br from-red-400 via-red-500 to-red-500 rounded-2xl flex items-center justify-center shadow-lg mx-auto mb-4">
        <svg class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            {!! $iconPath !!}
        </svg>
    </div>
    <h1 class="text-3xl font-black text-white mb-2">{{ $title }}</h1>
    @if($subtitle)
    <p class="text-gray-400 text-base">{{ $subtitle }}</p>
    @endif
</div>
