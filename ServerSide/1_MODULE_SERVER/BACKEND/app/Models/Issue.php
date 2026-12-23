<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    public function activities(){
        return $this->belongsTo(Activities::class, 'score')->orderBy('desc');
    }
}
