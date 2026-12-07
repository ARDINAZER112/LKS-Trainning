<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\FixtureTicket;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public const FEE_RATE = 0.05;          // service fee 5%
    public const RESERVATION_SECONDS = 30; // masa berlaku reservasi

    /**
     * Booking PENDING yang lewat payment_expired_at -> EXPIRED,
     * lalu kuota tiketnya dikembalikan. Aman dipanggil berulang kali.
     */
    public static function expireOverdue(): int
    {
        $now = now()->utc()->format('Y-m-d H:i:s');

        $due = fn () => Booking::where('payment_status', 'PENDING')->where('payment_expired_at', '<=', $now);

        if (! $due()->exists()) {
            return 0;
        }

        return DB::transaction(function () use ($due) {
            $count = 0;

            foreach ($due()->lockForUpdate()->get() as $booking) {
                $booking->update(['payment_status' => 'EXPIRED']);
                FixtureTicket::where('id', $booking->fixture_ticket_id)
                    ->increment('remaining_quota', $booking->quantity);
                $count++;
            }

            return $count;
        });
    }
}
