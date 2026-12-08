<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('web')->user();

        if (! $user || (int) $user->is_admin !== 1) {
            Auth::guard('web')->logout();

            return redirect('/login');
        }

        return $next($request);
    }
}
