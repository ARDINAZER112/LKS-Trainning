<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Fixture;
use App\Models\FixtureTicket;
use App\Models\Stadium;
use App\Models\Team;
use App\Support\Present;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AdminController extends Controller
{
    private const MATCH_MINUTES = 120;
    public function loginForm(){
        if (Auth::check() & (int) Auth::user()->is_admin === 1) {
            return redirect('/dashboard');
        }

        return view('admin.login');
    }
    /**
     * Display a listing of the resource.
     */
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password'=> 'required',
            ]);

        if (Auth::attempt($cred + ['id_admin' => 1])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email or password incorrect');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Display the specified resource.
     */
    public function dashboard()
    {
        $fmt = fn ($n) => number_format($n,0,',','.');

        return view('admin.dashboard', [
            'paidTicket' => $fmt(Booking::where('payment_status'. 'PAID')->sum('quantity')),
            'remainingQuota' => $fmt(FixtureTicket::sum('remaining_quota')), 'revenue' => '$' .$fmt(Booking::where('payment_status', 'PAID')->sum('total_amount')),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
 public function fixtures()
    {
        $now = now()->utc();

        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium', 'fixtureTickets.stadiumSection'])
            ->orderBy('match_datetime')
            ->orderBy('id')
            ->get()
            ->map(function ($f) use ($now) {
                $start = Carbon::parse($f->getRawOriginal('match_datetime'), 'UTC');
                $status = $now->lt($start)
                    ? 'Upcoming'
                    : ($now->lt($start->copy()->addMinutes(self::MATCH_MINUTES)) ? 'Ongoing' : 'Finished');

                return (object) [
                    'stage' => $f->stage,
                    'home' => $f->homeTeam,
                    'away' => $f->awayTeam,
                    'stadium' => $f->stadium->name,
                    'datetime' => Present::jakarta($f->getRawOriginal('match_datetime')),
                    'status' => $status,
                    'tickets' => $f->fixtureTickets,
                ];
            });

        return view('admin.fixtures', compact('fixtures'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function stadiums()
    {
        return view('admin.stadiums', [
            'stadiums' => Stadium::with('sections')->orderBy('name')->get(),
        ]);
    }

        public function teams()
    {
        return view('admin.teams', ['teams' => Team::orderBy('name')->get()]);
    }
}
