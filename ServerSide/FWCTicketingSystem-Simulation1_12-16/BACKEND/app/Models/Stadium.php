<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    protected $table = "stadiums";
    protected $guarded = [];
    public $timestamps = false;

        public function home_teams(){
        return $this->belongsTo(Team::class, 'home_teams');
    }

    public function away_teams(){
        return $this->belongsTo(Team::class, 'away_teams');
    }

    public function section(){
        return $this->hasMany(StadiumSection::class)->orderBy('id');
    }
}
