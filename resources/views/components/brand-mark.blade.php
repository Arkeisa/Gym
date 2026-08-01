@props([
    'href' => route('home'),
    'size' => null,
    'label' => 'باشگاه قدرت',
    'ariaLabel' => 'صفحه اصلی باشگاه قدرت',
    'showText' => true,
    'wordmarkClass' => '',
    'entry' => false,
    'markOnly' => false,
    'class' => '',
    'lazy' => false,
    'priority' => false,
])

@php
    $markAttrs = 'class="brand-mark" aria-hidden="true"';
    if ($size) {
        $sizeVal = is_numeric($size) ? $size . 'px' : $size;
        $markAttrs .= ' style="height: ' . $sizeVal . ';"';
    }
    if ($entry) {
        $markAttrs .= ' data-brand-entry="mark"';
    }
    $wordAttrs = 'class="brand-wordmark' . ($wordmarkClass ? ' ' . $wordmarkClass : '') . '"';
    if ($entry) {
        $wordAttrs .= ' data-brand-entry="wordmark"';
    }
@endphp

@if ($markOnly)
    <span {!! $markAttrs !!}>
        <x-brand-logo :lazy="$lazy" :priority="$priority" />
    </span>
@else
    <a href="{{ $href }}" aria-label="{{ $ariaLabel }}" class="brand-home {{ $class }}" @if($entry) data-brand-entry-root @endif>
        <span {!! $markAttrs !!}>
            <x-brand-logo :lazy="$lazy" :priority="$priority" />
        </span>
        @if($showText)
            <span {!! $wordAttrs !!}>{{ $label }}</span>
        @endif
    </a>
@endif
