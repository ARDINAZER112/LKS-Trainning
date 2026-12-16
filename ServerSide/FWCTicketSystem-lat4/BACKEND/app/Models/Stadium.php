<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
        public $timestamps = false;
    protected $guarded = [];

    public function section (){
        return $this->hasMany(StadiumSection::class)->orderBy('id');
    }
}
