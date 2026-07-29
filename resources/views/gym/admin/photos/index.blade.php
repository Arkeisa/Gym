@extends('gym.layouts.admin')

@section('title', 'Photo Review')

@section('content')
<div class="space-y-6" x-data="photoReview()">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Photo Review</h1>
        <span class="text-sm text-gray-400">{{ $photos->count() ?? 0 }} pending photos</span>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($photos as $photo)
            <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700" x-data="{ expanded: false }">
                <div class="relative aspect-square bg-gray-900">
                    <img src="{{ asset('uploads/' . $photo->path) }}" alt="Submitted photo" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-black/0 transition hover:bg-black/10 cursor-pointer" @click="expanded = !expanded"></div>
                </div>
                <div class="p-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-700 text-xs font-medium text-gray-300">
                            {{ strtoupper(substr($photo->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-white">{{ $photo->user->name ?? 'Unknown' }}</p>
                            <p class="text-xs text-gray-400">{{ $photo->created_at?->diffForHumans() ?? '' }}</p>
                        </div>
                    </div>

                    <div x-show="expanded" x-transition class="mt-4 space-y-3">
                        @if($photo->note)
                            <div class="rounded-lg bg-gray-900 p-3">
                                <p class="text-xs text-gray-400">User note:</p>
                                <p class="text-sm text-gray-300">{{ $photo->note }}</p>
                            </div>
                        @endif
                        <div>
                            <label class="block text-xs font-medium text-gray-400">Review Note (optional)</label>
                            <textarea x-model="notes[{{ $photo->id }}]" rows="2" placeholder="Add a note for this decision..."
                                class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-1.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none"></textarea>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="reviewPhoto({{ $photo->id }}, 'approved')"
                                class="flex-1 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-500 transition">
                                Accept
                            </button>
                            <button type="button" @click="reviewPhoto({{ $photo->id }}, 'rejected')"
                                class="flex-1 rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500 transition">
                                Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="mt-4 text-sm text-gray-400">No photos pending review. All caught up!</p>
            </div>
        @endforelse
    </div>
</div>

<script>
function photoReview() {
    return {
        notes: {},
        async reviewPhoto(id, status) {
            try {
                const response = await fetch(`/admin/photos/${id}/review`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-HTTP-Method-Override': 'PATCH',
                    },
                    body: JSON.stringify({
                        status: status,
                        note: this.notes[id] || '',
                    }),
                });
                if (response.ok) {
                    location.reload();
                }
            } catch (error) {
                alert('Failed to review photo. Please try again.');
            }
        }
    }
}
</script>
@endsection
