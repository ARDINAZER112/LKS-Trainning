<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\FixtureTicket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public const RESERVATION_SECONDS = 30;

    public const SERVICE_FEE_RATE = 0.05;

    public static function expirePending(): void
    {
        $due = Booking::where('payment_status', Booking::PENDING)
            ->where('payment_expired_at', '<=', now())
            ->pluck('id');

        if ($due->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($due) {
            $bookings = Booking::whereIn('id', $due)
                ->where('payment_status', Booking::PENDING)
                ->lockForUpdate()
                ->get();

            foreach ($bookings as $booking) {
                FixtureTicket::whereKey($booking->fixture_ticket_id)
                    ->increment('remaining_quota', $booking->quantity);

                $booking->update(['payment_status' => Booking::EXPIRED]);
            }
        });
    }

    /**
     * @throws NotEnoughQuotaException
     */
    public function create(User $user, int $fixtureTicketId, int $quantity): Booking
    {
        self::expirePending();

        return DB::transaction(function () use ($user, $fixtureTicketId, $quantity) {
            $ticket = FixtureTicket::whereKey($fixtureTicketId)->lockForUpdate()->firstOrFail();

            if ($quantity > $ticket->remaining_quota) {
                throw new NotEnoughQuotaException('Not enough quota available');
            }

            if ($quantity > 255) {
                throw ValidationException::withMessages([
                    'quantity' => ['The quantity field must not be greater than 255.'],
                ]);
            }

            $subtotal = $ticket->price * $quantity;
            $serviceFee = round($subtotal * self::SERVICE_FEE_RATE, 2);
            $total = $subtotal + $serviceFee;

            $now = now()->startOfSecond();

            $booking = new Booking();
            $booking->forceFill([
                'user_id' => $user->id,
                'fixture_ticket_id' => $ticket->id,
                'booking_reference' => 'TMP-'.Str::uuid(),
                'currency' => $ticket->currency,
                'quantity' => $quantity,
                'subtotal_amount' => $subtotal,
                'service_fee' => $serviceFee,
                'total_amount' => $total,
                'payment_status' => Booking::PENDING,
                'payment_expired_at' => $now->copy()->addSeconds(self::RESERVATION_SECONDS),
                'created_at' => $now,
                'updated_at' => $now,
            ])->save();

            $booking->booking_reference = sprintf('BK-%s-%04d', $now->format('ymd'), $booking->id);
            $booking->save();

            $ticket->decrement('remaining_quota', $quantity);

            return $booking;
        });
    }
}
