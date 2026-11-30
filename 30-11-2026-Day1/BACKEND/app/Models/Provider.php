<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Provider extends Model
{
    use SoftDeletes;
    protected $table = "providers";
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'status'
    ];

public function activities()
{
    return $this->hasMany(Activity::class, 'provider_id');
}

public function ratings()
{
    return $this->hasManyThrough(Rating::class, Activity::class, 'provider_id', 'activity_id');
}

public function issues()
{
    return $this->hasManyThrough(Issue::class, Activity::class, 'provider_id', 'activity_id');
}
    public function toApi() {
        return [
            'id' => $this->id,
            'name'=> $this->name,
            'contact_person' => $this->contact_person,
            'phone'=> $this->phone,
            'email'=> $this->email,
            'address'=> $this->address,
            'status' => $this->status,
        ];
    }
    public $timestamps = true;
}
