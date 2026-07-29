@props(['variant' => 'default'])

<div class="flex flex-col bg-[#181b22] rounded-2xl overflow-hidden border border-white/5 animate-pulse" aria-hidden="true">
    <div class="aspect-video bg-white/5 relative">
        <div class="absolute bottom-2.5 left-2.5 w-12 h-5 rounded-lg bg-white/10"></div>
        <div class="absolute top-2.5 left-2.5 w-14 h-5 rounded-lg bg-white/10"></div>
    </div>
    <div class="p-4 space-y-3">
        <div class="h-4 bg-white/5 rounded-lg w-4/5"></div>
        <div class="h-4 bg-white/5 rounded-lg w-3/5"></div>
        <div class="flex items-center gap-3 pt-2">
            <div class="h-3 bg-white/[0.03] rounded-lg w-20"></div>
            <div class="h-3 bg-white/[0.03] rounded-lg w-16"></div>
        </div>
    </div>
</div>
