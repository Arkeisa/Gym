<div id="user-order" class="content-section hidden">
    <h2 class="text-2xl font-extrabold text-gray-900 mb-8">سفارش‌های شما</h2>

    @if($userOrders->count() > 0)
    <div class="space-y-4">
        @foreach($userOrders as $order)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition" id="user-order-row-{{ $order->id }}">
            <div class="mb-4 border-b border-gray-100 pb-4">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                    <div>
                        <h3 class="font-extrabold text-gray-900 text-lg">سفارش #{{ $order->id }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::parse($order->created_at)->format('Y/m/d H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-500">{{ $order->items->count() }} محصول</span>
                        <span class="order-status-badge inline-block px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::statusBadgeClass($order->status) }}" data-order-id="{{ $order->id }}" data-status="{{ $order->status }}">
                            {{ \App\Models\Order::statusLabel($order->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="space-y-3 mb-4">
                @foreach($order->items as $item)
                @php
                    $origPrice = $item->original_price ?? $item->price;
                    $lineTotal = $item->price * $item->quantity;
                @endphp
                <div class="flex items-center gap-4">
                    @if(str_contains($item->image, 'food_img/'))
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="w-16 h-16 object-cover rounded-xl flex-shrink-0">
                    @else
                        <img src="{{ asset('food_img/' . $item->image) }}" alt="{{ $item->title }}" class="w-16 h-16 object-cover rounded-xl flex-shrink-0">
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-gray-900 text-sm truncate">{{ $item->title }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            قیمت واحد: {{ number_format($origPrice) }} تومان × {{ $item->quantity }}
                        </div>
                        @if(!empty($item->discount_percentage) && $item->original_price)
                        <div class="text-xs mt-0.5">
                            <span class="text-gray-400 line-through">{{ number_format($origPrice * $item->quantity) }} تومان</span>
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

            <div class="flex items-center gap-3">
                @php
                    $orderTime = \Carbon\Carbon::parse($order->created_at);
                    $canCancel = $orderTime->diffInMinutes(now()) <= 5 && in_array($order->status, ['pending', 'preparing']);
                @endphp
                @if($canCancel)
                    <form action="{{ url('dash/cancel-user-order', $order->id) }}" method="POST" onsubmit="return confirm('آیا از کنسل کردن سفارش مطمئن هستید؟')">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 bg-red-50 text-red-600 rounded-xl text-sm font-bold hover:bg-red-100 transition inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            کنسل
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <p class="text-gray-500 font-bold text-lg mb-4">شما هنوز سفارشی ثبت نکرده‌اید</p>
        <a href="/products" class="btn btn-primary">مشاهده محصولات</a>
    </div>
    @endif
</div>

<script>
(function() {
    const statusLabels = { pending: 'در انتظار تایید', preparing: 'در حال آماده سازی', delivering: 'در حال ارسال', canceled: 'کنسل شده', delivered: 'تحویل داده شده' };
    const colorMap = {
        pending: 'bg-yellow-100 text-yellow-700',
        preparing: 'bg-blue-100 text-blue-700',
        delivering: 'bg-green-100 text-green-700',
        canceled: 'bg-red-100 text-red-700',
        delivered: 'bg-emerald-100 text-emerald-700'
    };
    const terminalStatuses = ['canceled', 'delivered'];

    function pollStatuses() {
        document.querySelectorAll('.order-status-badge[data-order-id]').forEach(badge => {
            const status = badge.getAttribute('data-status');
            if (terminalStatuses.includes(status)) return;

            const orderId = badge.getAttribute('data-order-id');
            fetch('/dash/order-status-check/' + orderId, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success && data.status !== status) {
                    badge.setAttribute('data-status', data.status);
                    badge.className = 'order-status-badge inline-block px-3 py-1 rounded-full text-xs font-bold ' + (colorMap[data.status] || '');
                    badge.textContent = statusLabels[data.status] || data.status;

                    if (terminalStatuses.includes(data.status)) {
                        const row = badge.closest('[id^="user-order-row-"]');
                        if (row) {
                            const cancelBtn = row.querySelector('a[href*="cancel-user-order"]');
                            if (cancelBtn) cancelBtn.remove();
                        }
                    }
                }
            })
            .catch(() => {});
        });
    }

    let pollTimer = setInterval(pollStatuses, 15000);

    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            clearInterval(pollTimer);
        } else {
            pollStatuses();
            pollTimer = setInterval(pollStatuses, 15000);
        }
    });
})();
</script>
