@extends('gym.layouts.admin')

@section('title', 'ویرایش ویدیو: ' . $video->title)

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.videos.index') }}" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700/50 hover:text-gray-300 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">ویرایش ویدیو</h1>
    </div>

    <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data" x-data="videoForm()">
        @csrf
        @method('PUT')

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">اطلاعات پایه</h2>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-300">عنوان <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $video->title) }}" required
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"
                        @input="slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')">
                    @error('title') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-300">نامک</label>
                    <input type="text" name="slug" id="slug" x-model="slug" value="{{ old('slug', $video->slug) }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-medium text-gray-300">توضیح کوتاه</label>
                    <input type="text" name="short_description" id="short_description" value="{{ old('short_description', $video->short_description) }}" maxlength="500"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('short_description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300">توضیحات</label>
                    <textarea name="description" id="description" rows="4"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">{{ old('description', $video->description) }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">کاور ویدیو</h2>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-4 rounded-lg bg-gray-900 p-4">
                    <div class="h-20 w-32 shrink-0 overflow-hidden rounded bg-gray-700">
                        @if($video->thumbnail_path)
                            <img src="{{ asset('uploads/' . $video->thumbnail_path) }}" class="h-full w-full object-cover" alt="{{ $video->title }}">
                        @else
                            <div class="flex h-full items-center justify-center text-gray-400">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white">کاور فعلی</p>
                        <p class="text-xs text-gray-400">تصویر جدیدی انتخاب کنید تا جایگزین شود</p>
                    </div>
                </div>
                <div class="mt-4">
                    <input type="file" name="thumbnail" accept="image/*"
                        class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-500/20">
                        <p class="mt-1 text-xs text-gray-400">خالی بگذارید تا کاور فعلی حفظ شود. توصیه: ۱۲۸۰×۷۲۰ پیکسل، حداکثر ۱۰ مگابایت</p>
                    @error('thumbnail') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">فایل ویدیو</h2>
            </div>
            <div class="p-6">
                @if($video->source_video_path)
                    <div class="flex items-center gap-4 rounded-lg bg-gray-900 p-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-red-500/10">
                            <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">ویدیوی فعلی آپلود شده</p>
                            <p class="text-xs text-gray-400">@if($video->formatted_duration) مدت: {{ $video->formatted_duration }} @endif</p>
                        </div>
                    </div>
                @endif

                @if($video->formatted_duration)
                    <div class="mt-3 rounded-lg bg-gray-900 px-4 py-3 flex items-center gap-3">
                        <svg class="h-5 w-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-sm text-gray-300">مدت زمان استخراج‌شده: <span class="font-semibold text-white">{{ $video->formatted_duration }}</span></p>
                    </div>
                @endif

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-300 mb-2">جایگزینی فایل ویدیو (اختیاری)</label>
                    <input type="file" name="video_file" accept=".mp4,.mov,.webm"
                        class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-500/20">
                    <p class="mt-1 text-xs text-gray-400">خالی بگذارید تا فایل ویدیوی فعلی حفظ شود. حداکثر حجم: ۱ گیگابایت</p>
                    @error('video_file') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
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
                        <option value="beginner" {{ old('difficulty', $video->difficulty) === 'beginner' ? 'selected' : '' }}>مبتدی</option>
                        <option value="intermediate" {{ old('difficulty', $video->difficulty) === 'intermediate' ? 'selected' : '' }}>متوسط</option>
                        <option value="advanced" {{ old('difficulty', $video->difficulty) === 'advanced' ? 'selected' : '' }}>پیشرفته</option>
                    </select>
                    @error('difficulty') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="trainer_name" class="block text-sm font-medium text-gray-300">نام مربی</label>
                    <input type="text" name="trainer_name" id="trainer_name" value="{{ old('trainer_name', $video->trainer_name) }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('trainer_name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="goal" class="block text-sm font-medium text-gray-300">هدف تمرین</label>
                    <input type="text" name="goal" id="goal" value="{{ old('goal', $video->goal) }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('goal') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="equipment" class="block text-sm font-medium text-gray-300">تجهیزات مورد نیاز</label>
                    <input type="text" name="equipment" id="equipment" value="{{ old('equipment', $video->equipment) }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('equipment') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-300">ترتیب نمایش</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $video->sort_order) }}" min="0"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none" dir="ltr">
                    @error('sort_order') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-300">تاریخ انتشار</label>
                    <input type="datetime-local" name="published_at" id="published_at"
                        value="{{ old('published_at', $video->published_at ? $video->published_at->format('Y-m-d\TH:i') : '') }}"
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
                    @php $selectedCategories = old('category_ids', $video->categories->pluck('id')->toArray()); @endphp
                    @foreach($categories ?? [] as $category)
                        <label class="flex items-center gap-2 rounded-lg border border-gray-700 p-3 hover:bg-gray-700/50 transition cursor-pointer {{ in_array($category->id, $selectedCategories) ? 'border-red-500 bg-red-500/10' : '' }}">
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-600 text-red-600 focus:ring-red-500 bg-gray-700">
                            <span class="text-sm text-gray-300">{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('category_ids') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">پکیج‌ها</h2>
            </div>
            <div class="p-6">
                @php $selectedPackages = old('package_ids', $video->packages->pluck('id')->toArray()); @endphp
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($packages ?? [] as $package)
                        <label class="flex items-center gap-3 rounded-lg border border-gray-700 p-4 hover:bg-gray-700/50 transition cursor-pointer {{ in_array($package->id, $selectedPackages) ? 'border-red-500 bg-red-500/10' : '' }}">
                            <input type="checkbox" name="package_ids[]" value="{{ $package->id }}" {{ in_array($package->id, $selectedPackages) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-600 text-red-600 focus:ring-red-500 bg-gray-700">
                            <div>
                                <span class="text-sm font-medium text-gray-300">{{ $package->name }}</span>
                                <span class="ml-2 text-xs text-gray-400">{{ number_format($package->price) }} تومان</span>
                            </div>
                        </label>
                    @endforeach
                </div>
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
                        <input type="checkbox" name="is_free_preview" value="1" {{ old('is_free_preview', $video->is_free_preview) ? 'checked' : '' }}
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
                        <option value="60" {{ old('preview_duration_seconds', $video->preview_duration_seconds) == 60 ? 'selected' : '' }}>۱ دقیقه</option>
                        <option value="120" {{ old('preview_duration_seconds', $video->preview_duration_seconds) == 120 ? 'selected' : '' }}>۲ دقیقه</option>
                        <option value="180" {{ old('preview_duration_seconds', $video->preview_duration_seconds) == 180 ? 'selected' : '' }}>۳ دقیقه</option>
                        <option value="240" {{ old('preview_duration_seconds', $video->preview_duration_seconds) == 240 ? 'selected' : '' }}>۴ دقیقه</option>
                        <option value="300" {{ old('preview_duration_seconds', $video->preview_duration_seconds) == 300 ? 'selected' : '' }}>۵ دقیقه</option>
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
                        <input type="checkbox" name="comments_enabled" value="1" {{ old('comments_enabled', $video->comments_enabled ?? true) ? 'checked' : '' }} class="peer sr-only">
                        <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.videos.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition">لغو</a>
            <button type="submit" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">به‌روزرسانی ویدیو</button>
        </div>
    </form>

    <div class="rounded-xl bg-gray-800 border border-red-500/20">
        <div class="border-b border-red-500/20 px-6 py-4">
            <h2 class="text-lg font-semibold text-red-400">منطقه خطر</h2>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-400 mb-4">حذف ویدیو غیرقابل بازگشت است. تمام اطلاعات مرتبط شامل تاریخچه تماشا و پیشرفت کاربران نیز حذف خواهد شد.</p>
            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" x-data @submit.prevent="if(confirm('آیا از حذف این ویدیو مطمئن هستید؟ این عمل غیرقابل بازگشت است.')) $el.submit()">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">حذف ویدیو</button>
            </form>
        </div>
    </div>
</div>

<script>
function videoForm() {
    return {
        title: '{{ old('title', addslashes($video->title)) }}',
        slug: '{{ old('slug', addslashes($video->slug)) }}',
        freePreviewEnabled: {{ old('is_free_preview', $video->is_free_preview) ? 'true' : 'false' }},
    }
}
</script>
@endsection
