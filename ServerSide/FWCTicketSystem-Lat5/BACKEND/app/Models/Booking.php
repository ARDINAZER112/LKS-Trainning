<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const PENDING = 'PENDING';
    public const PAID = 'PAID';
    public const EXPIRED = 'EXPIRED';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payment_expired_at' => 'datetime',
            'payment_paid_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fixtureTicket()
    {
        return $this->belongsTo(FixtureTicket::class);
    }
}
