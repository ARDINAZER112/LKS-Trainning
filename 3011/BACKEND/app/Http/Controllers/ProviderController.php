<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProviderController extends Controller
{
public function index()
{
    $providers = Provider::orderBy('id')->get();
    return response()->json([
        'status' => 'success',
        'message' => 'Providers retrieved successful',
        'data' => ['providers' => $providers->map->toApi()->values()->all()],
    ], 200);
}

public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string',
        'contact_person' => 'required|string',
        'phone' => 'required|string|unique:providers,phone',
        'email' => 'required|email|unique:providers,email',
        'address' => 'required|string',
    ]);

    $provider = Provider::create($data)->refresh();

    return response()->json([
        'status' => 'success',
        'message' => 'Provider created successful',
        'data' => $provider->toApi(),
    ], 201);
}

public function update(Request $request, Provider $provider)
{
    $data = $request->validate([
        'name' => 'nullable|string',
        'contact_person' => 'nullable|string',
        'phone' => ['nullable', 'string', Rule::unique('providers', 'phone')->ignore($provider->id)],
        'email' => ['nullable', 'email', Rule::unique('providers', 'email')->ignore($provider->id)],
        'address' => 'nullable|string',
        'status' => ['nullable', Rule::in(['active', 'inactive'])],
    ]);

    $provider->update(array_filter($data, fn ($v) => ! is_null($v)));

    return response()->json([
        'status' => 'success',
        'message' => 'Provider updated successful',
        'data' => $provider->fresh()->toApi(),
    ], 200);
}

public function destroy(Provider $provider)
{
    $provider->delete();
    return response()->noContent();
}
}
