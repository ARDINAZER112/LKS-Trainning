<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixtureTicket extends Model
{
    public $timestamps = false;
    protected $guarded = [];
public function fixtureTicket(){
    return $this->belongsTo(FixtureTicket::class);
}
public function stadiumSection(){
    return $this->belongsTo(StadiumSection::class);
}
}
