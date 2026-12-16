<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    protected $table = "fixtures";
    protected $guarded = [];
    public $timestamps = false;

    public function ticket(){
        return $this->belongsTo(FixtureTicket::class, 'id');
    }
}
