<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MODELS extends Model
{
class BookingController extends Controller
{
    const WITH = ['fixtureTicket.stadiumSection', 
                    'fixtureTicket.fixture.homeTeam',
                  'fixtureTicket.fixture.awayTeam', 
                  'fixtureTicket.fixture.stadium'];

    public function index(Request $request)
    {
        $list = Booking::with(self::WITH)->where('user_id', $request->user()->id)
            ->orderBy('id')->get()->map(fn ($b) => Present::booking($b, true))->values();

        return response()->json(['status' => 'success', 'message' => 'Bookings retrieved successfully',
            'data' => ['bookings' => $list]]);
    }

    public function show(Request $request, $id)
    {
        $b = Booking::with(self::WITH)->where('user_id', $request->user()->id)->find($id);
        if (! $b) {
            return response()->json(['status' => 'error', 'message' => 'Booking not found'], 404);
        }

        return response()->json(['status' => 'success', 'message' => 'Booking details retrieved successfully',
            'data' => ['booking' => Present::booking($b, true)]]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fixture_ticket_id' => 'required|integer|exists:fixture_tickets,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($data, $request) {
            $ticket = FixtureTicket::where('id', $data['fixture_ticket_id'])->lockForUpdate()->first();

            if ($ticket->remaining_quota < $data['quantity']) {
                return null; // kuota tidak cukup
            }

            $subtotal = $ticket->price * $data['quantity'];
            $fee = round($subtotal * 0.05, 2);
            $now = now()->utc();

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'fixture_ticket_id' => $ticket->id,
                'booking_reference' => 'TMP-'.uniqid(),
                'currency' => $ticket->currency,
                'quantity' => $data['quantity'],
                'subtotal_amount' => $subtotal,
                'service_fee' => $fee,
                'total_amount' => $subtotal + $fee,
                'payment_status' => 'PENDING',
                'payment_expired_at' => $now->copy()->addSeconds(30),
            ]);

            // BK-YYMMDD-XXXX
            $booking->update(['booking_reference' => 'BK-'
                .$now->copy()->setTimezone('Asia/Jakarta')->format('ymd')
                .'-'.str_pad($booking->id, 4, '0', STR_PAD_LEFT)]);

            $ticket->decrement('remaining_quota', $data['quantity']); // reservasi langsung

            return $booking->fresh();
        });

        if (! $booking) {
            return response()->json(['status' => 'error', 'message' => 'Not enough quota available'], 409);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Booking created successfully',
            'data' => ['booking' => [
                'id' => $booking->id,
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
}
}
