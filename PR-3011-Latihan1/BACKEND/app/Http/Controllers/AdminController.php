<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard(){
        $paidTicket = (int) DB::table('orders')
        ->where('payment_status', 'PAID')
        ->sum('quantity');

        $remainingQuota = (int) DB::table('concert_tickets')
        ->sum('remaining_quota');

        $totalRevenue = (float) DB::table('orders')
        ->where('payment_status', 'PAID')
        ->sum('total_amount');

        return view('dashboard', [
            'paidTickets' => number_format($paidTicket),
            'remainingQuota' => number_format($remainingQuota),
            'totalRevenue' => 'Rp' . number_format($totalRevenue, 0,',','.'),
        ]);
    }

    public function concert(){
        $rows = DB::table('concerts')
        ->join('artists as main', 'main.id', '=', 'concerts.main_artist_id')
        ->join('artists as opening', 'opening.id', '=', 'concerts.opening_artist_id')
        ->join('venues', 'venues.id', '=', 'concerts.venue_id')
        ->leftJoin('concert_tickets', 'concert_tickets.concert_id', '=', 'concerts.id')
        ->select(
            'concerts.id',
            'concerts.stage_label',
            'concerts.concert_datetime',
            'concerts.status',
            'main.name as main_name',
            'opening.name as opening_name',
            'venues.name as venue_name',
            DB::raw('COALESCE(SUM(concert_tickets.remaining_quota), 0) as remaining'),
            DB::raw('COALESCE(SUM(concert_tickets.quota), 0) as total')
        )
        ->groupBy(
            'concerts.id',
            'concerts.stage_label',
            'concerts.concert_datetime',
            'concerts.status',
            'main.name',
            'opening.name',
            'venues.name'
        )
        ->orderBy('concerts.concert_datetime', 'asc')
        ->get()
        ->map(function ($c) {
            $c->date_label = Carbon::parse($c->concert_datetime)->format('d M Y, H:i') . ' WIB';
            $c->quota_label = number_format($c->remaining) . ' / ' . number_format($c->total);
            return $c;
        });
        return view('concerts', ['concerts' => $rows]);
    }

    public function venues() {
        $venues = DB::table('venues')
        ->orderBy('name', 'asc')
        ->get();

        $sections = DB::table('venue_sections')
        ->orderBy('id', 'asc')
        ->get()
        ->groupBy('venue_id');

        $venues = $venues->map(function ($v) use ($sections) {
            $v->capacity_label = number_format($v->capacity);
            $v->sections = ($sections[$v->id] ?? collect())->map(function ($s) {
                return $s->name . ' (' . number_format($s->capacity) . ')';
            });
            return $v;
        });
        return view('venues', ['venues' => $venues]);
    }

    public function artist() {
        $artist = DB::table('artists')
        ->orderBy('name', 'asc')
        ->get();
        return view('artists', ['artists' => $artist]);
    }
    
    
}
