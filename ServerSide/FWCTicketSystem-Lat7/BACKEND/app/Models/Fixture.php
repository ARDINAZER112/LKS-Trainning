<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    public $timestamps = false;
protected function casts(): array
{
    return [
        'match_datetime' => 'datetime'
        ];
}

protected function homeTeam(){
    return $this->belongsTo(Team::class, 'home_teams');
}

protected function awayTeam(){
    return $this->belongsTo(Team::class, 'away_teams');
}

protected function stadium(){
    return $this->belongsTo(Stadium::class);
}

protected function fixtureTickets(){
    return $this->belongsTo(FixtureTicket::class)->orderBy('id');
}
}
