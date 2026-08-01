@extends('gym.layouts.admin')

@section('title', 'ویرایش: ' . $package->name)

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.packages.index') }}" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700/50 hover:text-gray-300 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">ویرایش پکیج</h1>
    </div>

    <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data" x-data="packageForm()">
        @csrf
        @method('PUT')

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">اطلاعات پایه</h2>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300">نام <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $package->name) }}" required
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none"
                        @input="slug = transliterate(name)">
                    @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-300">نامک</label>
                    <input type="text" name="slug" id="slug" x-model="slug" value="{{ old('slug', $package->slug) }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-medium text-gray-300">توضیحات کوتاه</label>
                    <input type="text" name="short_description" id="short_description" value="{{ old('short_description', $package->short_description) }}"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('short_description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300">توضیحات</label>
                    <textarea name="description" id="description" rows="4"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">{{ old('description', $package->description) }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">دسته‌بندی‌های پکیج</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($categories as $cat)
                        <label class="flex items-center gap-2 cursor-pointer rounded-lg border border-gray-600 p-3 hover:border-red-500/50 transition-colors {{ in_array($cat->id, old('category_ids', $packageCategoryIds)) ? 'border-red-500/50 bg-red-500/5' : '' }}">
                            <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}"
                                {{ in_array($cat->id, old('category_ids', $packageCategoryIds)) ? 'checked' : '' }}
                                class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-600 rounded bg-gray-900">
                            <span class="text-sm text-gray-300">{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('category_ids')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                @error('category_ids.*')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">قیمت و مدت</h2>
            </div>
            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                <div>
                    <label for="price_display" class="block text-sm font-medium text-gray-300">قیمت (تومان) <span class="text-red-500">*</span></label>
                    <input type="hidden" name="price" :value="priceValue">
                    <input type="text" name="price_display" id="price_display" x-model="priceDisplay" @input="onPriceInput" inputmode="numeric" required
                        placeholder="0"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('price') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="duration_days" class="block text-sm font-medium text-gray-300">مدت (روز)</label>
                    <input type="number" name="duration_days" id="duration_days" value="{{ old('duration_days', $package->duration_days) }}" min="1"
                        class="mt-1 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    @error('duration_days') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">مزایا</h2>
            </div>
            <div class="space-y-4 p-6">
                <template x-for="(benefit, index) in benefits" :key="index">
                    <div class="flex items-center gap-3">
                        <input type="text" :name="'benefits[]'" x-model="benefits[index]" placeholder="یک مزیت وارد کنید..."
                            class="flex-1 rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                        <button type="button" @click="benefits.splice(index, 1)" x-show="benefits.length > 1"
                            class="rounded-lg p-2 text-red-400 hover:bg-red-500/10 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
                <button type="button" @click="benefits.push('')"
                    class="inline-flex items-center gap-2 rounded-lg border border-dashed border-gray-600 px-4 py-2 text-sm font-medium text-gray-300 hover:border-red-400 hover:text-red-400 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    افزودن مزیت
                </button>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">کاور</h2>
            </div>
            <div class="p-6">
                <div x-data="{ preview: '{{ $package->thumbnail_path ? asset('uploads/' . $package->thumbnail_path) : '' }}' }" class="flex items-start gap-6">
                    <div class="shrink-0">
                        <div class="flex h-32 w-40 items-center justify-center rounded-lg border-2 border-dashed border-gray-600 bg-gray-900 overflow-hidden">
                            <template x-if="!preview">
                                <div class="text-center">
                                    <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            </template>
                            <template x-if="preview">
                                <img :src="preview" class="h-full w-full object-cover">
                            </template>
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="thumbnail" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                            class="block w-full text-sm text-gray-400 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-500/20">
                        <p class="mt-1 text-xs text-gray-400">توصیه: ۸۰۰×۴۵۰ پیکسل، JPG یا PNG، حداکثر ۱۰ مگابایت. خالی بگذارید تا کاور فعلی حفظ شود.</p>
                        @error('thumbnail') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">تنظیمات</h2>
            </div>
            <div class="space-y-5 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">فعال</p>
                        <p class="text-xs text-gray-400">پکیج برای خرید در دسترس باشد</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }} class="peer sr-only">
                        <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">ویژه</p>
                        <p class="text-xs text-gray-400">نمایش در بخش پکیج‌های ویژه صفحه اصلی</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="checkbox" name="featured" value="1" {{ old('featured', $package->featured) ? 'checked' : '' }} class="peer sr-only" @change="featuredChanged($event.target.checked)">
                        <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
                    </label>
                </div>

                <div x-show="showHomepageOrder" x-cloak>
                    <label for="homepage_order" class="block text-sm font-medium text-gray-300">جایگاه در صفحه اصلی</label>
                    <p class="mt-1 text-xs text-gray-400">جایگاه نمایش این پکیج در بخش پکیج‌های ویژه صفحه اصلی را مشخص کنید.</p>
                    <select name="homepage_order" id="homepage_order"
                        class="mt-2 block w-full rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                        <option value="">انتخاب جایگاه</option>
                        <option value="1" {{ old('homepage_order', $package->homepage_order) == 1 ? 'selected' : '' }}>جایگاه ۱</option>
                        <option value="2" {{ old('homepage_order', $package->homepage_order) == 2 ? 'selected' : '' }}>جایگاه ۲</option>
                        <option value="3" {{ old('homepage_order', $package->homepage_order) == 3 ? 'selected' : '' }}>جایگاه ۳</option>
                        <option value="4" {{ old('homepage_order', $package->homepage_order) == 4 ? 'selected' : '' }}>جایگاه ۴</option>
                        <option value="5" {{ old('homepage_order', $package->homepage_order) == 5 ? 'selected' : '' }}>جایگاه ۵</option>
                        <option value="6" {{ old('homepage_order', $package->homepage_order) == 6 ? 'selected' : '' }}>جایگاه ۶</option>
                    </select>
                    @error('homepage_order') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.packages.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition">لغو</a>
            <button type="submit" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">به‌روزرسانی پکیج</button>
        </div>
    </form>
</div>

<script>
function packageForm() {
    return {
        name: '{{ old('name', $package->name) }}',
        slug: '{{ old('slug', $package->slug) }}',
        benefits: @json(old('benefits') ?: $package->benefits ?? ['']),
        priceDisplay: '{{ old('price', $package->price) ? formatTomanPlain(old('price', $package->price)) : '' }}',
        priceValue: '{{ old('price', $package->price) }}',
        showHomepageOrder: {{ old('featured', $package->featured) ? 'true' : 'false' }},
        featuredChanged(checked) {
            this.showHomepageOrder = checked;
        },
        onPriceInput(event) {
            let val = event.target.value;
            const persianMap = {'۰':'0','۱':'1','۲':'2','۳':'3','۴':'4','۵':'5','۶':'6','۷':'7','۸':'8','۹':'9'};
            const arabicMap  = {'٠':'0','١':'1','٢':'2','٣':'3','٤':'4','٥':'5','٦':'6','٧':'7','٨':'8','٩':'9'};
            val = val.replace(/[۰-۹]/g, d => persianMap[d]);
            val = val.replace(/[٠-٩]/g, d => arabicMap[d]);
            val = val.replace(/[^0-9]/g, '');
            this.priceValue = val;
            this.priceDisplay = val.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        },
        transliterate(str) {
            return str.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        }
    }
}
</script>
@endsection
