@extends('gym.layouts.admin')

@section('title', 'Create Form')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.forms.index') }}" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700/50 hover:text-gray-300 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">Create Form</h1>
    </div>

    <form action="{{ route('admin.forms.store') }}" method="POST" x-data="formBuilder()">
        @csrf

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Form Details</h2>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-300">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="flex items-center justify-between border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Fields</h2>
                <button type="button" @click="addField()"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700 transition">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Field
                </button>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <template x-for="(field, index) in fields" :key="index">
                        <div class="rounded-lg border border-gray-700 p-4" x-data="{ open: true }">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <button type="button" class="cursor-grab text-gray-400 hover:text-gray-300" title="Drag to reorder">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/></svg>
                                    </button>
                                    <span class="text-sm font-medium text-gray-300" x-text="field.label || 'New Field'"></span>
                                    <span class="text-xs text-gray-400" x-text="'(' + field.type + ')'"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="open = !open" class="rounded p-1 text-gray-400 hover:text-gray-300 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <button type="button" @click="fields.splice(index, 1)" x-show="fields.length > 1" class="rounded p-1 text-red-400 hover:text-red-600 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div x-show="open" x-transition class="mt-4 space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-400">Label <span class="text-red-500">*</span></label>
                                        <input type="text" :name="'fields[' + index + '][label]'" x-model="field.label" required
                                            class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-1.5 text-sm shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-400">Type</label>
                                        <select :name="'fields[' + index + '][type]'" x-model="field.type"
                                            class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-1.5 text-sm shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                                            <option value="text">Text</option>
                                            <option value="email">Email</option>
                                            <option value="number">Number</option>
                                            <option value="textarea">Textarea</option>
                                            <option value="select">Select</option>
                                            <option value="radio">Radio</option>
                                            <option value="checkbox">Checkbox</option>
                                            <option value="file">File</option>
                                            <option value="date">Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div x-show="['select', 'radio', 'checkbox'].includes(field.type)">
                                    <label class="block text-xs font-medium text-gray-400">Options (one per line)</label>
                                    <textarea :name="'fields[' + index + '][options]'" x-model="field.options" rows="3" placeholder="Option 1&#10;Option 2&#10;Option 3"
                                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-1.5 text-sm shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"></textarea>
                                </div>
                                <div class="flex items-center gap-6">
                                    <label class="flex items-center gap-2">
                                        <input type="hidden" :name="'fields[' + index + '][required]'" value="0">
                                        <input type="checkbox" :name="'fields[' + index + '][required]'" value="1" x-model="field.required"
                                            class="h-4 w-4 rounded border-gray-600 text-red-600 focus:ring-red-500">
                                        <span class="text-xs font-medium text-gray-300">Required</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <label class="text-xs font-medium text-gray-400">Order:</label>
                                        <input type="number" :name="'fields[' + index + '][sort_order]'" x-model="field.sort_order" min="0"
                                            class="w-20 rounded-lg border border-gray-600 px-2 py-1 text-sm shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="fields.length === 0" class="py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p class="mt-2 text-sm text-gray-400">No fields yet. Click "Add Field" to start building your form.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.forms.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition">Cancel</a>
            <button type="submit" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">ایجاد فرم</button>
        </div>
    </form>
</div>

<script>
function formBuilder() {
    return {
        fields: @json(old('fields') ? collect(old('fields'))->map(fn($f) => [
            'label' => $f['label'] ?? '',
            'type' => $f['type'] ?? 'text',
            'options' => $f['options'] ?? '',
            'required' => $f['required'] ?? false,
            'sort_order' => $f['sort_order'] ?? 0,
        ]) : [
            ['label' => '', 'type' => 'text', 'options' => '', 'required' => false, 'sort_order' => 0]
        ]),
        addField() {
            this.fields.push({
                label: '',
                type: 'text',
                options: '',
                required: false,
                sort_order: this.fields.length,
            });
        },
    }
}
</script>
@endsection
