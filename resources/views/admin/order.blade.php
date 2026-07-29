<div id="orders-section" class="content-section hidden">
    <div class="flex flex-wrap items-center justify-between mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">مدیریت سفارش‌ها</h2>
        <input type="text" id="orderSearchInput" class="form-control w-64 text-sm" placeholder="جستجوی سفارش..." oninput="filterOrders()">
    </div>

    <div class="overflow-x-auto">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="orders-grid">
            @forelse ($orders as $order)
            <div class="order-card bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition{{ in_array($order->id, $unseenOrderIds ?? []) ? ' order-unseen' : '' }}" data-order-id="{{ $order->id }}">
                <div class="mb-4 border-b border-gray-100 pb-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900">سفارش #{{ $order->id }}@if(in_array($order->id, $unseenOrderIds ?? []))<span class="order-new-badge mr-2 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-500 text-white" data-order-id="{{ $order->id }}">جدید</span>@endif</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="order-date" data-timestamp="{{ $order->created_at }}"></span>
                                <span class="order-time mx-1" data-timestamp="{{ $order->created_at }}"></span>
                            </p>
                        </div>
                        <span class="order-status-badge {{ \App\Models\Order::statusBadgeClass($order->status) }} px-3 py-1 rounded-full text-xs font-bold" data-order-id="{{ $order->id }}" data-status="{{ $order->status }}">
                            {{ \App\Models\Order::statusLabel($order->status) }}
                        </span>
                    </div>
                </div>

                <div class="space-y-3 mb-4">
                    @foreach($order->items as $item)
                    @php
                        $origPrice = $item->original_price ?? $item->price;
                        $lineSubtotal = $origPrice * $item->quantity;
                        $lineTotal = $item->price * $item->quantity;
                    @endphp
                    <div class="flex items-center gap-4">
                        <img src="{{ str_contains($item->image, 'food_img/') ? asset($item->image) : asset('food_img/' . $item->image) }}" alt="{{ $item->title }}" class="w-14 h-14 object-cover rounded-xl flex-shrink-0" onerror="this.src='/images/thumb-fallback.png'">
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-gray-900 text-sm truncate">{{ $item->title }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                قیمت واحد: {{ number_format($origPrice) }} تومان × {{ $item->quantity }}
                            </div>
                            @if(!empty($item->discount_percentage) && $item->original_price)
                            <div class="text-xs mt-0.5">
                                <span class="text-gray-400 line-through">{{ number_format($lineSubtotal) }} تومان</span>
                                <span class="text-red-500 mr-1">(تخفیف {{ $item->discount_percentage }}٪)</span>
                            </div>
                            @endif
                            <div class="text-xs font-bold text-red-600 mt-0.5">
                                جمع ردیف: {{ number_format($lineTotal) }} تومان
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="bg-gray-50 rounded-xl p-4 mb-4 text-sm space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-gray-500">مشتری:</span>
                        <span class="font-bold text-gray-900">{{ $order->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">ایمیل:</span>
                        <span class="font-bold text-gray-900 text-xs">{{ $order->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تلفن:</span>
                        <span class="font-bold text-gray-900" dir="ltr">{{ $order->phone }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">آدرس:</span>
                        <span class="font-bold text-gray-900 text-xs text-left max-w-[60%]">{{ $order->address }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تعداد اقلام:</span>
                        <span class="font-bold text-gray-900">{{ $order->items->sum('quantity') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-200 pt-2">
                        <span class="text-gray-500">جمع سفارش:</span>
                        <span class="font-bold text-gray-900">{{ number_format($order->subtotal) }} تومان</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between text-red-600">
                        <span class="font-bold">مبلغ تخفیف:</span>
                        <span class="font-bold">-{{ number_format($order->discount_amount) }} تومان</span>
                    </div>
                    @endif
                    @if($order->delivery_cost > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">هزینه ارسال:</span>
                        <span class="font-bold text-gray-900">{{ number_format($order->delivery_cost) }} تومان</span>
                    </div>
                    @endif
                    <div class="flex justify-between border-t border-gray-200 pt-2">
                        <span class="text-gray-500 font-bold">مبلغ نهایی:</span>
                        <span class="font-extrabold text-red-600 text-base">{{ number_format($order->final_total) }} تومان</span>
                    </div>
                </div>

                <div class="flex gap-2 order-actions" id="order-status-actions-{{ $order->id }}" role="group" aria-label="تغییر وضعیت سفارش">
                    @php
                        $transitions = \App\Models\Order::VALID_TRANSITIONS[$order->status] ?? [];
                        $buttonStyles = [
                            'preparing'  => 'bg-blue-50 text-blue-600 hover:bg-blue-100 focus:ring-blue-300',
                            'delivering' => 'bg-green-50 text-green-600 hover:bg-green-100 focus:ring-green-300',
                            'canceled'   => 'bg-red-50 text-red-600 hover:bg-red-100 focus:ring-red-300',
                            'delivered'  => 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 focus:ring-emerald-300',
                        ];
                        $buttonLabels = [
                            'preparing'  => 'آماده سازی',
                            'delivering' => 'ارسال',
                            'canceled'   => 'کنسل',
                            'delivered'  => 'تحویل داده شده',
                        ];
                        $canDelete = \App\Models\Order::DELETABLE_STATUSES;
                    @endphp
                    @foreach($transitions as $t)
                    <button type="button" data-action="status" data-target-status="{{ $t }}" data-order-id="{{ $order->id }}" data-csrf="{{ csrf_token() }}" aria-label="تغییر وضعیت به {{ \App\Models\Order::statusLabel($t) }}" class="flex-1 px-3 py-2.5 {{ $buttonStyles[$t] ?? '' }} rounded-xl text-xs font-bold transition text-center focus:outline-none focus:ring-2">{{ $buttonLabels[$t] ?? $t }}</button>
                    @endforeach
                    @if(in_array($order->status, $canDelete))
                    <button type="button" data-action="delete" data-order-id="{{ $order->id }}" data-csrf="{{ csrf_token() }}" aria-label="حذف سفارش {{ $order->id }}" class="px-3 py-2.5 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition text-center focus:outline-none focus:ring-2 focus:ring-red-300">
                        <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-16 bg-white rounded-2xl border border-gray-100">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-gray-500 font-bold text-lg">هیچ سفارشی یافت نشد</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script>
(function() {
    var _pendingOrders = {};

    function filterOrders() {
        var input = document.getElementById('orderSearchInput');
        if (!input) return;
        var filter = input.value.toLowerCase();
        document.querySelectorAll('.order-card').forEach(function(card) {
            card.style.display = card.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
    }
    window.filterOrders = filterOrders;

    function buildOrderActions(orderId, status, allowedTransitions, canDelete) {
        var actionsDiv = document.getElementById('order-status-actions-' + orderId);
        if (!actionsDiv) return;

        var csrfToken = (actionsDiv.querySelector('[data-csrf]')?.getAttribute('data-csrf') || document.querySelector('meta[name="csrf-token"]').content);

        var buttonStyles = {
            preparing: 'bg-blue-50 text-blue-600 hover:bg-blue-100 focus:ring-blue-300',
            delivering: 'bg-green-50 text-green-600 hover:bg-green-100 focus:ring-green-300',
            canceled: 'bg-red-50 text-red-600 hover:bg-red-100 focus:ring-red-300',
            delivered: 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 focus:ring-emerald-300'
        };
        var buttonLabels = {
            preparing: '\u0622\u0645\u0627\u062f\u0647 \u0633\u0627\u0632\u06cc',
            delivering: '\u0627\u0631\u0633\u0627\u0644',
            canceled: '\u06a9\u0646\u0633\u0644',
            delivered: '\u062a\u062d\u0648\u06cc\u0644 \u062f\u0627\u062f\u0647 \u0634\u062f\u0647'
        };
        var ariaLabels = {
            preparing: '\u062a\u063a\u06cc\u06cc\u0631 \u0648\u0636\u0639\u06cc\u062a \u0628\u0647 \u062f\u0631 \u062d\u0627\u0644 \u0622\u0645\u0627\u062f\u0647\u200c\u0633\u0627\u0632\u06cc',
            delivering: '\u062a\u063a\u06cc\u06cc\u0631 \u0648\u0636\u0639\u06cc\u062a \u0628\u0647 \u062f\u0631 \u062d\u0627\u0644 \u0627\u0631\u0633\u0627\u0644',
            canceled: '\u06a9\u0646\u0633\u0644 \u06a9\u0631\u062f\u0646 \u0633\u0641\u0627\u0631\u0634',
            delivered: '\u062a\u062d\u0648\u06cc\u0644 \u062f\u0627\u062f\u0647 \u0634\u062f\u0646 \u0633\u0641\u0627\u0631\u0634'
        };

        var html = '';
        if (allowedTransitions && allowedTransitions.length > 0) {
            allowedTransitions.forEach(function(t) {
                html += '<button type="button" data-action="status" data-target-status="' + t.status + '" data-order-id="' + orderId + '" data-csrf="' + csrfToken + '" aria-label="' + (ariaLabels[t.status] || t.label) + '" class="flex-1 px-3 py-2.5 ' + (buttonStyles[t.status] || '') + ' rounded-xl text-xs font-bold transition text-center focus:outline-none focus:ring-2">' + (buttonLabels[t.status] || t.label) + '</button>';
            });
        } else {
            var statusLabelsMap = { pending: '\u062f\u0631 \u0627\u0646\u062a\u0638\u0627\u0631 \u062a\u0627\u06cc\u06cc\u062f', preparing: '\u062f\u0631 \u062d\u0627\u0644 \u0622\u0645\u0627\u062f\u0647\u200c\u0633\u0627\u0632\u06cc', delivering: '\u062f\u0631 \u062d\u0627\u0644 \u0627\u0631\u0633\u0627\u0644', canceled: '\u06a9\u0646\u0633\u0644 \u0634\u062f\u0647', delivered: '\u062a\u062d\u0648\u06cc\u0644 \u062f\u0627\u062f\u0647 \u0634\u062f\u0647'};
            html += '<span class="flex-1 px-3 py-2.5 bg-gray-50 text-gray-500 rounded-xl text-xs font-bold text-center">' + (statusLabelsMap[status] || status) + '</span>';
        }

        if (canDelete) {
            html += '<button type="button" data-action="delete" data-order-id="' + orderId + '" data-csrf="' + csrfToken + '" aria-label="\u062d\u0630\u0641 \u0633\u0641\u0627\u0631\u0634" class="px-3 py-2.5 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition text-center focus:outline-none focus:ring-2 focus:ring-red-300"><svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>';
        }

        actionsDiv.innerHTML = html;
    }

    document.addEventListener('click', function(e) {
        var btn = e.target.closest('[data-action]');
        if (!btn) return;

        var action = btn.getAttribute('data-action');
        var orderId = btn.getAttribute('data-order-id');

        if (action === 'status') {
            e.preventDefault();
            var targetStatus = btn.getAttribute('data-target-status');
            var csrfToken = btn.getAttribute('data-csrf') || document.querySelector('meta[name="csrf-token"]')?.content;

            if (_pendingOrders[orderId]) return;

            var statusLabelsConfirm = { preparing: '\u0622\u0645\u0627\u062f\u0647 \u0633\u0627\u0632\u06cc', delivering: '\u0627\u0631\u0633\u0627\u0644', canceled: '\u06a9\u0646\u0633\u0644' };
            var msg = targetStatus === 'canceled' ? '\u0622\u06cc\u0627 \u0627\u0632 \u06a9\u0646\u0633\u0644 \u06a9\u0631\u062f\u0646 \u0633\u0641\u0627\u0631\u0634 \u0645\u0637\u0645\u0626\u0646 \u0647\u0633\u062a\u06cc\u062f\u061f' : '\u0622\u06cc\u0627 \u0627\u0632 \u062a\u063a\u06cc\u06cc\u0631 \u0648\u0636\u0639\u06cc\u062a \u0633\u0641\u0627\u0631\u0634 \u0645\u0637\u0645\u0626\u0646 \u0647\u0633\u062a\u06cc\u062f\u061f';
            if (!confirm(msg)) return;

            _pendingOrders[orderId] = true;
            var card = btn.closest('.order-card');
            var actionsDiv = card.querySelector('.order-actions');
            var allBtns = actionsDiv.querySelectorAll('button');
            allBtns.forEach(function(b) { b.disabled = true; b.style.opacity = '0.5'; });

            fetch('/dash/order-status/' + orderId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: targetStatus })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                delete _pendingOrders[orderId];
                if (data.success) {
                    var badge = card.querySelector('.order-status-badge');
                    if (badge) {
                        badge.className = 'order-status-badge ' + (data.order.status_badge_class || '') + ' px-3 py-1 rounded-full text-xs font-bold';
                        badge.textContent = data.order.status_label;
                    }
                    buildOrderActions(orderId, data.order.status, data.order.allowed_transitions, data.order.can_delete);
                    if (typeof Alpine !== 'undefined' && Alpine.store('orderAlerts')) {
                        Alpine.store('orderAlerts').markReviewed(orderId);
                    }
                    if (typeof notify !== 'undefined') {
                        notify('success', data.message || '\u0648\u0636\u0639\u06cc\u062a \u0633\u0641\u0627\u0631\u0634 \u0628\u0631\u0648\u0632\u0631\u0633\u0627\u0646\u06cc \u0634\u062f');
                    }
                } else {
                    allBtns.forEach(function(b) { b.disabled = false; b.style.opacity = '1'; });
                    if (typeof notify !== 'undefined') {
                        notify('error', data.message || '\u062e\u0637\u0627 \u062f\u0631 \u0628\u0631\u0648\u0632\u0631\u0633\u0627\u0646\u06cc \u0648\u0636\u0639\u06cc\u062a');
                    }
                }
            })
            .catch(function() {
                delete _pendingOrders[orderId];
                allBtns.forEach(function(b) { b.disabled = false; b.style.opacity = '1'; });
                if (typeof notify !== 'undefined') {
                    notify('error', '\u062e\u0637\u0627 \u062f\u0631 \u0627\u0631\u062a\u0628\u0627\u0637 \u0628\u0627 \u0633\u0631\u0648\u0631');
                }
            });
        } else if (action === 'delete') {
            e.preventDefault();
            var csrfToken = btn.getAttribute('data-csrf') || document.querySelector('meta[name="csrf-token"]')?.content;

            if (_pendingOrders[orderId]) return;

            var deleteMsg = '\u0622\u06cc\u0627 \u0627\u0632 \u062d\u0630\u0641 \u0627\u06cc\u0646 \u0633\u0641\u0627\u0631\u0634 \u0645\u0637\u0645\u0626\u0646 \u0647\u0633\u062a\u06cc\u062f\u061f';
            if (!confirm(deleteMsg)) return;

            _pendingOrders[orderId] = true;
            var card = btn.closest('.order-card');
            var actionsDiv = card.querySelector('.order-actions');
            var allBtns = actionsDiv.querySelectorAll('button');
            allBtns.forEach(function(b) { b.disabled = true; b.style.opacity = '0.5'; });

            fetch('/dash/delete-order/' + orderId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                delete _pendingOrders[orderId];
                if (data.success) {
                    card.style.transition = 'opacity 0.3s, transform 0.3s';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    setTimeout(function() { card.remove(); }, 300);
                    if (typeof notify !== 'undefined') {
                        notify('success', data.message || '\u0633\u0641\u0627\u0631\u0634 \u0628\u0627 \u0645\u0648\u0641\u0642\u06cc\u062a \u062d\u0630\u0641 \u0634\u062f');
                    }
                } else {
                    allBtns.forEach(function(b) { b.disabled = false; b.style.opacity = '1'; });
                    if (typeof notify !== 'undefined') {
                        notify('error', data.message || '\u062e\u0637\u0627 \u062f\u0631 \u062d\u0630\u0641 \u0633\u0641\u0627\u0631\u0634');
                    }
                }
            })
            .catch(function() {
                delete _pendingOrders[orderId];
                allBtns.forEach(function(b) { b.disabled = false; b.style.opacity = '1'; });
                if (typeof notify !== 'undefined') {
                    notify('error', '\u062e\u0637\u0627 \u062f\u0631 \u0627\u0631\u062a\u0628\u0627\u0637 \u0628\u0627 \u0633\u0631\u0648\u0631');
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.order-date').forEach(function(element) {
            var date = new Date(element.getAttribute('data-timestamp'));
            element.textContent = new Intl.DateTimeFormat('fa-IR', { year: 'numeric', month: 'numeric', day: 'numeric', timeZone: 'Asia/Tehran' }).format(date);
        });
        document.querySelectorAll('.order-time').forEach(function(element) {
            var date = new Date(element.getAttribute('data-timestamp'));
            element.textContent = new Intl.DateTimeFormat('fa-IR', { hour: 'numeric', minute: 'numeric', hour12: false, timeZone: 'Asia/Tehran' }).format(date);
        });
    });
})();
</script>
