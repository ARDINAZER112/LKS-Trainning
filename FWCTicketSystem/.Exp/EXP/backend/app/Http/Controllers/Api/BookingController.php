<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\FixtureTicket;
use App\Services\BookingService;
use App\Support\Present;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private const WITH = [
        'fixtureTicket.stadiumSection',
        'fixtureTicket.fixture.homeTeam',
        'fixtureTicket.fixture.awayTeam',
        'fixtureTicket.fixture.stadium',
    ];

    public function index(Request $request)
    {
        // Urutan id ascending (default). Ganti ke ->orderByDesc('id') bila ingin terbaru dulu.
        $bookings = Booking::with(self::WITH)
            ->where('user_id', $request->user()->id)
            ->orderBy('id')
            ->get()
            ->map(fn ($b) => Present::booking($b, true))
            ->values();

        return response()->json([
            'status' => 'success',
            'message' => 'Bookings retrieved successfully',
            'data' => ['bookings' => $bookings],
        ]);
    }

    public function show(Request $request, int $booking)
    {
        $booking = Booking::with(self::WITH)
            ->where('user_id', $request->user()->id)
            ->find($booking);

        if (! $booking) {
            return response()->json(['status' => 'error', 'message' => 'Booking not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Booking details retrieved successfully',
            'data' => ['booking' => Present::booking($booking, true)],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fixture_ticket_id' => 'required|integer|exists:fixture_tickets,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($data, $request) {
            // lock baris tiket supaya dua request bersamaan tidak oversell
            $ticket = FixtureTicket::whereKey($data['fixture_ticket_id'])->lockForUpdate()->first();

            if ($ticket->remaining_quota < $data['quantity']) {
                return null;
            }

            $subtotal = $ticket->price * $data['quantity'];
            $fee = round($subtotal * BookingService::FEE_RATE, 2);
            $now = now()->utc();

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'fixture_ticket_id' => $ticket->id,
                'booking_reference' => 'TMP-'.uniqid(), // diganti setelah id diketahui
                'currency' => $ticket->currency,
                'quantity' => $data['quantity'],
                'subtotal_amount' => $subtotal,
                'service_fee' => $fee,
                'total_amount' => $subtotal + $fee,
                'payment_status' => 'PENDING',
                'payment_expired_at' => $now->copy()->addSeconds(BookingService::RESERVATION_SECONDS),
            ]);

            // BK-YYMMDD-XXXX (tanggal Asia/Jakarta, id 4 digit)
            $booking->update([
                'booking_reference' => 'BK-'
                    .$now->copy()->setTimezone(Present::TZ)->format('ymd')
                    .'-'.str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT),
            ]);

            // reservasi langsung: kurangi kuota
            $ticket->decrement('remaining_quota', $data['quantity']);

            return $booking->fresh();
        });

        if (! $booking) {
            return response()->json(['status' => 'error', 'message' => 'Not enough quota available'], 409);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Booking created successfully',
            'data' => ['booking' => Present::createdBooking($booking)],
        ], 201);
    }
}
