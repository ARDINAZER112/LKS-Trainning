<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Fixture;
use App\Services\BookingService;
use App\Support\Transformer;
use Illuminate\Http\JsonResponse;

class FixtureController extends Controller
{

    public function index(): JsonResponse
    {
        BookingService::expirePending();

        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Fixtures retrieved successfully',
            'data' => $fixtures->map(fn ($f) => Transformer::fixture($f))->values()->all(),
            ],200);
        return $this->success('Fixtures retrieved successfully', [
            'fixtures' => $fixtures->map(fn ($f) => Transformer::fixture($f))->values()->all(),
        ]);
    }

    public function show(string $fixtureId): JsonResponse
    {
        BookingService::expirePending();

        $fixture = Fixture::with([
            'homeTeam', 'awayTeam', 'stadium',
            'fixtureTickets.stadiumSection',
        ])->find($fixtureId);

        if (! $fixture) {
            return $this->error('Fixture not found', 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Fixtures retrieved successfully',
            'data' => Transformer::fixtureDetail($fixture),
            ],200);
        return $this->success('Fixture details retrieved successfully', [
            'fixture' => Transformer::fixtureDetail($fixture),
        ]);
    }
}
