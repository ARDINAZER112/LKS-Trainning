<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\NotEnoughQuotaException;
use App\Support\ApiResponse;
use App\Support\Transformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    use ApiResponse;

    private const WITH = [
        'fixtureTicket.fixture.homeTeam',
        'fixtureTicket.fixture.awayTeam',
        'fixtureTicket.fixture.stadium',
        'fixtureTicket.stadiumSection',
    ];

    public function store(Request $request, BookingService $service): JsonResponse
    {
        $data = $request->validate([
            'fixture_ticket_id' => ['required', 'integer', 'exists:fixture_tickets,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $booking = $service->create($request->user(), (int) $data['fixture_ticket_id'], (int) $data['quantity']);
        } catch (NotEnoughQuotaException $e) {
            return $this->error('Not enough quota available', 409);
        }

        return $this->success('Booking created successfully', [
            'booking' => [
                'booking_reference' => $booking->booking_reference,
                'subtotal_amount' => Transformer::num($booking->subtotal_amount),
                'service_fee' => Transformer::num($booking->service_fee),
                'total_amount' => Transformer::num($booking->total_amount),
                'quantity' => $booking->quantity,
                'fixture_ticket_id' => $booking->fixture_ticket_id,
                'payment_status' => $booking->payment_status,
                'payment_expired_at' => Transformer::iso($booking->payment_expired_at),
                'created_at' => Transformer::iso($booking->created_at),
                'id' => $booking->id,
            ],
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        BookingService::expirePending();

        $bookings = Booking::with(self::WITH)
            ->where('user_id', $request->user()->id)
            ->orderBy('id')
            ->get();

        return $this->success('Bookings retrieved successfully', [
            'bookings' => $bookings->map(fn ($b) => Transformer::booking($b, true))->values()->all(),
        ]);
    }

    public function show(Request $request, string $bookingId): JsonResponse
    {
        BookingService::expirePending();

        $booking = Booking::with(self::WITH)
            ->where('user_id', $request->user()->id)
            ->find($bookingId);

        if (! $booking) {
            return $this->error('Booking not found', 404);
        }

        return $this->success('Booking details retrieved successfully', [
            'booking' => Transformer::booking($booking, true),
        ]);
    }
}
