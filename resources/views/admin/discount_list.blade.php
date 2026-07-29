<div id="discount-section" class="content-section hidden">
    <div class="flex flex-wrap items-center justify-between mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">مدیریت تخفیف‌ها</h2>
        <button onclick="showSection('add-discount')" class="btn btn-primary btn-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            افزودن تخفیف
        </button>
    </div>

    <div class="mb-6">
        <input type="text" id="discountSearchInput" class="form-control w-full max-w-sm" placeholder="جستجوی کد تخفیف..." oninput="filterDiscounts()">
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">#</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">کد</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">درصد</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">توضیحات</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">تاریخ شروع</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">تاریخ پایان</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">حداقل سفارش</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">استفاده شده</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">وضعیت</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-600">عملیات</th>
                    </tr>
                </thead>
                <tbody id="discountTableBody" class="divide-y divide-gray-100">
                    @forelse($discounts as $index => $discount)
                    <tr class="discount-row hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">{{ $discount->code }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-red-600">{{ $discount->percentage }}%</td>
                        <td class="px-6 py-4 text-sm text-gray-600 max-w-[200px] truncate">{{ $discount->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $discount->start_date->format('Y/m/d') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $discount->end_date->format('Y/m/d') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $discount->min_order_amount ? number_format($discount->min_order_amount) . ' تومان' : '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $discount->used_count }}{{ $discount->max_uses ? '/' . $discount->max_uses : '' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                @if($discount->statusColor() === 'green') bg-green-100 text-green-700
                                @elseif($discount->statusColor() === 'red') bg-red-100 text-red-700
                                @elseif($discount->statusColor() === 'yellow') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ $discount->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="toggleDiscount({{ $discount->id }})" class="p-1.5 rounded-lg hover:bg-gray-100 transition" title="تغییر وضعیت">
                                    @if($discount->is_active)
                                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @else
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </button>
                                <a href="{{ url('dash/edit-discount', $discount->id) }}" class="p-1.5 rounded-lg hover:bg-blue-50 transition" title="ویرایش">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ url('dash/delete-discount', $discount->id) }}" method="POST" class="inline" onsubmit="return confirm('آیا از حذف این تخفیف مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 transition" title="حذف">
                                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-6 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            هیچ تخفیفی ایجاد نشده است
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="add-discount" class="content-section hidden">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">افزودن تخفیف جدید</h2>
        <button onclick="showSection('discount-section')" class="btn btn-outline-secondary btn-sm">بازگشت</button>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 max-w-2xl">
        <form action="{{ url('dash/discounts') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">کد تخفیف <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required class="form-control w-full" placeholder="مثلاً SUMMER20" style="text-transform: uppercase;">
                    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">درصد تخفیف <span class="text-red-500">*</span></label>
                    <input type="number" name="percentage" value="{{ old('percentage') }}" required class="form-control w-full" placeholder="مثلاً 20" min="0.01" max="100" step="0.01">
                    @error('percentage') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">تاریخ شروع <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required class="form-control w-full">
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">تاریخ پایان <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" required class="form-control w-full">
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">حداقل مبلغ سفارش (تومان)</label>
                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount') }}" class="form-control w-full" placeholder="اختیاری" min="0">
                    @error('min_order_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">حداکثر دفعات استفاده</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses') }}" class="form-control w-full" placeholder="اختیاری" min="1">
                    @error('max_uses') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">توضیحات</label>
                <textarea name="description" rows="3" class="form-control w-full resize-none" placeholder="توضیحات اختیاری درباره این تخفیف">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4 mt-6">
                <button type="submit" class="btn btn-primary flex-1">ذخیره تخفیف</button>
                <button type="button" onclick="showSection('discount-section')" class="btn btn-outline-secondary flex-1">انصراف</button>
            </div>
        </form>
    </div>
</div>

<script>
function filterDiscounts() {
    var input = document.getElementById('discountSearchInput');
    var filter = input.value.toLowerCase();
    document.querySelectorAll('.discount-row').forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}

function toggleDiscount(id) {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    fetch('/dash/discounts/' + id + '/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            var btn = document.querySelector('button[onclick="toggleDiscount(' + id + ')"]');
            if (btn) {
                var svg = btn.querySelector('svg');
                if (svg) {
                    if (data.is_active) {
                        svg.classList.remove('text-gray-400');
                        svg.classList.add('text-green-500');
                        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
                    } else {
                        svg.classList.remove('text-green-500');
                        svg.classList.add('text-gray-400');
                        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
                    }
                }
            }
            var row = btn ? btn.closest('tr') : null;
            if (row) {
                var statusCell = row.querySelector('td:nth-child(9) span');
                if (statusCell && data.status_label) {
                    statusCell.textContent = data.status_label;
                    statusCell.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold';
                    if (data.status_color === 'green') {
                        statusCell.classList.add('bg-green-100', 'text-green-700');
                    } else if (data.status_color === 'red') {
                        statusCell.classList.add('bg-red-100', 'text-red-700');
                    } else if (data.status_color === 'yellow') {
                        statusCell.classList.add('bg-yellow-100', 'text-yellow-700');
                    } else {
                        statusCell.classList.add('bg-gray-100', 'text-gray-700');
                    }
                }
            }
            notify('success', 'وضعیت تخفیف تغییر کرد');
        } else {
            notify('error', data.error || 'خطا در تغییر وضعیت');
        }
    })
    .catch(function() {
        notify('error', 'خطا در ارتباط با سرور');
    });
}
</script>
