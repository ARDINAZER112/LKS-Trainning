<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const PENDING = 'PENDING';
    public const PAID = 'PAID';
    public const EXPIRED = 'EXPIRED';
    protected $guarded = [];

    public static function cast(){
        return [
            'payment_expire_at' => 'datetime',
            'payment_paid_at' => 'datetime'
        ];
    }
    protected function users(){
        return $this->belongsTo(User::class);
    }
    public function fixtureTicket(){
        return $this->belongsTo(FixtureTicket::class);
    }
}
