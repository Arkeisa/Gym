@extends('gym.layouts.admin')

@section('title', 'مدیریت کاربران و دسترسی‌ها')

@section('header', 'مدیریت کاربران و دسترسی‌ها')

@section('content')
<div class="space-y-6" x-data="{ tab: {{ Illuminate\Support\Js::from($tab) }}, grantOpen: false, grantUserId: null, grantUserName: '', grantAccessType: 'package', grantSearch: '', grantSelectedIds: [], grantIsLifetime: false, grantReason: '', grantPackages: {{ Illuminate\Support\Js::from($packages->map(fn ($p) => ['id' => $p->id, 'name' => $p->name])->values()->all()) }}, grantVideos: {{ Illuminate\Support\Js::from($standaloneVideos->map(fn ($v) => ['id' => $v->id, 'title' => $v->title])->values()->all()) }}, openGrant(userId, userName) { this.grantUserId = userId; this.grantUserName = userName; this.grantAccessType = 'package'; this.grantSearch = ''; this.grantSelectedIds = []; this.grantIsLifetime = false; this.grantReason = ''; this.grantOpen = true; this.$nextTick(() => { if (this.$refs.grantSearchInput) this.$refs.grantSearchInput.focus(); }); }, closeGrant() { this.grantOpen = false; }, isGrantSelected(id) { return this.grantSelectedIds.includes(id); }, toggleGrantItem(id) { if (this.isGrantSelected(id)) { this.grantSelectedIds = this.grantSelectedIds.filter(x => x !== id); } else { this.grantSelectedIds.push(id); } }, switchGrantType(type) { if (this.grantAccessType === type) return; this.grantAccessType = type; this.grantSearch = ''; this.grantSelectedIds = []; }, get grantFilteredPackages() { const q = this.grantSearch.trim(); return this.grantPackages.filter(p => !q || p.name.includes(q)); }, get grantFilteredVideos() { const q = this.grantSearch.trim(); return this.grantVideos.filter(v => !q || v.title.includes(q)); }, purgeOpen: false, purgeUserId: null, purgeUserName: '', purgeUserEmail: '', purgeEmailInput: '', purgeSubmitting: false, purgeTriggerEl: null, get purgeEmailMatches() { return this.purgeUserId !== null && this.purgeEmailInput.trim() === this.purgeUserEmail; }, get purgeAction() { return '/admin/users/' + this.purgeUserId + '/purge'; }, openPurge(userId, userName, userEmail, triggerEl) { if (this.purgeOpen) return; this.purgeUserId = userId; this.purgeUserName = userName; this.purgeUserEmail = userEmail; this.purgeEmailInput = ''; this.purgeSubmitting = false; this.purgeTriggerEl = triggerEl || null; this.purgeOpen = true; this.$nextTick(() => { const f = this.$refs.purgeEmailInput; if (f) f.focus(); }); }, closePurge() { if (this.purgeSubmitting) return; this.purgeOpen = false; const t = this.purgeTriggerEl; this.purgeUserId = null; this.purgeUserName = ''; this.purgeUserEmail = ''; this.purgeEmailInput = ''; this.purgeTriggerEl = null; this.$nextTick(() => { if (t && typeof t.focus === 'function') t.focus(); }); }, onPurgeSubmit() { if (this.purgeSubmitting) return false; if (!this.purgeEmailMatches || this.purgeUserId === null) return false; this.purgeSubmitting = true; const btn = this.$refs.purgeConfirmButton; if (btn) { btn.disabled = true; btn.classList.add('opacity-60', 'cursor-not-allowed'); } return true; }, trapPurgeFocus($event) { if (!this.purgeOpen) return; const panel = this.$refs.purgePanel; if (!panel) return; const focusables = Array.prototype.slice.call(panel.querySelectorAll('button, input, [href], select, textarea, [tabindex]:not([tabindex=&quot;-1&quot;])')).filter(el => !el.disabled && el.offsetParent !== null); if (focusables.length === 0) return; const first = focusables[0]; const last = focusables[focusables.length - 1]; const active = document.activeElement; if ($event.shiftKey) { if (active === first) { $event.preventDefault(); last.focus(); } } else if (active === last) { $event.preventDefault(); first.focus(); } } }">
    <div>
        <h1 class="text-2xl font-bold text-white">مدیریت کاربران و دسترسی‌ها</h1>
        <p class="text-sm text-gray-400 mt-1">مدیریت کاربران، تعلیق حساب‌ها و اعطای دسترسی</p>
    </div>

    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-4">
            <p class="text-sm text-gray-400">کل کاربران</p>
            <p class="text-2xl font-bold text-white mt-1">{{ number_format(\App\Models\User::count()) }}</p>
        </div>
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-4">
            <p class="text-sm text-gray-400">کاربران معلق</p>
            <p class="text-2xl font-bold text-white mt-1">{{ number_format(\App\Models\User::where('status', 'blocked')->count()) }}</p>
        </div>
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-4">
            <p class="text-sm text-gray-400">اشتراک‌های فعال</p>
            <p class="text-2xl font-bold text-white mt-1">{{ number_format(\App\Models\Subscription::where('status', 'active')->count()) }}</p>
        </div>
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-4">
            <p class="text-sm text-gray-400">دسترسی‌های فعال</p>
            <p class="text-2xl font-bold text-white mt-1">{{ number_format(\App\Models\ManualAccessGrant::where('is_active', true)->count()) }}</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-gray-700">
        <button type="button" role="tab" id="tab-users" aria-controls="panel-users" :aria-selected="tab === 'users' ? 'true' : 'false'" @click="tab = 'users'" class="px-4 py-2.5 text-sm font-semibold rounded-t-lg transition" :class="tab === 'users' ? 'bg-gray-800 text-white border-b-2 border-red-500' : 'text-gray-400 hover:text-white'">کاربران</button>
        <button type="button" role="tab" id="tab-subscriptions" aria-controls="panel-subscriptions" :aria-selected="tab === 'subscriptions' ? 'true' : 'false'" @click="tab = 'subscriptions'" class="px-4 py-2.5 text-sm font-semibold rounded-t-lg transition" :class="tab === 'subscriptions' ? 'bg-gray-800 text-white border-b-2 border-red-500' : 'text-gray-400 hover:text-white'">اشتراک‌ها</button>
        <button type="button" role="tab" id="tab-grants" aria-controls="panel-grants" :aria-selected="tab === 'grants' ? 'true' : 'false'" @click="tab = 'grants'" class="px-4 py-2.5 text-sm font-semibold rounded-t-lg transition" :class="tab === 'grants' ? 'bg-gray-800 text-white border-b-2 border-red-500' : 'text-gray-400 hover:text-white'">دسترسی‌های اخیر</button>
    </div>

    {{-- ═══════════════════════ USERS TAB ═══════════════════════ --}}
    <div id="panel-users" role="tabpanel" aria-labelledby="tab-users" x-show="tab === 'users'" @if($tab !== 'users') x-cloak @endif class="space-y-6">
        {{-- Filters --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
            <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
                <input type="hidden" name="tab" value="users">
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">جستجو</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="نام، نام خانوادگی یا ایمیل..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">وضعیت</label>
                    <select name="status" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="">همه</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
                        <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>معلق</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">نقش</label>
                    <select name="role" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="">همه نقش‌ها</option>
                        <option value="super-admin" {{ request('role') === 'super-admin' ? 'selected' : '' }}>مدیر ارشد</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>مدیر</option>
                        <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>عضو</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">از تاریخ</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">تا تاریخ</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                </div>
                <div class="lg:col-span-6 flex items-end gap-2">
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                    <a href="{{ route('admin.subscriptions.index', ['tab' => 'users']) }}" class="rounded-lg bg-gray-700 text-gray-300 hover:bg-gray-600 px-4 py-2 text-sm font-semibold transition">پاک کردن</a>
                </div>
            </form>
        </div>

        @php
            $actorSuper = auth()->user()->isSuperAdmin();
        @endphp

        {{-- Admins Section --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="flex items-center gap-2 border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-bold text-white">مدیران سیستم</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-500/10 text-purple-400">{{ number_format($admins->count()) }} نفر</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">نقش</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">دسترسی</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ عضویت</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @if($admins->isNotEmpty())
                            @include('admin.subscriptions._user_rows', ['rows' => $admins])
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">مدیری یافت نشد.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ordinary Users Section --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="flex items-center gap-2 border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-bold text-white">کاربران</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-500/10 text-gray-300">{{ number_format($users->total()) }} نفر</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">نقش</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">دسترسی</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ عضویت</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @if($users->isNotEmpty())
                            @include('admin.subscriptions._user_rows', ['rows' => $users])
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">کاربری یافت نشد.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-700">
                {{ $users->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- ═══════════════════════ SUBSCRIPTIONS TAB ═══════════════════════ --}}
    <div id="panel-subscriptions" role="tabpanel" aria-labelledby="tab-subscriptions" x-show="tab === 'subscriptions'" @if($tab !== 'subscriptions') x-cloak @endif class="space-y-6">
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
            <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <input type="hidden" name="tab" value="subscriptions">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">جستجو</label>
                    <input type="text" name="sub_search" value="{{ request('sub_search') }}" placeholder="نام یا ایمیل..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">وضعیت</label>
                    <select name="sub_status" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="">همه</option>
                        <option value="active" {{ request('sub_status') === 'active' ? 'selected' : '' }}>فعال</option>
                        <option value="paused" {{ request('sub_status') === 'paused' ? 'selected' : '' }}>معلق</option>
                        <option value="canceled" {{ request('sub_status') === 'canceled' ? 'selected' : '' }}>لغو شده</option>
                        <option value="expired" {{ request('sub_status') === 'expired' ? 'selected' : '' }}>منقضی</option>
                        <option value="pending" {{ request('sub_status') === 'pending' ? 'selected' : '' }}>در انتظار</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">پکیج</label>
                    <select name="sub_package_id" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="">همه</option>
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}" {{ request('sub_package_id') == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">از تاریخ</label>
                    <input type="date" name="sub_date_from" value="{{ request('sub_date_from') }}" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                    <a href="{{ route('admin.subscriptions.index', ['tab' => 'subscriptions']) }}" class="rounded-lg bg-gray-700 text-gray-300 hover:bg-gray-600 px-4 py-2 text-sm font-semibold transition">پاک کردن</a>
                </div>
            </form>
        </div>

        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">پکیج</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ شروع</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ پایان</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($subscriptions as $index => $subscription)
                            @php
                                $subStatusClass = match($subscription->status) {
                                    'active' => 'bg-emerald-500/10 text-emerald-400',
                                    'paused' => 'bg-amber-500/10 text-amber-400',
                                    'canceled' => 'bg-red-500/10 text-red-400',
                                    'expired' => 'bg-gray-500/10 text-gray-400',
                                    default => 'bg-gray-500/10 text-gray-400',
                                };
                                $subStatusText = match($subscription->status) {
                                    'active' => 'فعال',
                                    'paused' => 'معلق',
                                    'canceled' => 'لغو شده',
                                    'expired' => 'منقضی',
                                    default => $subscription->status,
                                };
                            @endphp
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-gray-400">{{ $subscriptions->firstItem() + $index }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-700 text-xs font-medium text-gray-300">
                                            {{ mb_substr($subscription->user->name ?? 'ک', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-white">{{ $subscription->user->name ?? 'نامشخص' }}</p>
                                            <p class="text-xs text-gray-400" dir="ltr">{{ $subscription->user->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium text-white">{{ $subscription->package->name ?? 'نامشخص' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $subStatusClass }}">{{ $subStatusText }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-400 text-xs">{{ $subscription->starts_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->starts_at)->format('Y/m/d') : '—' }}</td>
                                <td class="px-6 py-4 text-gray-400 text-xs">{{ $subscription->ends_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->ends_at)->format('Y/m/d') : '—' }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        <a href="{{ route('admin.subscriptions.show', $subscription) }}" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="مشاهده">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">اشتراکی یافت نشد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-700">
                {{ $subscriptions->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- ═══════════════════════ GRANTS TAB ═══════════════════════ --}}
    <div id="panel-grants" role="tabpanel" aria-labelledby="tab-grants" x-show="tab === 'grants'" @if($tab !== 'grants') x-cloak @endif class="space-y-6">
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">دسترسی</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">اعطاشده توسط</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($recentGrants as $grant)
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-white">{{ $grant->user->name ?? 'نامشخص' }}</p>
                                    <p class="text-xs text-gray-400" dir="ltr">{{ $grant->user->email ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if($grant->package)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-violet-500/10 text-violet-400">پکیج: {{ $grant->package->name }}</span>
                                    @elseif($grant->video)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-cyan-500/10 text-cyan-400">ویدیو: {{ $grant->video->title }}</span>
                                    @else
                                        <span class="text-xs text-gray-500">نامشخص</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-300">{{ $grant->grantor->name ?? 'سیستم' }}</td>
                                <td class="px-6 py-4 text-gray-400 text-xs">
                                    {{ \Morilog\Jalali\Jalalian::fromCarbon($grant->created_at)->format('Y/m/d H:i') }}
                                    @if($grant->is_active)
                                        @if($grant->is_lifetime)
                                            <span class="text-cyan-400">(همیشگی)</span>
                                        @elseif($grant->ends_at)
                                            <span class="text-gray-500">تا {{ \Morilog\Jalali\Jalalian::fromCarbon($grant->ends_at)->format('Y/m/d') }}</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($grant->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">فعال</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/10 text-red-400">لغو شده</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        @if($grant->is_active)
                                            <form method="POST" action="{{ route('admin.manualAccess.destroy', $grant) }}" onsubmit="return confirm('آیا از لغو این دسترسی مطمئن هستید؟')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="لغو دسترسی">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">هیچ دسترسی اعطاشده‌ای ثبت نشده است.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Grant Access Modal --}}
    <div x-show="grantOpen" x-cloak x-transition @keydown.escape.window="closeGrant" class="fixed inset-0 z-[60] overflow-y-auto">
        <div class="fixed inset-0 bg-black/60" @click="closeGrant"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="w-full max-w-2xl rounded-xl bg-gray-800 border border-gray-700 shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-700 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">اعطای دسترسی به <span x-text="grantUserName"></span></h3>
                    <button type="button" @click="closeGrant" class="text-gray-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.manualAccess.store') }}" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="user_id" :value="grantUserId">
                    <input type="hidden" name="resource_type" :value="grantAccessType">

                    <div class="grid grid-cols-2 gap-1 rounded-lg bg-gray-900 p-1">
                        <button type="button" @click="switchGrantType('package')" :class="grantAccessType === 'package' ? 'bg-red-600 text-white shadow' : 'text-gray-300 hover:text-white'" class="rounded-md px-3 py-2 text-sm font-semibold transition">پکیج‌ها</button>
                        <button type="button" @click="switchGrantType('video')" :class="grantAccessType === 'video' ? 'bg-red-600 text-white shadow' : 'text-gray-300 hover:text-white'" class="rounded-md px-3 py-2 text-sm font-semibold transition">ویدیوهای فروش تکی</button>
                    </div>

                    <div>
                        <input type="text" x-model="grantSearch" x-ref="grantSearchInput" :placeholder="grantAccessType === 'package' ? 'جستجوی پکیج...' : 'جستجوی ویدیو...'" class="w-full rounded-lg border border-gray-600 bg-gray-900 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    </div>

                    <div class="max-h-64 overflow-y-auto rounded-lg border border-gray-700 divide-y divide-gray-700">
                        <template x-if="grantAccessType === 'package'">
                            <div>
                                <template x-for="pkg in grantFilteredPackages" :key="pkg.id">
                                    <label class="flex items-center gap-3 px-4 py-3 cursor-pointer hover:bg-gray-700/50 transition">
                                        <input type="checkbox" name="resource_ids[]" :value="pkg.id" :checked="isGrantSelected(pkg.id)" @change="toggleGrantItem(pkg.id)" class="rounded border-gray-600 bg-gray-900 text-red-500 focus:ring-red-500">
                                        <span class="text-sm text-white" x-text="pkg.name"></span>
                                    </label>
                                </template>
                                <p x-show="grantFilteredPackages.length === 0" class="px-4 py-6 text-center text-sm text-gray-500">پکیجی یافت نشد.</p>
                            </div>
                        </template>
                        <template x-if="grantAccessType === 'video'">
                            <div>
                                <template x-for="vid in grantFilteredVideos" :key="vid.id">
                                    <label class="flex items-center gap-3 px-4 py-3 cursor-pointer hover:bg-gray-700/50 transition">
                                        <input type="checkbox" name="resource_ids[]" :value="vid.id" :checked="isGrantSelected(vid.id)" @change="toggleGrantItem(vid.id)" class="rounded border-gray-600 bg-gray-900 text-red-500 focus:ring-red-500">
                                        <span class="text-sm text-white" x-text="vid.title"></span>
                                    </label>
                                </template>
                                <p x-show="grantFilteredVideos.length === 0" class="px-4 py-6 text-center text-sm text-gray-500">ویدیویی یافت نشد.</p>
                            </div>
                        </template>
                    </div>

                    <p class="text-sm text-gray-300" x-show="grantSelectedIds.length > 0">
                        <span class="font-bold text-white" x-text="grantSelectedIds.length"></span>
                        <span x-text="grantAccessType === 'package' ? ' پکیج انتخاب شده' : ' ویدیو انتخاب شده'"></span>
                    </p>
                    @error('resource_ids')<p class="text-xs text-red-400">{{ $message }}</p>@enderror

                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 text-sm text-gray-300 cursor-pointer">
                            <input type="checkbox" x-model="grantIsLifetime" class="rounded border-gray-600 bg-gray-900 text-red-500 focus:ring-red-500" @change="if(grantIsLifetime){ $el.closest('form').querySelector('[name=starts_at]').value=''; $el.closest('form').querySelector('[name=ends_at]').value=''; }">
                            <input type="hidden" name="is_lifetime" :value="grantIsLifetime ? '1' : '0'">
                            دسترسی همیشگی
                        </label>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2" :class="grantIsLifetime ? 'opacity-50 pointer-events-none' : ''">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">تاریخ شروع</label>
                            <input type="date" name="starts_at" value="{{ now()->toDateString() }}" class="w-full rounded-lg border border-gray-600 bg-gray-900 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('starts_at')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">تاریخ پایان</label>
                            <input type="date" name="ends_at" class="w-full rounded-lg border border-gray-600 bg-gray-900 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('ends_at')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">دلیل</label>
                        <textarea name="reason" rows="2" placeholder="دلیل اعطای دسترسی (اختیاری)..." class="w-full rounded-lg border border-gray-600 bg-gray-900 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500"></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="closeGrant" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">انصراف</button>
                        <button type="submit" :disabled="grantSelectedIds.length === 0" :class="grantSelectedIds.length > 0 ? 'bg-red-600 hover:bg-red-500' : 'bg-gray-700 text-gray-400 cursor-not-allowed'" class="rounded-lg px-4 py-2 text-sm font-semibold text-white transition">اعطای دسترسی <span x-show="grantSelectedIds.length > 0" x-text="'(' + grantSelectedIds.length + ')'"></span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Purge User Confirmation Modal --}}
    <div x-show="purgeOpen" x-cloak x-transition x-effect="purgeOpen ? (document.body.style.overflow = 'hidden') : (document.body.style.overflow = '')" @keydown.escape.window="purgeOpen && closePurge()" class="fixed inset-0 z-[70] overflow-y-auto" role="dialog" aria-modal="true" :aria-label="'حذف کامل کاربر ' + (purgeUserName || '')">
        <div class="fixed inset-0 bg-black/70" @click="closePurge()"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div x-ref="purgePanel" @keydown.tab="trapPurgeFocus($event)" class="w-full max-w-md rounded-xl bg-gray-800 border border-gray-700 shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-700 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">حذف کامل کاربر</h3>
                    <button type="button" @click="closePurge()" :disabled="purgeSubmitting" class="text-gray-400 hover:text-white transition" aria-label="بستن">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="rounded-lg bg-red-500/10 border border-red-500/30 p-4">
                        <p class="text-sm text-red-200 leading-6">این عملیات غیرقابل بازگشت است و تمام اطلاعات این کاربر، پروفایل، دسترسی‌ها، سفارش‌ها و سابقه فعالیت او را حذف می‌کند.</p>
                    </div>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-gray-400">نام</span>
                            <span class="text-white font-semibold truncate" x-text="purgeUserName"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-gray-400">شناسه کاربر</span>
                            <span class="text-white font-semibold" dir="ltr" x-text="'#' + purgeUserId"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-gray-400">ایمیل</span>
                            <span class="text-cyan-300 font-semibold truncate" dir="ltr" x-text="purgeUserEmail"></span>
                        </div>
                    </div>
                    <form method="POST" :action="purgeAction" @submit="onPurgeSubmit()" class="space-y-4">
                        @csrf
                        @method('DELETE')
                        <div>
                            <label for="purge-confirmation-email" class="block text-sm font-medium text-gray-300 mb-1">برای تأیید، ایمیل کاربر را وارد کنید.</label>
                            <input id="purge-confirmation-email" name="confirmation_email" x-ref="purgeEmailInput" type="text" x-model="purgeEmailInput" autocomplete="off" placeholder="email@example.com" dir="ltr" class="w-full rounded-lg border border-gray-600 bg-gray-900 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" x-ref="purgeCancelButton" @click="closePurge()" :disabled="purgeSubmitting" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">انصراف</button>
                            <button type="submit" x-ref="purgeConfirmButton" :disabled="!purgeEmailMatches || purgeSubmitting" :class="purgeEmailMatches && !purgeSubmitting ? 'bg-red-600 hover:bg-red-500 shadow-lg shadow-red-900/40' : 'bg-gray-700 text-gray-400 cursor-not-allowed'" class="rounded-lg px-4 py-2 text-sm font-bold text-white transition" x-text="purgeSubmitting ? 'در حال حذف...' : 'حذف دائمی کاربر'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
