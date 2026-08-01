<div class="rounded-xl bg-gray-800 border border-gray-700">
    <div class="border-b border-gray-700 px-6 py-4">
        <h2 class="text-lg font-semibold text-white">قیمت و نوع دسترسی</h2>
    </div>
    <div class="p-6" x-data="{
        isFree: {{ old('is_free', $isFreeDefault ?? false) ? 'true' : 'false' }},
        isPackageOnly: {{ old('is_package_only', $isPackageOnlyDefault ?? false) ? 'true' : 'false' }},
        priceDisplay: '{{ old('price', $priceDefault ?? '') ? formatTomanPlain(old('price', $priceDefault ?? '')) : '' }}',
        priceValue: '{{ old('price', $priceDefault ?? '') }}',

        broadcastAccess() {
            $dispatch('video-access-changed', { isFree: this.isFree, isPackageOnly: this.isPackageOnly });
        },

        setFree(checked) {
            this.isFree = checked;
            if (checked) {
                this.isPackageOnly = false;
            }
            this.broadcastAccess();
        },

        setPackageOnly(checked) {
            this.isPackageOnly = checked;
            if (checked) {
                this.isFree = false;
                this.priceValue = '';
                this.priceDisplay = '';
            }
            this.broadcastAccess();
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
            $dispatch('price-updated', val);
        }
    }">
        <input type="hidden" name="is_free" :value="isFree ? '1' : '0'">
        <input type="hidden" name="is_package_only" :value="isPackageOnly ? '1' : '0'">
        <input type="hidden" name="price" :value="priceValue">

        <div class="space-y-5">
            <div>
                <label for="price_display" class="block text-sm font-medium text-gray-300">قیمت ویدیو (تومان)</label>
                <div class="relative mt-1 w-full sm:max-w-[320px]">
                    <input type="text" id="price_display" x-model="priceDisplay" @input="onPriceInput" inputmode="numeric" :disabled="isFree || isPackageOnly"
                        placeholder="0"
                        class="mt-1 block w-full rounded-lg border border-gray-600 px-3 py-2 text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none transition-all duration-200"
                        :class="isFree || isPackageOnly
                            ? 'opacity-30 cursor-not-allowed bg-gray-600/30 text-gray-400 blur-[1px] select-none'
                            : 'bg-gray-700'">

                    <template x-if="isFree || isPackageOnly">
                        <div class="absolute inset-0 flex items-center justify-center z-10 rounded-lg pointer-events-none">
                            <div class="flex items-center justify-center w-9 h-9 rounded-full bg-gray-700/80 backdrop-blur-sm border border-gray-600/50 shadow-sm">
                                <svg x-show="isPackageOnly" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-label="قیمت برای ویدیوی فقط-پکیجی غیرفعال است" role="img">
                                    <title>قیمت برای ویدیوی فقط-پکیجی غیرفعال است</title>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <svg x-show="!isPackageOnly" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-label="قیمت برای ویدیوی رایگان غیرفعال است" role="img">
                                    <title>قیمت برای ویدیوی رایگان غیرفعال است</title>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                        </div>
                    </template>
                </div>
                @error('price') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-300">ویدیوی رایگان</p>
                    <p class="text-xs text-gray-400">کاربران بدون خرید نیز می‌توانند این ویدیو را کامل تماشا کنند.</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" :checked="isFree" @change="setFree($event.target.checked)" class="peer sr-only">
                    <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-300">ویدیوی فقط پکیج</p>
                    <p class="text-xs text-gray-400">فقط با دسترسی به پکیج قابل تماشاست و جداگانه قابل خرید نیست.</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" :checked="isPackageOnly" @change="setPackageOnly($event.target.checked)" class="peer sr-only">
                    <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-amber-500 peer-checked:after:translate-x-full"></div>
                </label>
            </div>

            <template x-if="isFree">
                <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 px-4 py-3">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-emerald-300">شما گزینه «ویدیوی رایگان» را فعال کرده‌اید؛ قیمت برای این ویدیو غیرفعال است.</p>
                    </div>
                </div>
            </template>

            <template x-if="isPackageOnly">
                <div class="rounded-lg bg-amber-500/10 border border-amber-500/20 px-4 py-3">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <p class="text-sm text-amber-300">گزینه «فقط پکیج» فعال است؛ این ویدیو جداگانه قابل خرید نیست و باید حداقل یک پکیج برای آن انتخاب کنید.</p>
                    </div>
                </div>
            </template>

            @error('is_free') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            @error('is_package_only') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
