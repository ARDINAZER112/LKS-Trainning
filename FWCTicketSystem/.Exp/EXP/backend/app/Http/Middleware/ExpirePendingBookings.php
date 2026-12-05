<?php

namespace App\Http\Middleware;

use App\Services\BookingService;
use Closure;
use Illuminate\Http\Request;

class ExpirePendingBookings
{
    public function handle(Request $request, Closure $next)
    {
        BookingService::expireOverdue();

        return $next($request);
    }
}
