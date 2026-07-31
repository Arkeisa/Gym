@props(['id' => 'default', 'count' => 8])

@php
    $filterId = "gym-bubble-goo-{$id}";
    $bubbles = [];
    $colorPalette = [
        ['r' => 220, 'g' => 38, 'b' => 38],   // red-600
        ['r' => 185, 'g' => 28, 'b' => 28],   // red-700
        ['r' => 220, 'g' => 38, 'b' => 90],   // rose
        ['r' => 200, 'g' => 50, 'b' => 100],  // crimson
        ['r' => 180, 'g' => 60, 'b' => 180],  // violet
        ['r' => 220, 'g' => 80, 'b' => 40],   // orange-red
        ['r' => 180, 'g' => 40, 'b' => 60],   // dark rose
        ['r' => 200, 'g' => 30, 'b' => 30],   // deep red
    ];
    $sizes = [300, 400, 250, 500, 350, 450, 280, 380];
    $speeds = [30, 40, 35, 50, 45, 55, 38, 48];
    for ($i = 0; $i < min($count, 8); $i++) {
        $color = $colorPalette[$i];
        $bubbles[] = [
            'x' => round(rand(5, 95) / 100, 2),
            'y' => round(rand(5, 95) / 100, 2),
            'size' => $sizes[$i],
            'speed' => $speeds[$i],
            'delay' => round(rand(0, 80) / 10, 1),
            'opacity' => round(5 + rand(0, 5) / 10, 2),
            'parallax' => round(0.3 + rand(0, 5) / 10, 1),
            'color_r' => $color['r'],
            'color_g' => $color['g'],
            'color_b' => $color['b'],
        ];
    }
@endphp

<div
    data-bubble-container="{{ $id }}"
    class="gym-bubble-container"
    role="presentation"
    aria-hidden="true"
>
    <svg style="position: absolute; width: 0; height: 0;" aria-hidden="true">
        <defs>
            <filter id="{{ $filterId }}">
                <feGaussianBlur in="SourceGraphic" stdDeviation="18" result="blur" />
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 0.4 0" result="goo" />
                <feBlend in="SourceGraphic" in2="goo" />
            </filter>
        </defs>
    </svg>

    <div class="gym-bubble-layer">
        @foreach($bubbles as $bubble)
            <span
                class="gym-bubble"
                style="
                    --gym-bubble-x: {{ $bubble['x'] }};
                    --gym-bubble-y: {{ $bubble['y'] }};
                    --gym-bubble-size: {{ $bubble['size'] }}px;
                    --gym-bubble-speed: {{ $bubble['speed'] }}s;
                    --gym-bubble-delay: -{{ $bubble['delay'] }}s;
                    --gym-bubble-opacity: {{ $bubble['opacity'] }};
                    --gym-bubble-parallax: {{ $bubble['parallax'] }};
                    --bubble-r: {{ $bubble['color_r'] }};
                    --bubble-g: {{ $bubble['color_g'] }};
                    --bubble-b: {{ $bubble['color_b'] }};
                "
            ></span>
        @endforeach
    </div>
</div>
