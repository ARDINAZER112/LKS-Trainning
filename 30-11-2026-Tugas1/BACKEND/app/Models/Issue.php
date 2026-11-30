<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $fillable = [
        'activity_id',
        'title',
        'description',
        'severity',
        'status'
    ];

    public function activity() {
        return $this->belongsTo(Activity::class, 'activity_id');
    }
}
