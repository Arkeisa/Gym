<?php
namespace App\Services;

use App\Models\User;
use App\Models\Package;
use App\Models\UserPhoto;
use Carbon\Carbon;

class PhotoScheduleService
{
    public function createInitialRequirement(User $user, Package $package, Carbon $startDate): UserPhoto
    {
        return UserPhoto::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'type' => 'initial',
            'sequence_number' => 1,
            'due_date' => $startDate->addDays(7),
        ]);
    }

    public function scheduleMonthly(User $user, Package $package, Carbon $startDate): void
    {
        $lastDue = $startDate->copy()->addDays(30);
        $sequence = 2;
        for ($i = 0; $i < 12; $i++) {
            UserPhoto::firstOrCreate(
                ['user_id' => $user->id, 'type' => 'monthly', 'sequence_number' => $sequence],
                ['package_id' => $package->id, 'due_date' => $lastDue->copy(), 'tenant_id' => $user->tenant_id ?? null]
            );
            $lastDue->addDays(30);
            $sequence++;
        }
    }

    public function getOverduePhotos(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return UserPhoto::where('user_id', $user->id)
            ->where('due_date', '<', Carbon::now())
            ->whereNull('uploaded_at')
            ->get();
    }
}