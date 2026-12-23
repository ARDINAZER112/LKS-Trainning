<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activities extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function providers(){
        return $this->belongsTo(Providers::class);
    }
}
