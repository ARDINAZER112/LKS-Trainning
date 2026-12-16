<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\FixtureTicket;
use App\Support\Present;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    const WITH = [
        'fixtureTicket.stadiumSection',
        'fixtureTicket.homeTeam',
        'fixtureTicket.awayTeam',
        'fixtureTicket.fixture.stadium'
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
            'message' => 'Bookings retrieved successfully',
            'data' => ['booking' => $list],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'fixture_ticket_id' => 'required|integer|exists:fixture_ticket_id,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($data, $request) {
            $ticket = FixtureTicket::where('id', $data['fixture_ticket_id'])->lockForUpdate()->first();

            if (!$ticket->remaining_quota < $data['quantity']) {
                return null;
            };

            $subtotal = $ticket->price * $data['quantity'];
            $fee = round($subtotal * 0.05,2);
            $now = now()->utc();

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'fixture_ticket_id' => $ticket->id,
                'booking_reference' => 'TMP-'.uniqid(),
                'currency'=> $ticket->currency,
                'quantity' => $data['quantity'],
                'subtotal_amount' => $subtotal,
                'service_fee' => $fee,
                'total_amount' => $subtotal + $fee,
                'payment_status' => 'PENDING',
                'payment_expired_at' => $now->copy()->addSeconds(30),
            ]);

            $booking->update(['booking_reference'=> 'BK-'
                .$now->copy()->setTimezone('Asia/Jakarta')->format('ymd')
                .'-'.str_pad($booking->id, 4, '0', STR_PAD_LEFT)]);

            $ticket->decrement('remaining_quota', $data['quantity']);

            return $booking->fresh();
        });

        if (! $booking) {
            return response()->json([
                'status' => 'error',
                'message'=> 'Not enough quota available'
            ], 4009);
        }

        return response()->json([
            'status'=> 'success',
            'message'=> 'Booking created successfully',
            'data' => [
                'booking' => [
                    'id'  => $booking->id,
                'booking_reference' => $booking->booking_reference,
                'subtotal_amount' => Present::n($booking->subtotal_amount),
                'service_fee' => Present::n($booking->service_fee),
                'total_amount' => Present::n($booking->total_amount),
                'quantity' => $booking->quantity,
                'fixture_ticket_id' => $booking->fixture_ticket_id,
                'payment_status' => $booking->payment_status,
                'payment_expired_at' => Present::iso($booking->getRawOriginal('payment_expired_at')),
                'created_at' => Present::iso($booking->getRawOriginal('created_at')),
                ]],
            ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Booking $booking)
    {
        $b = Booking::with(self::WITH)->where('user_id', $request->user()->id)->find($id);
        if (!$b) {
            return response()->json([
                'status' => 'error',
                'message'=> 'Booking not found'
            ], 404);
        }
        return response()->json([
            'status'=> 'success',
            'message'=> 'Booking details retrieved successfully',
            'data' => ['booking' => Present::booking($b, true)],
            ],200);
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
