<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exceptions\UserDeletionIncompleteException;
use App\Models\ManualAccessGrant;
use App\Models\Subscription;
use App\Models\User;
use App\Services\UserDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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

    public function purge(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید حساب خودتان را حذف کنید.');
        }

        if ($user->isAdmin() && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'فقط مدیر ارشد می‌تواند حساب‌های مدیریتی را حذف کند.');
        }

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return back()->with('error', 'نمی‌توانید آخرین مدیر ارشد سیستم را حذف کنید.');
        }

        $this->authorize('purge', $user);

        $validated = $request->validate([
            'confirmation_email' => ['required', 'string', 'max:255'],
        ]);

        if (trim($validated['confirmation_email']) !== trim($user->email)) {
            return back()->with('error', 'ایمیل واردشده با ایمیل کاربر مطابقت ندارد. عملیات حذف انجام نشد.');
        }

        try {
            app(UserDeletionService::class)->purge($user, auth()->user());
        } catch (UserDeletionIncompleteException $e) {
            Log::warning('User purge incomplete', ['user_id' => $user->id, 'tables' => $e->tables]);
            return back()->with('error', $e->reason ?? 'حذف کامل این کاربر ممکن نشد؛ برخی داده‌های وابسته باقی مانده‌اند. با پشتیبانی فنی تماس بگیرید.');
        } catch (\Throwable $e) {
            Log::error('User purge failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'حذف کاربر ناموفق بود. لطفاً دوباره تلاش کنید.');
        }

        return back()->with('success', 'کاربر و تمام اطلاعات وابسته به او با موفقیت حذف شد.');
    }

    private function isLastSuperAdmin(User $user): bool
    {
        if (!$user->isSuperAdmin()) {
            return false;
        }

        return User::whereHas('roles', fn ($q) => $q->where('slug', 'super-admin'))->count() <= 1;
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
