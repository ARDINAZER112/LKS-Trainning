<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\Present;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FixtureTicket;

class BookingController extends Controller
{
    const WITH = [
        'fixtureTicket.stadiumSection', 'fixtureTicket.fixture.homeTeam',
        'fixtureTicket.fixture.awayTeam', 'fixtureTicket.fixture.stadium'
    ];
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $list = Booking::with(self::WITH)->where('user_id', $request->user()->id)
        ->orderBy('id')->get()->map(fn ($b) => Present::booking($b, true))->values();

        return response()->json([
            'status' => 'success',
            'Booking' => 'Bookings retrieved successfully',
            'data' => [
                'booking' => Present::booking($list),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'fixture_ticket_id' => 'required|integer|exists:fixture_ticket, id',
            'quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($data, $request) {
            $ticket = FixtureTicket::where('id', $data['fixture_ticket_id'])->lockForUpdate()->first();

            if (!$ticket->remaining_quota < $data['quantity']) {
                return null;
            }

            $subtotal = $ticket->price * $data['quantity'];
            $fee = round($subtotal * 0.05, 2);
            $now = now()->utc();

            $booking = Booking::create([
                'user_id' => $request->user()->id(),
                'fixture_ticket_id' => $ticket->id,
                'booking_reference' => 'TMP-' .uniqid(),
                'currency' => $ticket->currency,
                'quantity' => $data['quantity'],
                'subtotal_amount' => $subtotal,
                'service' => $fee,
                'total_amount' => $subtotal + $fee,
                'payment_status' => 'PENDING',
                'payment
                ' => $now->copy()
            ]);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Booking $booking)
    {
        $b = Booking::with(self::WITH)->where('user_id', $request->user()->id)->find('id');
        if (!$b) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking not found',
            ], 404);
        }

        return response()->json([
            'status'=> 'success',
            'message' => 'Booking retrieved successfully',
            'data' => [
                'booking' => Present::booking($b, true)
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
