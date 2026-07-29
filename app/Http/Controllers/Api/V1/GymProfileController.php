<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserProfileResource;
use App\Http\Resources\UserResource;
use App\Models\UserProfile;
use Illuminate\Http\Request;

class GymProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user()->load('profile');
        return new UserResource($user);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'lastname' => 'sometimes|string|max:255',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'height' => 'nullable|numeric|min:0|max:300',
            'current_weight' => 'nullable|numeric|min:0|max:500',
            'fitness_goal' => 'nullable|string|max:255',
            'experience_level' => 'nullable|in:beginner,intermediate,advanced',
            'bio' => 'nullable|string|max:500',
        ]);

        $user->update(collect($validated)->only(['name', 'lastname', 'phone'])->toArray());

        $profileData = collect($validated)->except(['name', 'lastname', 'phone'])->filter()->toArray();

        if (!empty($profileData)) {
            $profile = UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );
        }

        $user->load('profile');
        return new UserResource($user);
    }
}
