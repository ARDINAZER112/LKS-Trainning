<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use App\Support\Present;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fixtures = Fixture::with(['homeTeam' , 'awayTeam', 'stadium'])
        ->orderBy('match_datetime')
        ->orderBy('id')
        ->get()
        ->map(fn ($f) => Present::fixture($f))
        ->values();

        return response()->json([
            'status' => 'success',
            'message' => 'Fixture retrieved successfully',
            'data'=> ['fixtures' => $fixtures],
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $fixture)
    {
        $fixture = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTickets.stadiumSection'])->find($fixture);

        if (!$fixture) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Fixture not found'
                ],404);
            }

            return response()->json([
                'status'=> 'success',
                'message'=> 'Fixture details retrieved successfully',
                'data'=> ['fixture'=> Present::fixtureDetail($fixture)],
                ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, fixture $fixture)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(fixture $fixture)
    {
        //
    }
}
