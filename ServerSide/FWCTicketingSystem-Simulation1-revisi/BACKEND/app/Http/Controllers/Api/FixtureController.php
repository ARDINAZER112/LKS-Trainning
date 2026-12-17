<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fixture;
use App\Services\BookingService;
use App\Support\ApiResponse;
use App\Support\Transformer;
use Illuminate\Http\JsonResponse;

class FixtureController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        BookingService::expirePending();

        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get();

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

        return $this->success('Fixture details retrieved successfully', [
            'fixture' => Transformer::fixtureDetail($fixture),
        ]);
    }
}
