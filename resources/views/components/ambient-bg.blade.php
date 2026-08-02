@props(['embedded' => false, 'density' => ''])

<div class="gym-ambient{{ $embedded ? ' gym-ambient--embedded' : '' }}" {{ $embedded ? 'data-gym-ambient-embedded' : 'data-gym-ambient' }} data-gym-ambient-density="{{ $density }}" aria-hidden="true">
    <canvas class="gym-ambient__canvas" data-gym-ambient-canvas></canvas>
</div>
