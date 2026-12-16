<?php

namespace App\Service;

use App\Models\Booking;
use App\Models\FixtureTicket;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public static function expireOverdue(){
        $now = now()->utc()->format('Y-m-d H:i:s');

        DB::transaction(function () use ($now) {
            $rows = Booking::where('payment_status', 'PENDING')
            ->where('payment_expired_at','<=', $now)
            ->lockForUpdate()->get();

            foreach ($rows as $b) {
                $b->update(['payment_status' => 'EXPIRED']);
                FixtureTicket::where('id', $b->fixture_ticket_id)->increment('remaining_quota', $b->quantity);
            }
        });
    }
}
