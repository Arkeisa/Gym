@foreach($rows as $user)
    @php
        $isSelf = $user->id === auth()->id();
        $userRoleSlugs = $user->roles->pluck('slug');
        $targetIsAdmin = $userRoleSlugs->intersect(['super-admin', 'admin'])->isNotEmpty();
        $canManageStatus = !$isSelf && (!$targetIsAdmin || $actorSuper);
        $primaryRole = $user->roles->first();
        $roleSlug = $primaryRole ? $primaryRole->slug : 'member';
        $roleName = $primaryRole ? $primaryRole->name : 'عضو';
        $pkgNames = collect()
            ->merge($user->subscriptions->pluck('package.name'))
            ->merge($user->manualGrants->pluck('package.name'))
            ->filter()
            ->unique()
            ->values();
    @endphp
    <tr class="hover:bg-gray-700/50 transition">
        <td class="px-6 py-4">
            <div class="flex items-center gap-3">
                @if($user->profile_photo_url)
                    <img src="{{ $user->profile_photo_url }}" alt="" class="h-9 w-9 shrink-0 rounded-full object-cover">
                @else
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-700 text-sm font-medium text-gray-300">
                        {{ mb_substr($user->name, 0, 1) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="font-medium text-white truncate">{{ $user->display_name }}</p>
                    <p class="text-xs text-gray-400 truncate" dir="ltr">{{ $user->email }}</p>
                </div>
            </div>
        </td>
        <td class="px-6 py-4">
            @php
                $roleBadge = match($roleSlug) {
                    'super-admin' => 'bg-purple-500/10 text-purple-400',
                    'admin' => 'bg-blue-500/10 text-blue-400',
                    default => 'bg-gray-500/10 text-gray-400',
                };
            @endphp
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $roleBadge }}">{{ $roleName }}</span>
        </td>
        <td class="px-6 py-4">
            @if($user->status === 'blocked')
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/10 text-red-400">معلق</span>
            @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">فعال</span>
            @endif
        </td>
        <td class="px-6 py-4">
            <div class="flex flex-wrap items-center gap-1">
                @if($pkgNames->isNotEmpty())
                    @foreach($pkgNames->take(2) as $name)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-violet-500/10 text-violet-400 max-w-[180px] truncate">{{ $name }}</span>
                    @endforeach
                    @if($pkgNames->count() > 2)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-gray-500/10 text-gray-300">+{{ number_format($pkgNames->count() - 2) }} پکیج دیگر</span>
                    @endif
                @else
                    <span class="text-xs text-gray-500">بدون پکیج فعال</span>
                @endif
                @if($user->manualGrants->isNotEmpty())
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-cyan-500/10 text-cyan-400">{{ number_format($user->manualGrants->count()) }} دسترسی دستی</span>
                @endif
            </div>
        </td>
        <td class="px-6 py-4 text-gray-400 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($user->created_at)->format('Y/m/d') }}</td>
        <td class="px-6 py-4">
            <div class="flex items-center justify-center gap-2">
                <button type="button" @click="openGrant({{ $user->id }}, '{{ addslashes($user->display_name) }}')" class="p-1.5 rounded-lg bg-cyan-500/10 text-cyan-400 hover:bg-cyan-500/20 transition" title="اعطای دسترسی">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
                @if($canManageStatus)
                    @if($user->status === 'active')
                        <form method="POST" action="{{ route('admin.users.suspend', $user) }}" onsubmit="return confirm('آیا از معلق کردن این کاربر مطمئن هستید؟')" class="inline">
                            @csrf
                            <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="معلق کردن">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.reactivate', $user) }}" class="inline">
                            @csrf
                            <button type="submit" class="p-1.5 rounded-lg bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 transition" title="فعال‌سازی مجدد">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('آیا از حذف این کاربر مطمئن هستید؟ این عمل قابل بازگشت نیست.')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg bg-gray-700 text-gray-400 hover:bg-red-500/20 hover:text-red-400 transition" title="حذف کاربر">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                @endif
            </div>
        </td>
    </tr>
@endforeach
