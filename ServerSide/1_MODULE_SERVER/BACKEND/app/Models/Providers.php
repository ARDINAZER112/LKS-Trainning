<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Providers extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    // public function activities(){
    //     return $this->belongsTo(Activities::class);
    // }
    // public function issue(){
    //     return $this->belongsTo(Issue::class);
    // }
}
