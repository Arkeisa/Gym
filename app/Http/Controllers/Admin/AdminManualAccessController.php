<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GrantManualAccessRequest;
use App\Models\ManualAccessGrant;
use App\Models\User;
use Illuminate\Http\Request;

class AdminManualAccessController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', ManualAccessGrant::class);

        $grants = ManualAccessGrant::query()
            ->with(['user', 'package', 'grantedBy'])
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
        $data['granted_by'] = auth()->id();

        ManualAccessGrant::create($data);

        return back()->with('success', 'Manual access granted successfully.');
    }

    public function destroy(ManualAccessGrant $grant)
    {
        $this->authorize('delete', $grant);

        $grant->update([
            'revoked_at' => now(),
            'revoked_by' => auth()->id(),
        ]);

        return back()->with('success', 'Access grant revoked.');
    }

    public function history(User $user)
    {
        $this->authorize('viewAny', ManualAccessGrant::class);

        $grants = ManualAccessGrant::where('user_id', $user->id)
            ->with(['package', 'grantedBy'])
            ->latest()
            ->paginate(20);

        return view('admin.manual-access.history', compact('user', 'grants'));
    }
}
