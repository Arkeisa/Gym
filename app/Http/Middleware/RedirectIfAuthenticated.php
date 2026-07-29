<?php

namespace App\Http\Middleware;

use App\Services\DashboardRedirectService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                $redirectService = app(DashboardRedirectService::class);
                return $redirectService->redirect($user);
            }
        }

        return $next($request);
    }
}
