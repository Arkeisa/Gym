@props([
    'color' => '1,1,1',
    'amplitude' => 1,
    'distance' => 0,
    'enableMouseInteraction' => false,
    'quality' => 'auto',
])

@php
    $amplitude = is_numeric($amplitude) ? max(0, min(2, (float) $amplitude)) : 1;
    $distance = is_numeric($distance) ? max(0, min(1, (float) $distance)) : 0;
    $mouse = filter_var($enableMouseInteraction, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
    $quality = in_array($quality, ['auto', 'low', 'medium', 'high']) ? $quality : 'auto';
@endphp

<div
    {{ $attributes->merge(['class' => 'gym-threads-background']) }}
    data-threads-background
    data-color="{{ $color }}"
    data-amplitude="{{ $amplitude }}"
    data-distance="{{ $distance }}"
    data-mouse="{{ $mouse }}"
    data-quality="{{ $quality }}"
    aria-hidden="true"
></div>
