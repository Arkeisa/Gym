@extends('gym.layouts.admin')

@section('title', 'Pages')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Pages</h1>
        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Page
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-700 bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-400">Title</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Slug</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Type</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Published</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Updated</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($pages as $page)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $page->title }}</div>
                                @if($page->meta_title)
                                    <div class="text-xs text-gray-400">SEO: {{ Str::limit($page->meta_title, 30) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <code class="rounded bg-gray-700 px-2 py-0.5 text-xs text-gray-300">{{ $page->slug }}</code>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-blue-500/20 px-2 py-0.5 text-xs font-medium text-blue-700">
                                    {{ ucfirst($page->page_type ?? 'page') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($page->is_published)
                                    <span class="inline-flex items-center rounded-full bg-emerald-500/20 px-2 py-0.5 text-xs font-semibold text-emerald-700">Published</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-gray-700 px-2 py-0.5 text-xs font-medium text-gray-400">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $page->updated_at?->diffForHumans() ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-300 hover:bg-gray-700/50 transition">Edit</a>
                                    <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this page?')) $el.submit()">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-500/20 transition">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">No pages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($pages, 'links'))
            <div class="border-t border-gray-700 px-6 py-3">
                {{ $pages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
