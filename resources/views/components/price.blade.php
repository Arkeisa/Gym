@props(['amount' => 0, 'persian' => true, 'free' => false, 'class' => ''])

<span class="{{ $class }}">
    @if($free)
        <span class="text-emerald-400 font-medium">رایگان</span>
    @else
        {{ formatToman($amount, $persian) }}
    @endif
</span>
