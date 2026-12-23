<?php

namespace App\Http\Controllers;

use App\Models\Activities;
use App\Models\Issue;
use App\Models\Providers;
use App\Models\Ratings;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Hash;

class AnalyticalEndController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function score(Request $request)
    {
        $data = Ratings::with('score')
        ->where('score')
        ->orderBy('score')
        ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Provider`s scores retrieved successful',
            'data'=> $data,
        ], 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function ranking(Request $request)
    {
        $data = Ratings::with('score')
        ->where('score')
        ->orderBy('score', 'desc')
        ->get();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Provider`s ranking successful',
            'data'=> $data,
            ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function issue(Issue $issue, Request $request)
    {
        $data = Issue::where('id')
        ->where('id', $issue->id)
        ->orderBy('score')
        ->get();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Provider`s ranking retrieved successful',
            'data'=> $data,
            ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activities $activities)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activities $activities)
    {

    }
}
