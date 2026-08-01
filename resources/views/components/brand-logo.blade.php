@props(['class' => '', 'lazy' => false, 'priority' => false, 'variant' => null])

@php
    $imgClass = 'brand-mark__img';
    if ($variant === 'hero') {
        $imgClass .= ' brand-logo--hero';
    }
    if ($class) {
        $imgClass .= ' ' . $class;
    }
@endphp

<img
    src="{{ asset('Group 3.svg') }}"
    alt=""
    class="{{ $imgClass }}"
    draggable="false"
    decoding="async"
    @if($lazy) loading="lazy" @endif
    @if($priority) fetchpriority="high" @endif
>
