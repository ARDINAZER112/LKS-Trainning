<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixtureTicket extends Model
{
    protected $table = "fixture_tickets";
    protected $fillable = [
        'fixture_id',
        'stadium_section',
        'currency',
        'price',
        'quota',
        'remaining_quota',
    ];

    public function fixture(){
        return $this->belongsTo(Fixture::class);
    }

    public function stadiumSection(){
        return $this->belongsTo(Stadium::class);
    }
}
