<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\OrderConfirmedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function orders()
    {
        return redirect(url('/dash') . '#orders-section');
    }

    public function orderStatusUpdate(Request $request, $id)
    {
        $allowedInput = [
            'preparing'  => 'preparing',
            'delivering' => 'delivering',
            'canceled'   => 'canceled',
            'delivered'  => 'delivered',
        ];

        $inputStatus = $request->input('status');
        if (!isset($allowedInput[$inputStatus])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status.',
            ], 422);
        }

        $order = Order::find($id);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $newStatus = $allowedInput[$inputStatus];
        $oldStatus = $order->status;

        if ($oldStatus === $newStatus) {
            return response()->json([
                'success' => true,
                'changed' => false,
                'message' => 'Status unchanged.',
                'order' => [
                    'id' => $order->id,
                    'status' => $order->status,
                    'status_label' => Order::statusLabel($order->status),
                    'status_badge_class' => Order::statusBadgeClass($order->status),
                    'is_terminal' => $order->isTerminal(),
                    'can_delete' => $order->canBeDeleted(),
                    'allowed_transitions' => $order->getAllowedTransitionsAttribute(),
                ],
            ]);
        }

        if (!$order->canTransitionTo($newStatus)) {
            return response()->json([
                'success' => false,
                'message' => 'Transition not allowed.',
            ], 422);
        }

        DB::transaction(function () use ($order, $newStatus) {
            $order->status = $newStatus;
            $order->save();
        });

        if ($order->user) {
            try {
                $order->user->notify(new OrderConfirmedNotification($order, $oldStatus));
            } catch (\Exception $e) {
                Log::error('Failed to send order status notification: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'changed' => true,
            'message' => 'Status updated.',
            'order' => [
                'id' => $order->id,
                'status' => $newStatus,
                'status_label' => Order::statusLabel($newStatus),
                'status_badge_class' => Order::statusBadgeClass($newStatus),
                'is_terminal' => $order->isTerminal(),
                'can_delete' => $order->canBeDeleted(),
                'allowed_transitions' => $order->getAllowedTransitionsAttribute(),
            ],
        ]);
    }

    public function orderStatusCheck($id)
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json(['success' => false], 404);
        }

        if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
            return response()->json(['success' => false], 403);
        }

        return response()->json([
            'success' => true,
            'status' => $order->status,
            'status_label' => Order::statusLabel($order->status),
        ]);
    }

    public function deleteOrder($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        if (!$order->canBeDeleted()) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be deleted yet.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($order) {
                $order->items()->delete();
                $order->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting order: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error deleting order.',
            ], 500);
        }
    }

    public function cancelUserOrder($id)
    {
        try {
            $order = Order::find($id);

            if (!$order || $order->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Order not found');
            }

            $orderTime = \Carbon\Carbon::parse($order->created_at);
            if ($orderTime->diffInMinutes(now()) > 5) {
                return redirect()->back()->with('error', 'Cancel window has expired');
            }

            if (!in_array($order->status, ['pending', 'preparing'])) {
                return redirect()->back()->with('error', 'This order cannot be canceled');
            }

            $order->status = 'canceled';
            $order->save();

            return redirect()->back()->with('success', 'Order canceled successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error canceling order');
        }
    }

    public function userOrders()
    {
        $userOrders = Order::with('items')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.user_order', compact('userOrders'));
    }

    public function user_list()
    {
        $users = User::with('roles')->paginate(20);
        return view('admin.user_list', compact('users'));
    }

    public function edit_user($id)
    {
        $user = User::with('roles')->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('admin.edit_user', compact('user', 'roles'));
    }

    public function update_user(Request $request, $id)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                return redirect('/dash#user-list')->with('error', 'User not found');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'role' => 'required|exists:roles,slug',
                'password' => 'nullable|min:6|confirmed',
            ]);

            if (!$user->isSuperAdmin() && $validated['role'] !== 'super-admin') {
                $superAdminCount = \App\Models\User::whereHas('roles', function ($q) {
                    $q->where('slug', 'super-admin');
                })->count();

                $isCurrentlySuperAdmin = $user->hasRole('super-admin');
                if ($isCurrentlySuperAdmin && $superAdminCount <= 1) {
                    return redirect('/dash#user-list')->with('error', 'Cannot remove the last Super Administrator.');
                }
            }

            if ($user->hasRole('admin') && $validated['role'] !== 'admin') {
                $adminRoles = ['super-admin', 'admin'];
                $adminCount = \App\Models\User::whereHas('roles', function ($q) use ($adminRoles) {
                    $q->whereIn('slug', $adminRoles);
                })->count();

                if ($adminCount <= 1) {
                    return redirect('/dash#user-list')->with('error', 'Cannot remove the last administrator.');
                }
            }

            $user->name = $validated['name'];
            $user->lastname = $validated['lastname'];
            $user->email = $validated['email'];

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            $user->roles()->detach();
            $user->assignRole($validated['role']);

            return redirect('/dash#user-list')->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            return redirect('/dash#user-list')->with('error', 'Error updating user.');
        }
    }

    public function delete_user($id)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                return redirect('/dash#user-list')->with('error', 'User not found');
            }

            $adminRoles = ['super-admin', 'admin'];
            if ($user->hasAnyRole($adminRoles)) {
                $adminCount = \App\Models\User::whereHas('roles', function ($q) use ($adminRoles) {
                    $q->whereIn('slug', $adminRoles);
                })->count();

                if ($adminCount <= 1) {
                    return redirect('/dash#user-list')->with('error', 'Cannot delete the last administrator.');
                }
            }

            $user->delete();
            return redirect('/dash#user-list')->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect('/dash#user-list')->with('error', 'Error deleting user.');
        }
    }

    public function userInfo()
    {
        return view('admin.user_info');
    }

    public function updateUserInfo(Request $request)
    {
        try {
            $user = User::find(Auth::id());
            if (!$user) {
                return redirect()->back()->with('error', 'User not found');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'password' => 'nullable|min:6|confirmed'
            ]);

            $user->name = $validated['name'];
            $user->lastname = $validated['lastname'];
            $user->email = $validated['email'];

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            if (isset($validated['phone']) && $user->profile) {
                $user->profile->update(['phone' => $validated['phone']]);
            }

            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating user info: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating profile.');
        }
    }
}
