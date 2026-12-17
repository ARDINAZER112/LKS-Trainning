<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    protected $table = 'stadiums';

    public $timestamps = false;

    public function sections()
    {
        return $this->hasMany(StadiumSection::class)->orderBy('id');
    }
}
