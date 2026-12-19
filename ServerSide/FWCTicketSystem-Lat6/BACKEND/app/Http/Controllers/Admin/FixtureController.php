<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fixture;
use App\Services\BookingService;

class FixtureController extends Controller
{
    public function index()
    {
        BookingService::expirePending();

        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTickets.stadiumSection'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get();

        return view('admin.fixtures', compact('fixtures'));
    }
}
