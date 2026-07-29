<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTestPaymentEnabled
{
    public function handle(Request $request, Closure $next)
    {
        $env = app()->environment();

        if (!in_array($env, ['local', 'testing'])) {
            abort(404);
        }

        if (config('payments.driver') !== 'test') {
            abort(404);
        }

        if (!config('payments.test_mode')) {
            abort(404);
        }

        return $next($request);
    }
}
