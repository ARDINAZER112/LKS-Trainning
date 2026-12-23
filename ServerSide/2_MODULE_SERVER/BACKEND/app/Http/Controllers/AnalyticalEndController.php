<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;
use App\Models\Provider;
use App\Models\Issue;


class AnalyticalEndController extends Controller
{
    public function rows(){
        return Provider::withAvg('ratings', 'score')
        ->withCount(['ratings', 'issues'])
        ->get()
        ->map(fn ($p) => [
            'provider_id' => $p->id,
            'provider_name' => $p->name,
            'score' => round((float) $p->ratings_avg_score,2),
            'total_ratings' => $p->ratings_count,
            'total_issues' => $p->issues_count,
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function score()
    {
        return response()->json([
            'status' => 'success',
            'message' =>'Provider`s scores retrieved successful',
            'data' => $this->rows()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function ranking(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' =>'Provider`s ranking retrieved successful',
            'data' => $this->rows()->sortByDesc('score')->values()
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function problem(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Problematic providers retrieved successful',
            'data' => $this->rows()->sortBy('score')->values()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function summary(Request $request)
    {
        $alive = fn($q) => $q->whereHas('activity.provider');

        return response()->json([
            'status' => 'success',
            'message' => 'Summary retrieved successful',
            'data' => [
                'total_provider' => Provider::count(),
                'total_ratings' => Rating::where($alive)->count(),
                'total_issues' => Issue::where($alive)->count(),
                'average_score' => round((float) Rating::where($alive)->avg('score'), 2),
            ]
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
