<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request) {
        $data = $request->validate([
             'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|unique:users,password',
        ]);

        $user = User::create([
            'name'=> $data['name'],
            'email'=> $data['email'],
            'password'=> Hash::make($data['password']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Registration successfully',
            'data' => [
                'user' => [
                    'name' => $user->name,
                    'email'=> $user->email,
                    'updated_at' => $user->updated_at,
                    'created_at' => $user->created_at,
                    'id' => $user->id,
                    'token' => $user->createToken('email')->plainTextToken,
                ],
            ],
            ]);
        }
    public function login(Request $request){
        $data = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
            ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email or password incorrect',
            ], 401);
        }


        return response()->json([
            'status'=> 'success',
            'message' => 'Login successfully',
            'data' => [
                'user'=> [
                'id' => $user->id,
                'name' => $user->name,
                'email'=> $user->email,
                'email_verified_at'=> $user->email_verified_at,
                'is_admin' => $user->is_admin,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
                'token' => $user->createToken('auth')->plainTextToken,
                ]
            ],
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Logout successfully',
            ],200);
    }
}
