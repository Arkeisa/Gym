<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class DashboardRedirectService
{
    protected array $roleDashboardMap = [
        'super-admin' => 'admin.dashboard',
        'admin'       => 'admin.dashboard',
        'member'      => 'member.dashboard',
    ];

    protected array $rolePriority = [
        'super-admin',
        'admin',
        'member',
    ];

    public function getDashboardRoute(User $user): string
    {
        $roles = $user->roles()->pluck('slug')->toArray();

        foreach ($this->rolePriority as $roleSlug) {
            if (in_array($roleSlug, $roles)) {
                $routeName = $this->roleDashboardMap[$roleSlug] ?? 'member.dashboard';

                if (Route::has($routeName)) {
                    return $routeName;
                }
            }
        }

        if (Route::has('member.dashboard')) {
            return 'member.dashboard';
        }

        return '/';
    }

    public function redirect(User $user)
    {
        $routeName = $this->getDashboardRoute($user);

        if ($routeName === '/') {
            return redirect('/');
        }

        return redirect()->route($routeName);
    }
}
