<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Models extends Model
{
    // User.php
    class User extends Authenticatable
    {
        use HasApiTokens;
        protected $fillable = ['name', 'email', 'password'];
        protected $hidden = ['password', 'remember_token'];
        protected function casts(): array
        {
            return ['password' => 'hashed', 'is_admin' => 'integer'];
        }
    }

    // Team.php, Stadium.php, StadiumSection.php  (isi sama, tambah relasi di Stadium)
    class Team extends Model { public $timestamps = false; protected $guarded = []; }

    class Stadium extends Model
    {
        public $timestamps = false;
        protected $guarded = [];
        public function sections() { return $this->hasMany(StadiumSection::class)->orderBy('id'); }
    };

    // Fixture.php
    class Fixture extends Model
    {
        public $timestamps = false;
        protected $guarded = [];
        public function homeTeam()  { return $this->belongsTo(Team::class, 'home_team_id'); }
        public function awayTeam()  { return $this->belongsTo(Team::class, 'away_team_id'); }
        public function stadium()   { return $this->belongsTo(Stadium::class); }
        public function fixtureTickets() { return $this->hasMany(FixtureTicket::class)->orderBy('id'); }
    };

    // FixtureTicket.php
    class FixtureTicket extends Model
    {
        public $timestamps = false;
        protected $guarded = [];
        public function fixture()        { return $this->belongsTo(Fixture::class); }
        public function stadiumSection() { return $this->belongsTo(StadiumSection::class); }
    };

    // Booking.php  (tabel ini punya created_at/updated_at → timestamps tetap aktif)
    class Booking extends Model
    {
        protected $guarded = [];
        public function fixtureTicket() { return $this->belongsTo(FixtureTicket::class); }
    };
}
