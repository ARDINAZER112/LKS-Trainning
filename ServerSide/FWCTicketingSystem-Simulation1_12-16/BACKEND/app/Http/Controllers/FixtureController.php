<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = Fixture::with(['id'])
                ->orderBy('id')
                ->get();

            return response()->json([
                'status'  => 'success',
                'message' => 'Fixtures retrieved successfully',
                'data'    => ['fixture' => $data],
            ], 200);
        }

    /**
     * Store a newly created resource in storage.
     */
        public function show(Request $request, $data)
        {
            $data->load(['home_team', 'away_team', 'stadium']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Fixtures retrieved successfully',
                'data'    => ['fixture' => $data],
            ], 200);
        }

        public function store(Request $request)
        {
            //
        }

        public function update(Request $request)
        {
            //
        }

        public function destroy(Request $request)
{
//
}
    /**
     * Display the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
}
