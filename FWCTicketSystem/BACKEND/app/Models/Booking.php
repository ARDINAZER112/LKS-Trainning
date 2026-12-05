<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
     protected $table = "bookings";

     protected $fillable = [
     'user_id',
     'fixture_ticket_id',
     'booking_reference',
     'currency',
     'quantity',
     'subtotal_amount',
     'service_fee',
     'total_amount',
     'payment_status',
     'payment_expire_at',
     'payment_paid_at',
     'updated_at',
     'created_at',
     ];
}
