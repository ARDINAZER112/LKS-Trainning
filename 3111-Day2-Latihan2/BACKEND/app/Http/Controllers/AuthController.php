<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // public function handle(Request $request, Closure $next, string $role)
    // {
    //     if ($request->user()->role != $role) {
    //         return response()->json(['message' => 'Forbidden'], 403);
    //     }
    // }

    public function login(Request $request){
        $validator = validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
            ]);
        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username or password incorrect',
            ], 401);
        }

        $token = $user->createToken('email')->plainTextToken;

        return response()->json([
            'status'=> 'success',
            'message' => 'Login successful',
            'data' => [
                'name' => $user->name,
                'email'=> $user->email,
                'role' => $user->role,
                'token' => $token,
            ],
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Logout successful',
            ],200);
    }
}
