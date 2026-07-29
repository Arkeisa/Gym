<aside id="logo-sidebar" class="admin-sidebar">
    <div class="h-full flex flex-col py-24 px-2">
        <ul class="space-y-1 flex-1">
            @if(Auth::check() && Auth::user()->isAdmin())
            <li>
                <a href="#" class="sidebar-item nav-link" data-target="user-list">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span class="sidebar-label">User Management</span>
                    <span class="sidebar-tooltip">User Management</span>
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-item nav-link" data-target="orders-section"
                   :aria-label="$store.orderAlerts.count > 0 ? 'Orders, ' + window._toPersianNum($store.orderAlerts.count) + ' new' : 'Orders'"
                >
                    <div class="relative flex-shrink-0">
                        <svg class="sidebar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span x-show="$store.orderAlerts.count > 0" x-cloak
                              x-text="$store.orderAlerts.count > 9 ? '۹+' : window._toPersianNum($store.orderAlerts.count)"
                              class="absolute -top-1.5 -left-1.5 min-w-[16px] h-4 px-0.5 flex items-center justify-center bg-red-500 text-white text-[9px] font-bold rounded-full leading-none"
                              aria-hidden="true"></span>
                    </div>
                    <span class="sidebar-label">Orders</span>
                    <span class="sidebar-tooltip">Orders</span>
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-item nav-link" data-target="discount-section">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span class="sidebar-label">Discounts</span>
                    <span class="sidebar-tooltip">Discounts</span>
                </a>
            </li>
            @endif

            @if (Auth::check() && Auth::user()->isMember())
            <li>
                <a href="#" class="sidebar-item nav-link" data-target="user-order">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span class="sidebar-label">My Orders</span>
                    <span class="sidebar-tooltip">My Orders</span>
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-item nav-link" data-target="user-info">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="sidebar-label">My Profile</span>
                    <span class="sidebar-tooltip">My Profile</span>
                </a>
            </li>
            @endif
        </ul>

        <ul class="space-y-1 border-t border-gray-100 pt-2 mt-2">
            <li>
                <a href="/" class="sidebar-item">
                    <svg class="sidebar-icon text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="sidebar-label">Home</span>
                    <span class="sidebar-tooltip">Home</span>
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="sidebar-item sidebar-logout">
                        <svg class="sidebar-icon text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="sidebar-label">Logout</span>
                        <span class="sidebar-tooltip">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>
