<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (int) $user->is_admin !== 1) {
            if ($request->is('api/*')) {
                return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);
            }
            abort(403);
        }

        return $next($request);
    }
}
