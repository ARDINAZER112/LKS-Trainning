<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\FixtureTicket;
use App\Services\BookingService;

class DashboardController extends Controller
{
    public function index()
    {
        BookingService::expirePending();

        $paid = Booking::where('payment_status', Booking::PAID);

        return view('admin.dashboard', [
            'ticketsSold' => (int) (clone $paid)->sum('quantity'),
            'remainingQuota' => (int) FixtureTicket::sum('remaining_quota'),
            'revenue' => (float) (clone $paid)->sum('total_amount'),
        ]);
    }
}
