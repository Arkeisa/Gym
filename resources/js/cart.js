/**
 * Shopping Cart — loads cart items via AJAX, renders cart UI,
 * handles quantity changes, discount codes, and order confirmation.
 */
(function () {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    var appliedDiscount = null;
    var cartSubtotal = 0;
    var currentCartItems = [];

    async function loadCart() {
        try {
            var res = await fetch('/get-cart-items', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            });
            var data = await res.json();
            currentCartItems = data.items || [];
            renderCart(currentCartItems);
        } catch (e) {
            document.getElementById('cart-content').innerHTML =
                '<div class="text-center py-16"><p class="text-red-500">خطا در بارگذاری سبد خرید</p></div>';
        }
    }

    function renderCart(items) {
        var container = document.getElementById('cart-content');
        if (!items.length) {
            container.innerHTML =
                '<div class="text-center py-16 bg-white rounded-2xl border border-gray-100">' +
                '<svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>' +
                '<p class="text-gray-500 text-xl mb-4">سبد خرید شما خالی است</p>' +
                '<a href="/products" class="btn btn-primary">مشاهده محصولات</a>' +
                '</div>';
            return;
        }

        var total = 0;
        var itemsHtml = '';
        items.forEach(function (item) {
            var img = item.image
                ? (item.image.startsWith('food_img/') ? '/' + item.image : '/food_img/' + item.image)
                : '/images/thumb-fallback.png';
            var itemTotal = item.price * item.quantity;
            total += itemTotal;
            itemsHtml +=
                '<div class="bg-white rounded-2xl border border-gray-100 p-4 md:p-6 flex flex-col md:flex-row items-center gap-4 cart-item-card">' +
                '<img src="' + img + '" alt="' + item.title + '" class="w-24 h-24 object-cover rounded-xl" onerror="this.src=\'/images/thumb-fallback.png\'">' +
                '<div class="flex-1 text-center md:text-right">' +
                '<h3 class="font-bold text-gray-900 text-lg">' + item.title + '</h3>' +
                '<p class="text-amber-600 font-bold mt-1">' + Number(item.price).toLocaleString('fa-IR') + ' تومان</p>' +
                '</div>' +
                '<div class="flex items-center gap-3">' +
                '<button onclick="cartChangeQty(' + item.id + ', -1)" class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center hover:bg-gray-200 transition text-lg font-bold" aria-label="کاهش تعداد ' + item.title + '">−</button>' +
                '<span class="w-8 text-center font-bold text-lg" aria-live="polite">' + item.quantity + '</span>' +
                '<button onclick="cartChangeQty(' + item.id + ', 1)" class="w-9 h-9 bg-amber-500 text-white rounded-lg flex items-center justify-center hover:bg-amber-600 transition text-lg font-bold" aria-label="افزایش تعداد ' + item.title + '">+</button>' +
                '</div>' +
                '<div class="text-center md:text-left min-w-[120px]">' +
                '<span class="text-gray-900 font-extrabold">' + Number(itemTotal).toLocaleString('fa-IR') + ' تومان</span>' +
                '</div>' +
                '<button onclick="cartRemoveItem(' + item.id + ')" class="text-red-400 hover:text-red-600 transition p-2" aria-label="حذف ' + item.title + ' از سبد خرید">' +
                '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' +
                '</button>' +
                '</div>';
        });

        cartSubtotal = total;
        var discountAmount = appliedDiscount ? (total * appliedDiscount.percentage / 100) : 0;
        var finalTotal = total - discountAmount;

        container.innerHTML =
            '<div class="space-y-4 mb-8">' + itemsHtml + '</div>' +
            '<div class="bg-white rounded-2xl border border-gray-100 p-6">' +
            '<form action="/confirm-order" method="POST" id="checkout-form">' +
            '<input type="hidden" name="_token" value="' + csrfToken + '">' +
            '<input type="hidden" name="discount_code" id="discount_code_input" value="' + (appliedDiscount ? appliedDiscount.code : '') + '">' +
            '<div class="mb-5">' +
            '<label class="block text-gray-700 text-sm font-bold mb-2">آدرس تحویل</label>' +
            '<textarea name="address" required minlength="10" rows="3" class="form-control w-full resize-none" placeholder="آدرس کامل خود را وارد کنید (حداقل ۱۰ کاراکتر)"></textarea>' +
            '</div>' +
            '<div class="mb-5">' +
            '<label class="block text-gray-700 text-sm font-bold mb-2">کد تخفیف</label>' +
            '<div class="flex gap-2">' +
            '<input type="text" id="discount-input" class="form-control flex-1" placeholder="کد تخفیف را وارد کنید" style="text-transform: uppercase;"' + (appliedDiscount ? ' value="' + appliedDiscount.code + '"' : '') + '>' +
            '<button type="button" onclick="cartApplyDiscount()" class="btn btn-primary btn-sm whitespace-nowrap">اعمال کد</button>' +
            '</div>' +
            '<div id="discount-message" class="mt-2 text-sm"></div>' +
            (appliedDiscount
                ? '<div class="mt-2 flex items-center gap-2 text-green-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span class="text-sm font-bold">تخفیف ' + appliedDiscount.percentage + '% اعمال شد</span><button type="button" onclick="cartRemoveDiscount()" class="text-red-500 text-xs mr-2">حذف</button></div>'
                : '') +
            '</div>' +
            '<div class="border-t border-gray-100 pt-4 space-y-2">' +
            '<div class="flex justify-between text-sm text-gray-500">' +
            '<span>جمع سبد خرید:</span>' +
            '<span id="cart-subtotal">' + Number(total).toLocaleString('fa-IR') + ' تومان</span>' +
            '</div>' +
            (appliedDiscount
                ? '<div class="flex justify-between text-sm text-green-600"><span>تخفیف (' + appliedDiscount.percentage + '%):</span><span id="discount-amount">-' + Number(discountAmount).toLocaleString('fa-IR') + ' تومان</span></div>'
                : '') +
            '<div class="flex justify-between items-center border-t border-gray-100 pt-3">' +
            '<span class="text-lg font-bold text-gray-900">مبلغ قابل پرداخت:</span>' +
            '<span id="cart-total" class="text-2xl font-extrabold text-amber-600">' + Number(finalTotal).toLocaleString('fa-IR') + ' تومان</span>' +
            '</div>' +
            '</div>' +
            '<button type="submit" class="btn btn-primary btn-lg w-full mt-5">ثبت سفارش</button>' +
            '</form>' +
            '</div>';
    }

    window.cartApplyDiscount = async function () {
        var code = document.getElementById('discount-input').value.trim();
        if (!code) {
            notify('warning', 'کد تخفیف وارد نشده است.');
            return;
        }
        try {
            var res = await fetch('/validate-discount', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ code: code })
            });
            var data = await res.json();
            if (data.success) {
                appliedDiscount = data.discount;
                document.getElementById('discount_code_input').value = data.discount.code;
                notify('success', data.message);
                loadCart();
            } else {
                notify('error', data.message);
            }
        } catch (e) {
            notify('error', 'خطا در بررسی کد تخفیف');
        }
    };

    window.cartRemoveDiscount = function () {
        appliedDiscount = null;
        document.getElementById('discount_code_input').value = '';
        var input = document.getElementById('discount-input');
        if (input) input.value = '';
        notify('info', 'کد تخفیف حذف شد.');
        loadCart();
    };

    window.cartChangeQty = async function (id, delta) {
        var item = currentCartItems.find(function (i) { return i.id === id; });
        if (!item) return;
        var newQty = item.quantity + delta;
        if (newQty <= 0) {
            await fetch('/remove-cart/' + id, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
        } else {
            await fetch('/update-cart/' + id, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ quantity: newQty })
            });
        }
        loadCart();
    };

    window.cartRemoveItem = async function (id) {
        await fetch('/remove-cart/' + id, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        });
        loadCart();
    };

    loadCart();
})();
