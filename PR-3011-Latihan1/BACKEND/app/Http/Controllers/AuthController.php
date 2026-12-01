<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }
 public function register(Request $request)
    {
        $user = $request->validate([
            'name'           => 'required|string',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:6',
        ]);

        $user = User::create($user + ['is_admin' => 0]);
        // password otomatis di-hash oleh cast 'hashed' di model

        return response()->json([
            'status'  => 'success',
            'message' => 'Registration successfully',
            'data'    => [
                'user' => [
                    'id'             => $user->id,
                    'id_card_number' => $user->id_card_number,
                    'name'           => $user->name,
                    'born_date'      => $user->born_date,
                    'gender'         => $user->gender,
                    'address'        => $user->address,
                    'regional_id'    => (int) $user->regional_id,
                    'updated_at'     => $user->updated_at,
                    'created_at'     => $user->created_at,
                    'token'          => $user->createToken('auth')->plainTextToken,
                ],
            ],
        ], 201);
    }
    public function login(Request $request)
        {
           $user = $request->validate([
                'email'     => 'required|email',
                'password'  => 'required',
            ]);
        
            if (Auth::attempt($user + ['is_admin' => 1])) {
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }
    
            return back()
            ->withErrors(['login' => 'Email or password incorrect'])
            ->onlyInput('email');
        }
    
        public function logout(Request $request)
        {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login');
        }
    }
    