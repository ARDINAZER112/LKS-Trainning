<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provider;

class ProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'status'    => 'success',
            'message'   => 'Provider retrieved successful',
            'data'      => [Provider::orderBy('id')->get()]
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string',
            'contact_person'    => 'required|string',
            'phone'             => 'required|string|unique:providers,phone',
            'email'             => 'required|email|unique:providers,email',
            'address'           => 'required|string',
        ]);

        $provider = Provider::create($data)->refresh();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Provider created successful',
            'data'      => [$provider,]
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Provider $provider)
    {
        $data = $request->validate([
            'name'              => 'nullable|string',
            'contact_person'    => 'nullable|string',
            'phone'             => 'nullable|string|unique:providers,phone'.$provider->id,
            'email'             => 'nullable|string|unique:providers,email'.$provider->id,
            'address'           => 'nullable|string',
            'status'            => 'nullable|in:active,inactive'
        ]);

        $provider->update(array_filter($data, fn ($v) => $v !== null));

        return response()->json([
            'status'=> 'success',
            'message'=> 'Provider updated successful',
            'data'=> [$provider,]
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Provider $provider)
    {
        $provider->delete();
        return response()->noContent();
    }
}
