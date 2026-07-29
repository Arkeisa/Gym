<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $profileCompleted = ($user->profile && $user->profile->profile_completed_at);

            if (!$profileCompleted) {
                if ($request->routeIs('member.profile.edit') || $request->routeIs('member.profile.update') || $request->routeIs('member.profile.complete') || $request->routeIs('member.profile.complete.update')) {
                    return $next($request);
                }

                if ($request->expectsJson()) {
                    return response()->json(['message' => 'پروفایل تکمیل نشده است.'], 422);
                }

                return redirect()->route('member.profile.edit')
                    ->with('info', 'لطفاً پروفایل خود را تکمیل کنید تا بتوانید ادامه دهید.');
            }
        }

        return $next($request);
    }
}
