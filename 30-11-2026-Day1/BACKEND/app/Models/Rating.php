<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'activity_id',
        'score',
        'comment'
    ];
    public function activity() {
        return $this->belongsTo(Activity::class, 'activity_id');
    }
}
