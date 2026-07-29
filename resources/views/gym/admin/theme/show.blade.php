@extends('gym.layouts.admin')

@section('title', 'Theme Settings')

@section('content')
<div class="mx-auto max-w-4xl space-y-6" x-data="themeSettings()">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Theme Settings</h1>
        <div class="flex gap-3">
            <form action="{{ route('admin.theme.clearCache') }}" method="POST" x-data @submit.prevent="if(confirm('Clear theme cache?')) $el.submit()">
                @csrf
                <button type="submit" class="rounded-lg border border-gray-600 px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition">Clear Cache</button>
            </form>
        </div>
    </div>

    <form action="{{ route('admin.theme.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Colors</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Primary Color</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input type="color" name="primary_color" x-model="colors.primary" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-600">
                                <input type="text" x-model="colors.primary" name="primary_color_hex" class="block w-full rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Secondary Color</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input type="color" name="secondary_color" x-model="colors.secondary" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-600">
                                <input type="text" x-model="colors.secondary" name="secondary_color_hex" class="block w-full rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Accent Color</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input type="color" name="accent_color" x-model="colors.accent" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-600">
                                <input type="text" x-model="colors.accent" name="accent_color_hex" class="block w-full rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Background Color</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input type="color" name="background_color" x-model="colors.background" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-600">
                                <input type="text" x-model="colors.background" name="background_color_hex" class="block w-full rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Text Color</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input type="color" name="text_color" x-model="colors.text" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-600">
                                <input type="text" x-model="colors.text" name="text_color_hex" class="block w-full rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Typography</h2>
                    </div>
                    <div class="p-6">
                        <div>
                            <label for="font_family" class="block text-sm font-medium text-gray-300">Font Family</label>
                            <select name="font_family" id="font_family" x-model="fontFamily"
                                class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                <option value="Inter">Inter</option>
                                <option value="Poppins">Poppins</option>
                                <option value="Montserrat">Montserrat</option>
                                <option value="Open Sans">Open Sans</option>
                                <option value="Roboto">Roboto</option>
                                <option value="Lato">Lato</option>
                                <option value="Oswald">Oswald</option>
                                <option value="Raleway">Raleway</option>
                            </select>
                        </div>
                        <p class="mt-3 text-sm text-gray-400" :style="{ fontFamily: fontFamily }">
                            Preview: The quick brown fox jumps over the lazy dog.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Images</h2>
                    </div>
                    <div class="space-y-6 p-6">
                        <div x-data="{ preview: '{{ $theme['logo'] ? asset('uploads/' . $theme['logo']) : '' }}' }">
                            <label class="block text-sm font-medium text-gray-300">Logo</label>
                            <div class="mt-1 flex items-start gap-4">
                                <div class="flex h-20 w-40 items-center justify-center rounded-lg border-2 border-dashed border-gray-600 bg-gray-900 overflow-hidden shrink-0">
                                    <template x-if="!preview">
                                        <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </template>
                                    <template x-if="preview">
                                        <img :src="preview" class="h-full w-full object-contain p-2">
                                    </template>
                                </div>
                                <div class="flex-1">
                                    <input type="file" name="logo" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                                        class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-500/20">
                                </div>
                            </div>
                        </div>

                        <div x-data="{ preview: '{{ $theme['favicon'] ? asset('uploads/' . $theme['favicon']) : '' }}' }">
                            <label class="block text-sm font-medium text-gray-300">Favicon</label>
                            <div class="mt-1 flex items-start gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg border-2 border-dashed border-gray-600 bg-gray-900 overflow-hidden shrink-0">
                                    <template x-if="!preview">
                                        <svg class="h-6 w-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </template>
                                    <template x-if="preview">
                                        <img :src="preview" class="h-full w-full object-contain">
                                    </template>
                                </div>
                                <div class="flex-1">
                                    <input type="file" name="favicon" accept="image/x-icon,image/png" @change="preview = URL.createObjectURL($event.target.files[0])"
                                        class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-500/20">
                                    <p class="mt-1 text-xs text-gray-400">32x32 or 16x16 PNG/ICO</p>
                                </div>
                            </div>
                        </div>

                        <div x-data="{ preview: '{{ $theme['hero_image'] ? asset('uploads/' . $theme['hero_image']) : '' }}' }">
                            <label class="block text-sm font-medium text-gray-300">Hero Image</label>
                            <div class="mt-1 flex items-start gap-4">
                                <div class="flex h-32 w-48 items-center justify-center rounded-lg border-2 border-dashed border-gray-600 bg-gray-900 overflow-hidden shrink-0">
                                    <template x-if="!preview">
                                        <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </template>
                                    <template x-if="preview">
                                        <img :src="preview" class="h-full w-full object-cover">
                                    </template>
                                </div>
                                <div class="flex-1">
                                    <input type="file" name="hero_image" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                                        class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-500/20">
                                    <p class="mt-1 text-xs text-gray-400">Recommended: 1920x1080px</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-6 rounded-xl bg-gray-800 border border-gray-700">
                    <div class="border-b border-gray-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Live Preview</h2>
                    </div>
                    <div class="p-6" :style="{ backgroundColor: colors.background, color: colors.text, fontFamily: fontFamily }">
                        <div class="rounded-lg p-4" :style="{ backgroundColor: colors.primary }">
                            <h3 class="text-lg font-bold text-white">Gym Name</h3>
                        </div>
                        <div class="mt-4 space-y-3">
                            <div class="flex gap-2">
                                <button class="rounded px-3 py-1.5 text-xs font-semibold text-white" :style="{ backgroundColor: colors.primary }">Primary</button>
                                <button class="rounded px-3 py-1.5 text-xs font-semibold text-white" :style="{ backgroundColor: colors.secondary }">Secondary</button>
                                <button class="rounded px-3 py-1.5 text-xs font-semibold text-white" :style="{ backgroundColor: colors.accent }">Accent</button>
                            </div>
                            <p class="text-xs">This is a preview of your theme settings.</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-700 px-6 py-4">
                        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">Save Theme</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function themeSettings() {
    return {
        colors: {
            primary: '{{ $theme['primary_color'] ?? '#4F46E5' }}',
            secondary: '{{ $theme['secondary_color'] ?? '#7C3AED' }}',
            accent: '{{ $theme['accent_color'] ?? '#F59E0B' }}',
            background: '{{ $theme['background_color'] ?? '#FFFFFF' }}',
            text: '{{ $theme['text_color'] ?? '#111827' }}',
        },
        fontFamily: '{{ $theme['font_family'] ?? 'Inter' }}',
    }
}
</script>
@endsection
