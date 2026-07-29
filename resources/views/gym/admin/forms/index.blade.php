@extends('gym.layouts.admin')

@section('title', 'Forms')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Forms</h1>
        <a href="{{ route('admin.forms.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Form
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-700 bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-400">Title</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Fields</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Status</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Submissions</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($forms as $form)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $form->title }}</div>
                                <div class="text-xs text-gray-400">{{ $form->description ? Str::limit($form->description, 50) : 'No description' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-gray-700 px-2 py-0.5 text-xs font-medium text-gray-300">
                                    {{ $form->fields_count ?? $form->fields->count() ?? 0 }} fields
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $form->is_active ? 'bg-emerald-500/20 text-emerald-700' : 'bg-gray-700 text-gray-400' }}">
                                    {{ $form->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $form->submissions_count ?? $form->submissions->count() ?? 0 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.forms.submissions', $form) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-500/20 transition">Submissions</a>
                                    <a href="{{ route('admin.forms.edit', $form) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-300 hover:bg-gray-700/50 transition">Edit</a>
                                    <form action="{{ route('admin.forms.destroy', $form) }}" method="POST" x-data @submit.prevent="if(confirm('Are you sure you want to delete this form?')) $el.submit()">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-500/20 transition">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">No forms found. Create your first form to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($forms, 'links'))
            <div class="border-t border-gray-700 px-6 py-3">
                {{ $forms->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
