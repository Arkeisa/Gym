<?php
namespace App\Services;

use App\Models\ManualAccessGrant;
use App\Models\User;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ManualAccessService
{
    public function grant(User $user, Package $package, User $admin, array $data = []): ManualAccessGrant
    {
        return DB::transaction(function () use ($user, $package, $admin, $data) {
            ManualAccessGrant::where('user_id', $user->id)
                ->where('package_id', $package->id)
                ->where('is_active', true)
                ->update(['is_active' => false, 'revoked_at' => now(), 'revoked_by' => $admin->id, 'revocation_reason' => 'Replaced by new grant']);

            return ManualAccessGrant::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'granted_by' => $admin->id,
                'starts_at' => $data['starts_at'] ?? Carbon::now(),
                'ends_at' => $data['ends_at'] ?? null,
                'reason' => $data['reason'] ?? null,
                'internal_note' => $data['internal_note'] ?? null,
                'is_active' => true,
            ]);
        });
    }

    public function revoke(ManualAccessGrant $grant, User $admin, string $reason = null): ManualAccessGrant
    {
        $grant->update([
            'is_active' => false,
            'revoked_at' => now(),
            'revoked_by' => $admin->id,
            'revocation_reason' => $reason,
        ]);
        return $grant->fresh();
    }
}