<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status !== 'active') {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'حساب کاربری شما غیرفعال است.'], 403);
            }

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'حساب کاربری شما غیرفعال است. لطفاً با پشتیبانی تماس بگیرید.');
        }

        return $next($request);
    }
}
