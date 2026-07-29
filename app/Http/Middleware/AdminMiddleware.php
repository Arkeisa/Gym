<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    protected array $adminRoles = ['super-admin', 'admin'];

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'احراز هویت نشده است.',
                ], 401);
            }

            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->isBlocked()) {
            auth()->logout();
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'حساب کاربری شما معلق شده است.',
                ], 403);
            }
            return redirect()->route('login')->with('error', 'حساب کاربری شما معلق شده است.');
        }

        if (!$user->hasAnyRole($this->adminRoles)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'دسترسی غیرمجاز. نیاز به دسترسی مدیریت دارید.',
                ], 403);
            }

            return redirect()->route('member.dashboard')->with('error', 'شما به این بخش دسترسی ندارید.');
        }

        return $next($request);
    }
}
