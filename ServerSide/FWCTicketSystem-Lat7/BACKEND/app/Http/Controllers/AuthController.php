<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'registration successfully',
            'data' => [
                'data' => $data + ['token' => $token],
            ]
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data)->first();
        if (! $user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Email or password incorrect'
            ], 404);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=> 'success',
            'message'=> 'Login successfully',
            'data' => [
                'data' => $data + ['token'=> $token],
            ]
            ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=> 'success',
            'message'=> 'Logout successfully',
        ], 201);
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
