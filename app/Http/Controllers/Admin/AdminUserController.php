<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualAccessGrant;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function suspend(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید حساب خودتان را معلق کنید.');
        }

        if ($user->isAdmin() && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'فقط مدیر ارشد می‌تواند حساب‌های مدیریتی را معلق کند.');
        }

        if ($this->isLastActiveAdmin($user)) {
            return back()->with('error', 'حداقل یک مدیر فعال باید در سیستم باقی بماند.');
        }

        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $user->update([
            'status' => 'blocked',
            'blocked_at' => now(),
            'blocked_reason' => $request->input('reason'),
        ]);

        return back()->with('success', "کاربر {$user->name} معلق شد.");
    }

    public function reactivate(User $user)
    {
        $user->update([
            'status' => 'active',
            'blocked_at' => null,
            'blocked_reason' => null,
        ]);

        return back()->with('success', "کاربر {$user->name} دوباره فعال شد.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید حساب خودتان را حذف کنید.');
        }

        if ($user->isAdmin() && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'فقط مدیر ارشد می‌تواند حساب‌های مدیریتی را حذف کند.');
        }

        if ($this->isLastActiveAdmin($user)) {
            return back()->with('error', 'حداقل یک مدیر فعال باید در سیستم باقی بماند.');
        }

        ManualAccessGrant::where('user_id', $user->id)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'revoked_at' => now(),
                'revoked_by' => auth()->id(),
            ]);

        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update([
                'status' => 'canceled',
                'canceled_at' => now(),
            ]);

        $user->delete();

        return back()->with('success', "کاربر {$user->name} حذف شد.");
    }

    private function isLastActiveAdmin(User $user): bool
    {
        if (!$user->isAdmin()) {
            return false;
        }

        $activeAdmins = User::whereHas('roles', function ($q) {
            $q->whereIn('slug', ['admin', 'super-admin']);
        })->where('status', 'active')->count();

        return $activeAdmins <= 1;
    }
}
