<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ratings extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    public function activities(){
        return $this->belongsTo(Activities::class);
    }
}
