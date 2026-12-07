<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    // match_datetime sengaja TIDAK di-cast: dibaca mentah (UTC) lalu dikonversi di Present.

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function fixtureTickets()
    {
        return $this->hasMany(FixtureTicket::class)->orderBy('id');
    }
}
