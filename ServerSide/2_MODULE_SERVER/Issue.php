<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $guarded = [];

    public function activity(){
        return $this->hasMany(Activities::class);
    }
}
