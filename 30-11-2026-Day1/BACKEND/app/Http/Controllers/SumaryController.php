<?php

namespace App\Http\Controllers;

use App\Models\sumary;
use Illuminate\Http\Request;
use App\Models\Issue;
use App\Models\Provider;
use App\Models\Rating;
use App\Services\ProviderScoreService;

class SumaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProviderScoreService $score)
    {
        $rows = $score->all();

        return response()->json([
            'status' => 'success',
            'message' => 'Summary retrieved successful',
            'data' => [
                'total_provider' => Provider::count(),
                'total_ratings' => Rating::count(),
                'total_issues' => Issue::count(),
                'average_score' => round($rows->avg('score') ?? 0,2),
            ],
        ], 200);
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
    public function show(sumary $sumary)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, sumary $sumary)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(sumary $sumary)
    {
        //
    }
}
