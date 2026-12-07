<?php

use Illuminate\Support\Facades\Schedule;

// Cadangan: expiry utama sudah dilakukan lazy lewat middleware ExpirePendingBookings.
// Jalankan `php artisan schedule:work` bila ingin pembersihan tiap detik.
Schedule::command('bookings:expire')->everySecond();
