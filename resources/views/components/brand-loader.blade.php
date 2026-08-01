@props(['page' => false])

<div class="brand-loader{{ $page ? ' brand-loader--page' : '' }}" role="status" aria-label="در حال بارگذاری">
    <x-brand-logo />
</div>
