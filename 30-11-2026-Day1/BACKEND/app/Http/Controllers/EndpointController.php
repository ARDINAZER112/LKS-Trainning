<?php

namespace App\Http\Controllers;

use App\Models\Endpoint;
use Illuminate\Http\Request;
use App\Services\ProviderScoreService;

class EndpointController extends Controller
{
    public function __construct(private ProviderScoreService $scores)
    {
    }

    public function scores()
    {
        return $this->respond('Provider’s scores retrieved successful', $this->scores->all());
    }

    public function ranking()
    {
        return $this->respond('Provider’s ranking retrieved successful',
            $this->scores->all()->sortByDesc('score'));
    }

    public function problematic()
    {
        return $this->respond('Problematic providers retrieved successful',
            $this->scores->all()->sortBy('score'));
    }

    private function respond(string $message, $rows)
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $rows->values()->all(),    
        ], 200);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(endpoint $endpoint)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, endpoint $endpoint)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(endpoint $endpoint)
    {
        //
    }
}
