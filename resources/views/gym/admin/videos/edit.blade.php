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

    <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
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
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('title') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-300">نامک</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $video->slug) }}"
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
                <div class="mt-4 flex items-center gap-3">
                    <input type="file" name="thumbnail" accept="image/*"
                        class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-500/20">
                    @if($video->thumbnail_path)
                        <a href="{{ route('admin.videos.destroyCover', $video) }}"
                           onclick="return confirm('آیا از حذف کاور مطمئن هستید؟')"
                           class="shrink-0 rounded-lg bg-red-600/20 px-3 py-2 text-xs font-medium text-red-400 hover:bg-red-600/30 transition">حذف کاور</a>
                    @endif
                </div>
                @error('thumbnail') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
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

        @include('gym.admin.videos._pricing', ['isFreeDefault' => $video->is_free, 'priceDefault' => $video->price, 'isPackageOnlyDefault' => old('is_package_only', $video->is_package_only)])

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
                <h2 class="text-lg font-semibold text-white">پکیج</h2>
            </div>
            <div class="p-6" x-data="{
                isPackageOnly: {{ old('is_package_only', $video->is_package_only) ? 'true' : 'false' }},
                selectedPackageId: '{{ old('package_id', $video->packages->first()?->id) }}'
            }" @video-access-changed.window="isPackageOnly = $event.detail.isPackageOnly">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="package_id" class="block text-sm font-medium text-gray-300">پکیج</label>
                        <p class="mt-0.5 text-xs text-gray-400">فقط هنگام فعال بودن «ویدیوی فقط پکیج» قابل انتخاب است</p>
                        <select name="package_id" id="package_id" x-model="selectedPackageId"
                            :disabled="!isPackageOnly"
                            class="mt-2 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none disabled:opacity-50">
                            <option value="">انتخاب پکیج</option>
                            @foreach($packages ?? [] as $package)
                                <option value="{{ $package->id }}" {{ (string) old('package_id', $video->packages->first()?->id) === (string) $package->id ? 'selected' : '' }}>{{ $package->name }} ({{ formatToman($package->price) }})</option>
                            @endforeach
                        </select>
                        @error('package_id') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="episode_number" class="block text-sm font-medium text-gray-300">شماره قسمت</label>
                        <p class="mt-0.5 text-xs text-gray-400">برای ترتیب نمایش در پکیج (اختیاری)</p>
                        <input type="number" name="episode_number" id="episode_number" min="1" value="{{ old('episode_number', $video->packages->first()?->pivot?->episode_number) }}"
                            class="mt-2 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                        @error('episode_number') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>
                <template x-if="!isPackageOnly">
                    <p class="mt-4 text-xs text-gray-400">برای قرار دادن ویدیو در پکیج، گزینه «ویدیوی فقط پکیج» را در بخش قیمت و نوع دسترسی فعال کنید.</p>
                </template>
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
            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" onsubmit="return confirm('آیا از حذف این ویدیو مطمئن هستید؟ این عمل غیرقابل بازگشت است.')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">حذف ویدیو</button>
            </form>
        </div>
    </div>
</div>
@endsection
