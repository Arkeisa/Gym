<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use App\Services\MediaDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GymProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile ?? new UserProfile(['user_id' => $user->id]);

        return view('member.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id . ',id',
            'lastname' => 'nullable|string|max:255',
            'athlete_name' => 'nullable|string|max:100|unique:users,athlete_name,' . $user->id . ',id',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'height' => 'nullable|numeric|min:0|max:300',
            'starting_weight' => 'nullable|numeric|min:0|max:500',
            'current_weight' => 'nullable|numeric|min:0|max:500',
            'fitness_goal' => 'nullable|string|max:255',
            'experience_level' => 'nullable|in:beginner,intermediate,advanced',
            'bio' => 'nullable|string|max:500',
        ]);

        $athleteName = null;
        if (!empty($validated['athlete_name'])) {
            $athleteName = Str::slug(trim($validated['athlete_name']));
        }

        DB::beginTransaction();

        try {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'lastname' => $validated['lastname'] ?? null,
                'athlete_name' => $athleteName,
            ]);

            $profileData = collect($validated)->except(['name', 'email', 'lastname', 'athlete_name'])->filter()->toArray();

            $previousWeight = $user->profile?->current_weight;

            $profile = UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );

            $this->logWeightOnChange($user, $validated['current_weight'] ?? null, $previousWeight);

            if (!$profile->profile_completed_at && $this->isProfileComplete($profile)) {
                $profile->update(['profile_completed_at' => now()]);
            }

            DB::commit();

            return redirect()->route('member.profile.edit')->with('success', 'پروفایل با موفقیت به‌روزرسانی شد.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Profile update failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'به‌روزرسانی پروفایل ناموفق بود. لطفاً دوباره تلاش کنید.');
        }
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        $oldPath = $user->profile?->profile_photo_path;

        $path = $request->file('profile_photo')->store('profile-photos', 'public');

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            ['profile_photo_path' => $path]
        );

        if ($oldPath) {
            app(MediaDeletionService::class)->deletePublicFile($oldPath);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'عکس پروفایل با موفقیت به‌روزرسانی شد.',
                'url' => $user->fresh()->profile_photo_url,
            ]);
        }

        return back()->with('success', 'عکس پروفایل با موفقیت به‌روزرسانی شد.');
    }

    protected function getUploadedPhotoUrl(User $user): ?string
    {
        return $user->profile_photo_url;
    }

    protected function logWeightOnChange(User $user, $currentWeight, $previousWeight): void
    {
        if ($currentWeight === null || $currentWeight === '') {
            return;
        }

        if ($previousWeight !== null && (float) $previousWeight == (float) $currentWeight) {
            return;
        }

        app(\App\Services\WeightProgressService::class)->logWeight(
            $user,
            (float) $currentWeight
        );
    }

    protected function isProfileComplete(UserProfile $profile): bool
    {
        return $profile->birth_date
            && $profile->gender
            && $profile->height
            && $profile->current_weight
            && $profile->fitness_goal
            && $profile->experience_level;
    }
}
