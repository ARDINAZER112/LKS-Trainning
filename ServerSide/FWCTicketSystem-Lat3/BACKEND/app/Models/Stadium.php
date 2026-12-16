<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    public function stadiumSection(){
        return $this->belongsTo(StadiumSection::class)->orderBy('id');
    }
}
