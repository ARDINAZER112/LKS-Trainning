<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class ExpireBookings extends Command
{
    protected $signature = 'bookings:expire';
    protected $description = 'Expire pending bookings yang lewat 30 detik dan kembalikan kuota';

    public function handle(): int
    {
        $n = BookingService::expireOverdue();
        $this->info("Expired {$n} booking(s).");

        return self::SUCCESS;
    }
}
