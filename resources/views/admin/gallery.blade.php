<div id="gallery-section" class="content-section hidden">
    <div class="flex flex-wrap items-center justify-between mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">گالری تصاویر تبلیغاتی</h2>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 max-w-2xl mb-8">
        <form action="{{ route('admin.upload_gallery') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">موضوع تصویر <span class="text-red-500">*</span></label>
                <input type="text" name="details" class="form-control w-full" placeholder="مثلاً تخفیف فصلی" required>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">عنوان اسلاید</label>
                    <input type="text" name="title" class="form-control w-full" placeholder="مثلاً تخفیف ۳۰٪ لبنیات">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">عنوان مدیریتی اسلاید</label>
                    <input type="text" name="subtitle" class="form-control w-full" placeholder="مثلاً فقط تا پایان این هفته">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">گرادیان رنگ</label>
                    <select name="gradient" class="form-control w-full">
                        <option value="from-red-500 to-red-500">نارنجی-طلایی</option>
                        <option value="from-red-500 to-pink-500">قرمز-صورتی</option>
                        <option value="from-blue-500 to-cyan-500">آبی-فیروزه‌ای</option>
                        <option value="from-green-500 to-emerald-500">سبز-زمردی</option>
                        <option value="from-purple-500 to-pink-500">بنفش-صورتی</option>
                        <option value="from-indigo-500 to-blue-500">نیلی-آبی</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">دسته‌بندی مقصد</label>
                    <select name="category_slug" class="form-control w-full">
                        <option value="">بدون دسته‌بندی</option>
                        @php
                        $galleryCategories = [
                            ['slug' => 'strength', 'name' => 'قدرتی'],
                            ['slug' => 'cardio', 'name' => 'هوازی'],
                            ['slug' => 'nutrition', 'name' => 'تغذیه'],
                            ['slug' => 'transformation', 'name' => 'تبدیل اندام'],
                            ['slug' => 'motivation', 'name' => 'انگیزشی'],
                            ['slug' => 'classes', 'name' => 'کلاس‌ها'],
                            ['slug' => 'equipment', 'name' => 'تجهیزات'],
                        ];
                        @endphp
                        @foreach($galleryCategories as $cat)
                        <option value="{{ $cat['slug'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">تصویر <span class="text-red-500">*</span></label>
                <input type="file" name="img" class="form-control w-full" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">افزودن تصویر</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @php
            $gallery_items = DB::table('media_items')->get();
        @endphp
        @if($gallery_items->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">تصویر</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">موضوع</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">دسته‌بندی</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-600">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($gallery_items as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <img src="{{ asset('images/gallery/' . $item->image) }}" alt="تصویر گالری" class="w-20 h-20 object-cover rounded-xl">
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $item->details }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900">
                            @php
                            $catNames = ['strength'=>'قدرتی','cardio'=>'هوازی','nutrition'=>'تغذیه','transformation'=>'تبدیل اندام','motivation'=>'انگیزشی','classes'=>'کلاس‌ها','equipment'=>'تجهیزات'];
                            @endphp
                            {{ $item->category_slug ? ($catNames[$item->category_slug] ?? $item->category_slug) : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center">
                                <form action="{{ route('admin.delete_gallery', $item->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این تصویر مطمئن هستید؟')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-bold hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-gray-500 font-bold text-lg">هیچ تصویری در گالری وجود ندارد</p>
        </div>
        @endif
    </div>
</div>
