@extends('gym.layouts.admin')

@section('title', 'آپلود ویدیو')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.videos.index') }}" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700/50 hover:text-gray-300 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">آپلود ویدیو</h1>
    </div>

    <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data" x-data="videoForm()" @submit.prevent="submitForm">
        @csrf

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">اطلاعات پایه</h2>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-300">عنوان <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"
                        @input="slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')">
                    @error('title') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-300">نامک</label>
                    <input type="text" name="slug" id="slug" x-model="slug" value="{{ old('slug') }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-medium text-gray-300">توضیح کوتاه</label>
                    <input type="text" name="short_description" id="short_description" value="{{ old('short_description') }}" maxlength="500"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"
                        placeholder="خلاصه‌ای کوتاه از محتوای ویدیو">
                    @error('short_description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300">توضیحات</label>
                    <textarea name="description" id="description" rows="4"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">فایل ویدیو</h2>
            </div>
            <div class="p-6">
                <div class="flex items-start gap-6">
                    <div class="shrink-0">
                        <div class="flex h-32 w-48 items-center justify-center rounded-lg border-2 border-dashed border-gray-600 bg-gray-900">
                            <template x-if="!selectedFile">
                                <div class="text-center">
                                    <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <p class="mt-1 text-xs text-gray-400">ویدیو انتخاب نشده</p>
                                </div>
                            </template>
                            <template x-if="selectedFile && !uploading">
                                <div class="px-3 text-center">
                                    <svg class="mx-auto h-8 w-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="mt-1 text-xs font-medium text-gray-300" x-text="selectedFile.name"></p>
                                </div>
                            </template>
                            <template x-if="uploading">
                                <div class="px-3 text-center">
                                    <svg class="mx-auto h-8 w-8 text-red-400 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                    <p class="mt-1 text-xs font-medium text-gray-300">در حال آپلود...</p>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="video_file" accept=".mp4,.mov,.webm"
                            @change="handleFileSelect($event)"
                            class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-500/20">
                        <p class="mt-1 text-xs text-gray-400">فرمت‌های مجاز: MP4, MOV, WebM. حداکثر حجم: {{ number_format(config('media.upload_max_bytes') / 1073741824, 1) }} گیگابایت</p>
                        <p class="mt-1 text-xs text-emerald-400">مدت زمان ویدیو به‌صورت خودکار استخراج می‌شود.</p>
                        @error('video_file') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>
                <template x-if="uploadProgress > 0">
                    <div class="mt-4">
                        <div class="flex items-center justify-between text-xs text-gray-400 mb-1">
                            <span x-text="uploadProgressText"></span>
                            <span x-text="uploadProgress + '%'"></span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-gray-700">
                            <div class="h-2 rounded-full bg-red-500 transition-all duration-300" :style="'width: ' + uploadProgress + '%'"></div>
                        </div>
                        <div class="mt-1 flex items-center justify-between text-xs text-gray-500">
                            <span x-text="'بایت ارسال‌شده: ' + uploadedBytesText"></span>
                            <span x-text="'کل: ' + totalBytesText"></span>
                        </div>
                        <button type="button" @click="cancelUpload" x-show="uploading"
                            class="mt-2 text-xs text-red-400 hover:text-red-300 transition">لغو آپلود</button>
                    </div>
                </template>
                <template x-if="uploadError">
                    <p class="mt-2 text-xs text-red-400" x-text="uploadError"></p>
                </template>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">کاور ویدیو</h2>
            </div>
            <div class="p-6">
                <div x-data="{ preview: null }" class="flex items-start gap-6">
                    <div class="shrink-0">
                        <div class="flex h-32 w-40 items-center justify-center rounded-lg border-2 border-dashed border-gray-600 bg-gray-900 overflow-hidden">
                            <template x-if="!preview">
                                <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </template>
                            <template x-if="preview">
                                <img :src="preview" class="h-full w-full object-cover">
                            </template>
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="thumbnail" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                            class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-500/20">
                        <p class="mt-1 text-xs text-gray-400">توصیه: ۱۲۸۰×۷۲۰ پیکسل، JPG یا PNG، حداکثر ۱۰ مگابایت</p>
                        @error('thumbnail') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">جزئیات</h2>
            </div>
            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                <div>
                    <label for="difficulty" class="block text-sm font-medium text-gray-300">سطح سختی</label>
                    <select name="difficulty" id="difficulty"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                        <option value="">انتخاب کنید</option>
                        <option value="beginner" {{ old('difficulty') === 'beginner' ? 'selected' : '' }}>مبتدی</option>
                        <option value="intermediate" {{ old('difficulty') === 'intermediate' ? 'selected' : '' }}>متوسط</option>
                        <option value="advanced" {{ old('difficulty') === 'advanced' ? 'selected' : '' }}>پیشرفته</option>
                    </select>
                    @error('difficulty') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="trainer_name" class="block text-sm font-medium text-gray-300">نام مربی</label>
                    <input type="text" name="trainer_name" id="trainer_name" value="{{ old('trainer_name') }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('trainer_name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="goal" class="block text-sm font-medium text-gray-300">هدف تمرین</label>
                    <input type="text" name="goal" id="goal" value="{{ old('goal') }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"
                        placeholder="مثلاً: عضله‌سازی، چربی‌سوزی">
                    @error('goal') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="equipment" class="block text-sm font-medium text-gray-300">تجهیزات مورد نیاز</label>
                    <input type="text" name="equipment" id="equipment" value="{{ old('equipment') }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"
                        placeholder="مثلاً: دمبل، هالتر، کش">
                    @error('equipment') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-300">ترتیب نمایش</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none" dir="ltr">
                    @error('sort_order') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-300">تاریخ انتشار</label>
                    <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at') }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none" dir="ltr">
                    @error('published_at') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">دسته‌بندی‌ها</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                    @foreach($categories ?? [] as $category)
                        <label class="flex items-center gap-2 rounded-lg border border-gray-700 p-3 hover:bg-gray-700/50 transition cursor-pointer {{ in_array($category->id, old('category_ids', [])) ? 'border-red-500 bg-red-500/10' : '' }}">
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" {{ in_array($category->id, old('category_ids', [])) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-600 text-red-600 focus:ring-red-500 bg-gray-700">
                            <span class="text-sm text-gray-300">{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
                @if(!isset($categories) || $categories->isEmpty())
                    <p class="text-sm text-gray-400">هیچ دسته‌بندی وجود ندارد.</p>
                @endif
                @error('category_ids') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">پکیج‌ها</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($packages ?? [] as $package)
                        <label class="flex items-center gap-3 rounded-lg border border-gray-700 p-4 hover:bg-gray-700/50 transition cursor-pointer {{ in_array($package->id, old('package_ids', [])) ? 'border-red-500 bg-red-500/10' : '' }}">
                            <input type="checkbox" name="package_ids[]" value="{{ $package->id }}" {{ in_array($package->id, old('package_ids', [])) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-600 text-red-600 focus:ring-red-500 bg-gray-700">
                            <div>
                                <span class="text-sm font-medium text-gray-300">{{ $package->name }}</span>
                                <span class="ml-2 text-xs text-gray-400">{{ number_format($package->price) }} تومان</span>
                            </div>
                        </label>
                    @endforeach
                </div>
                @if(!isset($packages) || $packages->isEmpty())
                    <p class="text-sm text-gray-400">هیچ پکیجی وجود ندارد.</p>
                @endif
                @error('package_ids') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">تنظیمات</h2>
            </div>
            <div class="space-y-5 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">پیش‌نمایش رایگان</p>
                        <p class="text-xs text-gray-400">اجازه تماشا به کاربران بدون اشتراک</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="hidden" name="is_free_preview" value="0">
                        <input type="checkbox" name="is_free_preview" value="1" {{ old('is_free_preview') ? 'checked' : '' }}
                            x-model="freePreviewEnabled"
                            class="peer sr-only">
                        <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
                    </label>
                </div>
                <div x-show="freePreviewEnabled" x-cloak>
                    <label for="preview_duration_seconds" class="block text-sm font-medium text-gray-300">مدت پیش‌نمایش <span class="text-red-500">*</span></label>
                    <select name="preview_duration_seconds" id="preview_duration_seconds"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                        <option value="">انتخاب کنید</option>
                        <option value="60" {{ old('preview_duration_seconds') == 60 ? 'selected' : '' }}>۱ دقیقه</option>
                        <option value="120" {{ old('preview_duration_seconds') == 120 ? 'selected' : '' }}>۲ دقیقه</option>
                        <option value="180" {{ old('preview_duration_seconds') == 180 ? 'selected' : '' }}>۳ دقیقه</option>
                        <option value="240" {{ old('preview_duration_seconds') == 240 ? 'selected' : '' }}>۴ دقیقه</option>
                        <option value="300" {{ old('preview_duration_seconds') == 300 ? 'selected' : '' }}>۵ دقیقه</option>
                    </select>
                    @error('preview_duration_seconds') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">فعال‌سازی نظرات</p>
                        <p class="text-xs text-gray-400">اجازه ثبت نظر برای کاربران</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="hidden" name="comments_enabled" value="0">
                        <input type="checkbox" name="comments_enabled" value="1" {{ old('comments_enabled', true) ? 'checked' : '' }} class="peer sr-only">
                        <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.videos.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition">لغو</a>
            <button type="submit" :disabled="uploading" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <span x-show="!uploading">آپلود ویدیو</span>
                <span x-show="uploading">در حال آپلود...</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function videoForm() {
    return {
        title: '{{ old('title') }}',
        slug: '{{ old('slug') }}',
        freePreviewEnabled: {{ old('is_free_preview') ? 'true' : 'false' }},
        selectedFile: null,
        uploading: false,
        uploadProgress: 0,
        uploadError: '',
        sessionId: null,
        uploadedBytes: 0,
        totalBytes: 0,
        aborted: false,
        get uploadProgressText() {
            if (this.uploadProgress < 100) return 'در حال ارسال تکه‌ها...';
            return 'در حال نهایی‌سازی...';
        },
        get uploadedBytesText() {
            if (this.uploadedBytes < 1024) return this.uploadedBytes + ' B';
            if (this.uploadedBytes < 1048576) return (this.uploadedBytes / 1024).toFixed(1) + ' KB';
            return (this.uploadedBytes / 1048576).toFixed(1) + ' MB';
        },
        get totalBytesText() {
            if (this.totalBytes < 1024) return this.totalBytes + ' B';
            if (this.totalBytes < 1048576) return (this.totalBytes / 1024).toFixed(1) + ' KB';
            return (this.totalBytes / 1048576).toFixed(1) + ' MB';
        },
        handleFileSelect(event) {
            this.selectedFile = event.target.files[0];
            this.uploadError = '';
            if (this.selectedFile && this.selectedFile.size > {{ config('media.upload_max_bytes') }}) {
                this.uploadError = 'حجم فایل بیشتر از حد مجاز است.';
                this.selectedFile = null;
                event.target.value = '';
            }
        },
        async submitForm() {
            if (this.uploading) return;
            const form = this.$el;
            const title = form.querySelector('[name="title"]').value;
            if (!title.trim()) {
                this.uploadError = 'عنوان ویدیو الزامی است.';
                return;
            }
            if (!this.selectedFile) {
                form.submit();
                return;
            }
            this.uploading = true;
            this.uploadProgress = 0;
            this.uploadError = '';
            this.aborted = false;
            this.totalBytes = this.selectedFile.size;
            this.uploadedBytes = 0;
            try {
                const file = this.selectedFile;
                const chunkSize = {{ config('media.chunk_bytes') }};
                const totalChunks = Math.ceil(file.size / chunkSize);
                const sessionRes = await fetch('{{ route("admin.videos.upload.start") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        filename: file.name,
                        file_size: file.size,
                        mime_type: file.type || 'video/mp4',
                        total_chunks: totalChunks,
                    }),
                });
                if (!sessionRes.ok) {
                    const err = await sessionRes.json();
                    throw new Error(err.message || 'Failed to start upload session');
                }
                const sessionData = await sessionRes.json();
                this.sessionId = sessionData.session_id;
                for (let i = 0; i < totalChunks; i++) {
                    if (this.aborted) throw new Error('Upload cancelled');
                    const start = i * chunkSize;
                    const end = Math.min(start + chunkSize, file.size);
                    const chunk = file.slice(start, end);
                    const chunkForm = new FormData();
                    chunkForm.append('chunk_index', i);
                    chunkForm.append('chunk', chunk);
                    const chunkRes = await fetch('{{ url("admin/videos/upload") }}/' + this.sessionId + '/chunk', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: chunkForm,
                    });
                    if (!chunkRes.ok) {
                        const err = await chunkRes.json();
                        throw new Error(err.message || 'Chunk upload failed at index ' + i);
                    }
                    this.uploadedBytes = end;
                    this.uploadProgress = Math.round(((i + 1) / totalChunks) * 100);
                }
                const formData = new FormData(form);
                const jsonData = {};
                for (const [key, value] of formData.entries()) {
                    if (key !== 'video_file' && key !== 'thumbnail') {
                        if (key.endsWith('[]')) {
                            const cleanKey = key.slice(0, -2);
                            if (!jsonData[cleanKey]) jsonData[cleanKey] = [];
                            jsonData[cleanKey].push(value);
                        } else {
                            jsonData[key] = value;
                        }
                    }
                }
                if (this.selectedFile) {
                    const thumbnailInput = form.querySelector('[name="thumbnail"]');
                    if (thumbnailInput && thumbnailInput.files.length > 0) {
                        const coverForm = new FormData();
                        coverForm.append('thumbnail', thumbnailInput.files[0]);
                        const coverRes = await fetch('{{ route("admin.videos.upload.cover") }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: coverForm,
                        });
                        if (coverRes.ok) {
                            const coverData = await coverRes.json();
                            jsonData.thumbnail_path = coverData.path;
                        }
                    }
                }
                const completeRes = await fetch('{{ url("admin/videos/upload") }}/' + this.sessionId + '/complete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify(jsonData),
                });
                if (!completeRes.ok) {
                    const err = await completeRes.json();
                    throw new Error(err.message || 'Failed to complete upload');
                }
                this.uploadProgress = 100;
                const completeData = await completeRes.json();
                window.location.href = '{{ route("admin.videos.index") }}' + '?success=' + encodeURIComponent(completeData.message || 'ویدیو با موفقیت آپلود شد.');
            } catch (e) {
                if (e.message === 'Upload cancelled') {
                    this.uploadError = 'آپلود لغو شد.';
                } else {
                    this.uploadError = e.message || 'خطا در آپلود ویدیو.';
                }
                if (this.sessionId) {
                    await fetch('{{ url("admin/videos/upload") }}/' + this.sessionId, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    }).catch(() => {});
                }
            } finally {
                this.uploading = false;
            }
        },
        cancelUpload() {
            this.aborted = true;
        }
    };
}
</script>
@endpush
@endsection
