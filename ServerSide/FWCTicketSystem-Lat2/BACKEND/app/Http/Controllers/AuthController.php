<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string'
        ]);

        $user = User::create($data);
        return response()->json([
            'status' => 'success',
            'message'=> 'Registration successfully',
            'data' => ['user' => $user->toArray() + ['token' => $user->createToken('auth')->plainTextToken]]
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function login(Request $request, User $user)
    {
        $data = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Email or password incorrect'
            ], 401);
        }

        return response()->json([
            'status'=> 'success',
            'message'=> 'Login successfully',
            'data' => ['user' => $user->toArray() + ['token' => $user->createToken('auth')->plainTextToken]]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function logout(Request $request, user $user)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=> 'success',
            'message'=> 'Logout successfully'
            ],201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
