<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    public function provider(){
        return $this->belongsTo(Provider::class);
    }

    public function ratings(){
        return $this->belongsTo(Rating::class);
    }

    public function issue(){
        return $this->belongsTo(Issue::class);
    }
}
