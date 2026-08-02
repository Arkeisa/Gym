<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GrantManualAccessRequest;
use App\Models\ManualAccessGrant;
use App\Models\User;
use App\Services\ManualAccessService;
use Illuminate\Http\Request;

class AdminManualAccessController extends Controller
{
    public function __construct(protected ManualAccessService $service)
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', ManualAccessGrant::class);

        $grants = ManualAccessGrant::query()
            ->with(['user', 'package', 'grantor'])
            ->when($request->user_id, fn ($q, $id) => $q->where('user_id', $id))
            ->when($request->search, function ($q, $s) {
                $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(20);

        return view('admin.manual-access.index', compact('grants'));
    }

    public function store(GrantManualAccessRequest $request)
    {
        $this->authorize('create', ManualAccessGrant::class);

        $data = $request->validated();

        if (!empty($data['is_lifetime'])) {
            $data['starts_at'] = now();
            $data['ends_at'] = null;
        }

        $result = $this->service->grantMany(
            User::findOrFail($data['user_id']),
            $data['resource_type'],
            $data['resource_ids'],
            auth()->user(),
            [
                'starts_at' => $data['starts_at'] ?? null,
                'ends_at' => $data['ends_at'] ?? null,
                'is_lifetime' => !empty($data['is_lifetime']),
                'reason' => $data['reason'] ?? null,
            ]
        );

        $message = $result['created'] > 0
            ? "{$result['created']} دسترسی با موفقیت اعطا شد."
            : 'دسترسی جدیدی اعطا نشد.';
        if ($result['skipped'] > 0) {
            $message .= " {$result['skipped']} دسترسی از قبل فعال بود و نادیده گرفته شد.";
        }

        return back()->with('success', $message);
    }

    public function destroy(ManualAccessGrant $grant)
    {
        $this->authorize('delete', $grant);

        $grant->update([
            'is_active' => false,
            'revoked_at' => now(),
            'revoked_by' => auth()->id(),
        ]);

        return back()->with('success', 'دسترسی اعطاشده لغو شد.');
    }

    public function history(User $user)
    {
        $this->authorize('viewAny', ManualAccessGrant::class);

        $grants = ManualAccessGrant::where('user_id', $user->id)
            ->with(['package', 'grantor'])
            ->latest()
            ->paginate(20);

        return view('admin.manual-access.history', compact('user', 'grants'));
    }
}
