<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function login(Request $request, User $user)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ]);

        // $user = User::where('name');
        $user = User::create([
            'email'=> $data['email'],
            'password'=> Hash::make($data['password']),
        ]);
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username or password incorrect'
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Login successfully',
            'data' => [] + [$data] + [
                    'token' => $user->createToken('auth_token')->plainTextToken
                    ]
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        if (! $request || ! Hash::check($request->user()->currentAccessToken(), $request->token)) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Unauthenticated',
            ], 401);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Logout successfully',
        ], 200);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
