<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualAccessGrant;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Package;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Subscription::class);

        $tab = in_array($request->query('tab'), ['users', 'subscriptions', 'grants'], true)
            ? $request->query('tab')
            : 'users';

        $concatName = DB::connection()->getDriverName() === 'sqlite'
            ? "name || ' ' || lastname"
            : "CONCAT(name, ' ', lastname)";

        $adminRoleSlugs = ['super-admin', 'admin'];

        $with = [
            'profile',
            'roles',
            'subscriptions' => fn ($q) => $q->where('status', 'active')->with('package'),
            'manualGrants' => fn ($q) => $q->where('is_active', true)->with('package'),
        ];

        $applyUserFilters = function ($query) use ($request, $concatName) {
            $query
                ->when($request->status, fn ($q, $s) => $q->where('status', $s))
                ->when($request->role, fn ($q, $r) => $q->whereHas('roles', fn ($rq) => $rq->where('slug', $r)))
                ->when($request->search, function ($q, $s) use ($concatName) {
                    $q->where(function ($uq) use ($s, $concatName) {
                        $uq->where('name', 'like', "%{$s}%")
                            ->orWhere('lastname', 'like', "%{$s}%")
                            ->orWhere('email', 'like', "%{$s}%")
                            ->orWhere('athlete_name', 'like', "%{$s}%")
                            ->orWhereRaw("{$concatName} like ?", ["%{$s}%"]);
                    });
                })
                ->when($request->date_from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                ->when($request->date_to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));
        };

        $admins = User::query()
            ->whereHas('roles', fn ($q) => $q->whereIn('slug', $adminRoleSlugs))
            ->with($with)
            ->tap($applyUserFilters)
            ->latest()
            ->get();

        $users = User::query()
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('slug', $adminRoleSlugs))
            ->with($with)
            ->tap($applyUserFilters)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $subscriptions = Subscription::query()
            ->with(['user', 'package'])
            ->when($request->sub_status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->sub_package_id, fn ($q, $id) => $q->where('package_id', $id))
            ->when($request->sub_search, function ($q, $s) use ($concatName) {
                $q->whereHas('user', function ($uq) use ($s, $concatName) {
                    $uq->where('name', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%")
                        ->orWhere('athlete_name', 'like', "%{$s}%")
                        ->orWhereRaw("{$concatName} like ?", ["%{$s}%"]);
                });
            })
            ->when($request->sub_date_from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->sub_date_to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $packages = Package::where('is_active', true)->orderBy('name')->get();
        $standaloneVideos = Video::where('is_free', false)
            ->where('is_package_only', false)
            ->orderBy('title')
            ->get(['id', 'title', 'slug']);

        $recentGrants = ManualAccessGrant::query()
            ->with(['user', 'package', 'video', 'grantor'])
            ->latest()
            ->limit(15)
            ->get();

        return view('admin.subscriptions.index', compact(
            'admins',
            'users',
            'subscriptions',
            'packages',
            'standaloneVideos',
            'recentGrants',
            'tab'
        ));
    }

    public function show(Subscription $subscription)
    {
        $this->authorize('view', $subscription);

        $subscription->load(['user.profile', 'package', 'payments']);

        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function activate(Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        $subscription->update([
            'status' => 'active',
            'starts_at' => $subscription->starts_at ?? now(),
            'ends_at' => $subscription->ends_at ?? now()->addDays($subscription->package->duration_days),
        ]);

        return back()->with('success', 'اشتراک فعال شد.');
    }

    public function pause(Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        $subscription->update([
            'status' => 'paused',
            'paused_at' => now(),
        ]);

        return back()->with('success', 'اشتراک متوقف شد.');
    }

    public function resume(Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        $daysPaused = $subscription->paused_at
            ? now()->diffInDays($subscription->paused_at)
            : 0;

        $subscription->update([
            'status' => 'active',
            'paused_at' => null,
            'ends_at' => $subscription->ends_at->addDays($daysPaused),
        ]);

        return back()->with('success', 'اشتراک از سر گرفته شد.');
    }

    public function cancel(Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        $subscription->update([
            'status' => 'canceled',
            'canceled_at' => now(),
        ]);

        return back()->with('success', 'اشتراک لغو شد.');
    }

    public function extend(Subscription $subscription, Request $request)
    {
        $this->authorize('update', $subscription);

        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $subscription->update([
            'ends_at' => $subscription->ends_at->addDays($request->input('days')),
        ]);

        return back()->with('success', "اشتراک به مدت {$request->input('days')} روز تمدید شد.");
    }

    public function grantToUser(Request $request)
    {
        $this->authorize('create', \App\Models\ManualAccessGrant::class);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'reason' => 'nullable|string|max:500',
        ]);

        $validated['granted_by'] = auth()->id();
        $validated['is_active'] = true;

        \App\Models\ManualAccessGrant::create($validated);

        return back()->with('success', 'دسترسی با موفقیت اعطا شد.');
    }

    public function revokeGrant(\App\Models\ManualAccessGrant $grant)
    {
        $this->authorize('delete', $grant);

        $grant->update([
            'is_active' => false,
            'revoked_at' => now(),
            'revoked_by' => auth()->id(),
        ]);

        return back()->with('success', 'دسترسی لغو شد.');
    }
}
