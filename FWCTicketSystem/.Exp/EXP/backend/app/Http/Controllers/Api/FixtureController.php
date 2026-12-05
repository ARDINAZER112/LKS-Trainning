<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fixture;
use App\Support\Present;

class FixtureController extends Controller
{
    public function index()
    {
        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get()
            ->map(fn ($f) => Present::fixture($f))
            ->values();

        return response()->json([
            'status' => 'success',
            'message' => 'Fixtures retrieved successfully',
            'data' => ['fixtures' => $fixtures],
        ]);
    }

    public function show(int $fixture)
    {
        $fixture = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTickets.stadiumSection'])->find($fixture);

        if (! $fixture) {
            return response()->json(['status' => 'error', 'message' => 'Fixture not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Fixture details retrieved successfully',
            'data' => ['fixture' => Present::fixtureDetail($fixture)],
        ]);
    }
}
