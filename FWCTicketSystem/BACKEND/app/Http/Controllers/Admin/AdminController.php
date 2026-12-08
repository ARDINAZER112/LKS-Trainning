<?php

namespace App\Http\Controllers\Admin;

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
use App\Models\User;
use Illuminate\Support\Facades\URL;

class AdminController extends Controller
{
    private const MATCH_MINUTES = 120;

    public function loginForm()
    {
        if (Auth::check() && (int) Auth::user()->is_admin === 1) {
            return redirect('/dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($cred + ['is_admin' => 1])) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email or password incorrect');
    }

    public function ssoLink(Request $request)
    {
        $user = $request->user();

        if ((int) $user->is_admin !== 1) {
            return response()->json([
                'status' => 'success',
                'message' => 'Forbidden'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'path' => URL::temporarySignedRoute(
                    'admin.sso',
                    now()->addMinute(),
                    ['user' => $user->id],
                    absolute: false
                ),
            ],
        ]);
    }

    public function sso(Request $request, User $user)
    {
        abort_unless((int) $user->is_admin === 1, 403);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function dashboard()
    {
        $fmt = fn($n) => number_format((float) $n, 0, ',', '.');

        return view('admin.dashboard', [
            'paidTickets' => $fmt(Booking::where('payment_status', 'PAID')->sum('quantity')),
            'remainingQuota' => $fmt(FixtureTicket::sum('remaining_quota')),
            'revenue' => '$ ' . $fmt(Booking::where('payment_status', 'PAID')->sum('total_amount')),
        ]);
    }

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
