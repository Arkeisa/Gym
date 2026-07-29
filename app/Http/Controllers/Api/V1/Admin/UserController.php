<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::latest()
            ->paginate($request->get('per_page', 15));

        return UserResource::collection($users)->additional([
            'success' => true,
        ]);
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'lastname' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:users,email,' . $id,
            'phone' => 'sometimes|required|string|max:255',
            'role' => 'sometimes|required|in:super-admin,admin,member',
            'password' => 'sometimes|nullable|min:6',
        ]);

        $newRole = $validated['role'] ?? null;
        unset($validated['role']);

        if ($newRole && $newRole !== 'admin' && $newRole !== 'super-admin') {
            $adminCount = User::whereHas('roles', fn($q) => $q->where('slug', 'admin'))->count();
            $superAdminCount = User::whereHas('roles', fn($q) => $q->where('slug', 'super-admin'))->count();
            if ($user->isAdmin() && ($adminCount + $superAdminCount) <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot demote the last admin.',
                ], 422);
            }
        }

        $phone = $validated['phone'] ?? null;
        unset($validated['phone']);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        if ($phone !== null) {
            $user->profile()->updateOrCreate(['user_id' => $user->id], ['phone' => $phone]);
        }

        if ($newRole) {
            $user->removeRole('super-admin');
            $user->removeRole('admin');
            $user->removeRole('member');
            $user->assignRole($newRole);
        }

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully.',
            'data' => new UserResource($user->fresh()),
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        if ($user->isAdmin()) {
            $adminCount = User::whereHas('roles', fn($q) => $q->whereIn('slug', ['admin', 'super-admin']))->count();
            if ($adminCount <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete the last admin.',
                ], 422);
            }
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
        ]);
    }
}
