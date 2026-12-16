<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\FixtureTicket;
use App\Models\Fixture;
use App\Models\Stadium;

class AdminController extends Controller
{
    public function loginForm(){
        if (Auth::check() && (int) Auth::user()->is_admin === 1) {
            return redirect('/dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request){
        $cred = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required',
        ]);

        if (Auth::attempt($cred + ['is_admin' => 1])) {
            return redirect('/dashboard');
        }
        return back()->with('error','Email or password incorrect');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function dashboard(){
        $fmt = fn ($n) => number_format($n,0,',','.');
        return view('/dashboard', [
            'paidTicket' => $fmt(Booking::where('payment_status', 'PAID')->sum('quantity')),
            'remainingQuota' => $fmt(FixtureTicket::sum('remaining_quota')),
            'revenue' => $fmt(Booking::where('payment_status', 'PAID')->sum('total_amount')),
        ]);
    }

    public function fixtures() {
        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTicket.stadiumSection'])
        ->orderBy('match_datetime')->get();
        return view('admin.fixtures', compact('fixtures'));
    }

    public function stadiums() {
        return view('admin.stadiums', ['stadium' => Stadium::with('sections')->orderBy('name')->get()]);
    }

    public function teams() {
        return view('admin.teams', ['teams' => Stadium::orderBy('name')->get()]);
    }
}
