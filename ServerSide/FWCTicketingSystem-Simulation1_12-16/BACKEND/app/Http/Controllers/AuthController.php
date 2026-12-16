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
        // validator($request->all([
        //     'name' => 'required|string',
        //     'email' => 'required|email|exists:users,email',
        //     'password' => 'required|string'
        // ]))->validate();

        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::create($data);
        return response()->json([
            'status' => 'success',
            'message'=> 'Register successfully',
            'data' => [
                'data'=> $user->toArray() + ['token'=> $user->createToken('auth')->plainTextToken]
            ]
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Email or password incorrect'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message'=> 'Login successfully',
                'data' => [
                    'data'=> $user->toArray() + ['token'=> $user->createToken('auth')->plainTextToken]
                ]
            ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function logout(string $id, Request $request, user $user)
    {
        // $user = User::where('id', $id)->first();
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=> 'success',
            'message'=> 'Logout successfully'
            ],201);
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
