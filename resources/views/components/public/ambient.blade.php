@props(['variant' => '', 'density' => ''])

<div class="gym-homepage-ambient{{ $variant ? ' gym-homepage-ambient--' . $variant : '' }}" aria-hidden="true">
    <div class="gym-homepage-ambient__orb gym-homepage-ambient__orb--1"></div>
    <div class="gym-homepage-ambient__orb gym-homepage-ambient__orb--2"></div>
    <div class="gym-homepage-ambient__orb gym-homepage-ambient__orb--3"></div>
    <div class="gym-homepage-ambient__orb gym-homepage-ambient__orb--4"></div>
    <div class="gym-homepage-ambient__orb gym-homepage-ambient__orb--5"></div>
    <div class="gym-homepage-ambient__aurora"></div>
    <div class="gym-homepage-ambient__grid"></div>
    <div class="gym-homepage-ambient__noise"></div>
    @if($variant === 'premium' || $variant === 'ember')
        <div class="gym-homepage-ambient__glow"></div>
    @endif
    <x-ambient-bg :density="$density" />
    <div class="gym-homepage-ambient__meteors" data-public-meteors data-meteors-variant="{{ $variant }}" aria-hidden="true"></div>
    <div class="gym-homepage-ambient__vignette"></div>
</div>
