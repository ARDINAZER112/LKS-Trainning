<?php

namespace App\Http\Controllers;

use App\Models\Providers;
use Illuminate\Http\Request;

// use Illuminate\Support\Facades\Hash;

class ProvidersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Providers::orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Providers retrieved successful',
            'data' => [
                'data' => $data,
            ],
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'contact_person' => 'required',
            'phone' => 'required|unique:providers,phone',
            'email' => 'required|email|unique:providers,email',
            'address' => 'required',
        ]);

        $provider = Providers::create($data);
        return response()->json([
            'status' => 'success',
            'message'=> 'Provider created successful',
            'data' => $provider,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Providers $providers)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Providers $provider)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'contact_person' => 'nullable',
            'phone'=> 'nullable|unique:providers,phone',
            'email' => 'nullable|unique:providers,email',
            'address' => 'nullable',
            'status' => 'nullable',
            ]);

        $provider->update($data);
        return response()->json([
            'status'=> 'success',
            'message'=> 'Provider updated successful',
            'data'=> $provider,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Providers $provider)
    {
        $provider()->delete();
        return response()->noContent;
    }
}
