<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
        public $timestamps = true;
    protected $guarded = [];
    public function fixtureTicket(){
        return $this->belongsTo(FixtureTicket::class);
    }
}
