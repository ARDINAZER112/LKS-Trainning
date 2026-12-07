<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VenueSelection extends Model
{
    protected $fillable = [
        'name',
        'venue_id',
        'capacity',
    ];
}
