<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function register(Request $request){
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|exists:user,email',
            'password' => 'required|string',
        ]);

        $user = User::Create($data);
        return response()->json([
            'status' => 'success',
            'message'=> 'Register successfully',
            'data'=> [
                'user' => $user->toArray() + ['token' => $user->createToken('auth')->plainTextToken],
            ]
        ], 201);
    }

    public function login(Request $request){
        $data = $request->validate([
            'email' => 'required',
            'password'=> 'required',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message'=> 'Email or password incorrect'
            ], 401);
        };

        return response()->json([
            'status'=> 'success',
            'message' => 'Login successfully',
            'data' => [
                'user' => $user->toArray() + ['token' => $user->createToken('auth')->plainTextToken]
            ]
        ], 201);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Logout successfully',
        ], 201);
    }
}
